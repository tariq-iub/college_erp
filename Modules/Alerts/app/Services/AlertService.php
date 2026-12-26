<?php

namespace Modules\Alerts\Services;

use App\Contracts\CurrentSemesters;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Alerts\Models\AlertBatch;
use Modules\Alerts\Models\AlertMessage;
use Modules\Alerts\Models\AlertSettings;
use Modules\Alerts\Models\AlertTemplate;
use Modules\Examinations\Contracts\ResultFigures;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Settings\Services\SettingsService;
use Modules\Teaching\Contracts\AttendanceFigures;

/** Finds who needs an alert, prepares the messages, and sends them when a user says so. */
class AlertService
{
    /** Messages sent for one click, to stay within the usual server time limit. */
    public const SEND_LIMIT = 100;

    public function __construct(
        private RegistrationRoster $registrations, private StudentDirectory $students, private ProgramCatalog $programs, private CurrentSemesters $semesters,
        private CourseRoster $courses, private AttendanceFigures $attendance, private FeeClearance $fees, private ResultFigures $results,
        private SettingsService $settings, private MessageSender $sender, private AuditService $audit,
    ) {}

    /**
     * Students who need the alert now. "phone" is null when the number is missing or not usable.
     *
     * @param  array{program_id?: ?int, minimum?: ?int, below?: ?int, exam_id?: ?int}  $filters
     * @return Collection<int, object{name: string, roll: ?string, program: string, detail: string, number: ?string, phone: ?string, values: array<string, string>}> Keyed by registration ID.
     */
    public function recipients(string $kind, array $filters, string $contact): Collection
    {
        $programs = $this->programs->offerings();
        $found = match ($kind) {
            'fee_dues' => $this->feeDues($filters, $programs->keys()->all()),
            'attendance' => $this->shortages($filters),
            'results' => $this->examTakers($filters, $programs->keys()->all()),
        };
        $profiles = $this->students->profiles($found->pluck('registration.student_id')->unique()->values()->all());
        $institution = (string) $this->settings->institution()?->name;

        return $found->map(function ($row) use ($profiles, $programs, $institution, $contact) {
            $student = $profiles[$row->registration->student_id] ?? null;
            $program = $programs->get($row->registration->session_program_id);
            $number = $contact === 'guardian' ? $student?->emergency_contact_phone : $student?->contact_no;

            return (object) [
                'name' => $student->name ?? '—', 'roll' => $row->registration->college_roll_number, 'program' => trim($program?->program.' '.$program?->session), 'detail' => $row->detail,
                'number' => $number, 'phone' => PhoneNumber::international($number),
                'values' => $row->values + ['name' => $student?->name, 'father_name' => $student?->father_name, 'roll_number' => $row->registration->college_roll_number, 'program' => $program?->program, 'institution' => $institution],
            ];
        })->sortBy('name');
    }

    /** Prepare messages for the selected students who still need the alert. Nothing is sent yet. */
    public function prepare(string $kind, array $filters, string $channel, string $contact, array $registrationIds, int $userId): AlertBatch
    {
        if ($problem = $this->sender->problem(AlertSettings::current(), $channel, $kind)) $this->fail($problem);
        $template = AlertTemplate::where('kind', $kind)->firstOrFail();
        $people = $this->recipients($kind, $filters, $contact)->only($registrationIds)->whereNotNull('phone');
        if ($people->isEmpty()) $this->fail('None of the selected students needs this alert any more. Reload the page and try again.');

        return DB::transaction(function () use ($kind, $filters, $channel, $contact, $people, $template, $userId) {
            $batch = AlertBatch::create(['kind' => $kind, 'channel' => $channel, 'contact' => $contact, 'title' => $this->title($kind, $filters), 'created_by' => $userId]);
            foreach ($people as $id => $person) {
                $batch->messages()->create(['registration_id' => $id, 'name' => $person->name, 'phone' => $person->phone, 'body' => $template->render($person->values), 'variables' => $template->variables($person->values), 'status' => 'pending']);
            }

            return $batch;
        });
    }

    /** @return array<string, int> How many messages ended in each status. */
    public function send(AlertBatch $batch): array
    {
        if ($batch->created_at->lt(now()->subDay())) $this->fail('These messages were prepared more than a day ago, so their details may be out of date. Prepare them again.');
        $settings = AlertSettings::current();
        if ($problem = $this->sender->problem($settings, $batch->channel, $batch->kind)) $this->fail($problem);
        $counts = [];
        while (array_sum($counts) < self::SEND_LIMIT && ($messages = $this->claim($batch))->isNotEmpty()) {
            $results = $this->sender->send($messages->toBase(), $settings, $batch->channel, $batch->kind);
            foreach ($messages as $message) {
                $result = $results[$message->id];
                $message->update($result + ['error' => null, 'sent_at' => in_array($result['status'], ['sent', 'unknown'], true) ? now() : null]);
                $counts[$result['status']] = ($counts[$result['status']] ?? 0) + 1;
            }
        }
        if ($counts) $this->audit->log('alerts.sent', 'Alerts sent.', $batch, ['channel' => $batch->channel, 'kind' => $batch->kind, 'provider' => $settings->driver($batch->channel), 'results' => $counts]);

        return $counts;
    }

    /** Failed and test messages can be sent again. Those without a clear answer cannot, because they may have arrived. */
    public function retry(AlertBatch $batch): int
    {
        return $batch->messages()->whereIn('status', ['failed', 'tested'])->update(['status' => 'pending', 'error' => null, 'updated_at' => now()]);
    }

    /** @return Collection<int, string> When each student last got this kind of alert, keyed by registration ID. */
    public function lastSent(string $kind, array $registrationIds): Collection
    {
        return AlertMessage::whereIn('registration_id', $registrationIds)->whereIn('status', ['sent', 'unknown', 'sending'])->whereHas('batch', fn ($query) => $query->where('kind', $kind))
            ->groupBy('registration_id')->selectRaw('registration_id, MAX(COALESCE(sent_at, updated_at)) AS last_sent')->pluck('last_sent', 'registration_id');
    }

    /** A few messages are claimed at a time, so that two clicks or an interrupted request never send one twice. */
    private function claim(AlertBatch $batch): Collection
    {
        return DB::transaction(function () use ($batch) {
            $messages = $batch->messages()->where('status', 'pending')->orderBy('id')->limit(MessageSender::AT_ONCE)->lockForUpdate()->get();
            AlertMessage::whereIn('id', $messages->modelKeys())->update(['status' => 'sending', 'error' => null]);

            return $messages;
        });
    }

    private function feeDues(array $filters, array $programs): Collection
    {
        $registrations = $this->registrations->forPrograms(($filters['program_id'] ?? null) ? [$filters['program_id']] : $programs)->where('status', 'active');
        $fees = $this->fees->check($registrations->keys()->all());
        $minimum = max(1, (int) ($filters['minimum'] ?? 1));

        return $registrations->filter(fn ($registration) => $fees[$registration->id]->arrears >= $minimum)
            ->map(fn ($registration) => (object) ['registration' => $registration, 'detail' => format_currency($fees[$registration->id]->arrears), 'values' => ['amount' => format_currency($fees[$registration->id]->arrears)]]);
    }

    private function shortages(array $filters): Collection
    {
        $below = (int) ($filters['below'] ?? 75);
        $registrations = $this->registrations->forPrograms([(int) ($filters['program_id'] ?? 0)])->where('status', 'active');
        $current = $this->semesters->current($registrations->keys()->all());
        $courses = array_filter($this->courses->registeredCourses($registrations->keys()->all()), fn ($course) => $course->semester_number === ($current[$course->registration_id]->number ?? null));
        $figures = $this->attendance->forCourseRegistrations(array_keys($courses));
        $titles = $this->courses->courses(array_values(array_unique(array_column($courses, 'course_id'))));
        $short = [];
        foreach ($courses as $id => $course) {
            $percent = $figures[$id]->percent ?? null;
            if ($percent !== null && $percent < $below) $short[$course->registration_id][] = "{$titles[$course->course_id]->code} ({$percent}%)";
        }

        return collect($short)->map(fn ($list, $id) => (object) ['registration' => $registrations[$id], 'detail' => implode(', ', $list), 'values' => ['courses' => implode(', ', $list), 'limit' => (string) $below]]);
    }

    private function examTakers(array $filters, array $programs): Collection
    {
        $exam = $this->exam((int) ($filters['exam_id'] ?? 0));
        if (! $exam) return collect();

        return $this->registrations->forPrograms($programs)->only($this->results->registrations($exam->id))->where('status', '!=', 'dropped')
            ->map(fn ($registration) => (object) ['registration' => $registration, 'detail' => $exam->title, 'values' => ['exam' => $exam->title]]);
    }

    private function exam(int $id): ?object
    {
        return collect($this->results->published())->firstWhere('id', $id);
    }

    private function title(string $kind, array $filters): string
    {
        $about = $kind === 'results' ? $this->exam((int) $filters['exam_id'])?->title : (($program = $this->programs->offerings()->get((int) ($filters['program_id'] ?? 0))) ? "{$program->program} {$program->session}" : 'All Programs');

        return mb_substr(AlertTemplate::KINDS[$kind].' — '.$about, 0, 255);
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['alert' => $message]);
    }
}

<?php

namespace Modules\Scholarships\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\FinanceAccounting\Contracts\StudentCharges;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Scholarships\Models\ScholarshipAward;
use Modules\Scholarships\Models\ScholarshipPosting;
use Modules\Scholarships\Models\ScholarshipType;

class ScholarshipService
{
    public function __construct(
        private RegistrationRoster $registrations, private StudentDirectory $students, private ProgramCatalog $programs, private StudentCharges $charges, private AuditService $audit,
    ) {}

    public function award(int $typeId, int $registrationId, int $from, ?int $to, ?string $note, int $userId): ScholarshipAward
    {
        return DB::transaction(function () use ($typeId, $registrationId, $from, $to, $note, $userId) {
            // The type is locked so that sending the form twice does not make two awards.
            $type = ScholarshipType::whereKey($typeId)->where('is_active', true)->lockForUpdate()->first() ?? $this->fail('type_id', 'Select an active scholarship.');
            $registration = $this->registrations->find($registrationId);
            if ($registration?->status !== 'active') $this->fail('registration_id', 'Select an active student.');
            if (max($from, $to ?? 0) > $this->programs->semesterCount($registration->session_program_id)) $this->fail('to_semester', 'The program does not have that many semesters.');
            if (ScholarshipAward::where(['type_id' => $typeId, 'registration_id' => $registrationId, 'status' => 'active'])->exists()) $this->fail('registration_id', 'This student already has this scholarship.');
            $award = ScholarshipAward::create(['type_id' => $typeId, 'registration_id' => $registrationId, 'kind' => $type->kind, 'value' => $type->value, 'from_semester' => $from, 'to_semester' => $to, 'note' => $note, 'status' => 'active', 'created_by' => $userId]);
            $this->audit->log('scholarship.awarded', 'Scholarship awarded.', $award, ['scholarship' => $type->name, 'registration_id' => $registrationId, 'kind' => $type->kind, 'value' => $type->value]);

            return $award;
        });
    }

    /** No more semesters are posted. Semesters already posted stay on the ledger. */
    public function stop(int $awardId, string $reason): void
    {
        DB::transaction(function () use ($awardId, $reason) {
            $award = $this->lock($awardId);
            $award->update(['status' => 'stopped', 'stop_reason' => $reason]);
            $this->audit->log('scholarship.stopped', 'Scholarship stopped.', $award, ['reason' => $reason]);
        });
    }

    /**
     * Billed semesters that an active scholarship covers and that are not posted yet.
     *
     * @return Collection<int, object{award: ScholarshipAward, person: object, semester: int, bill: int, amount: int}>
     */
    public function due(): Collection
    {
        $awards = ScholarshipAward::with(['type', 'postings' => fn ($query) => $query->whereNull('reversed_at')])->where('status', 'active')->orderBy('id')->get();
        $people = $this->people($awards->pluck('registration_id'));
        $bills = $this->charges->bills($people->where('registration.status', 'active')->keys()->all());
        $rows = collect();
        foreach ($awards as $award) {
            foreach ($bills[$award->registration_id] ?? [] as $semester => $bill) {
                if (! $award->covers($semester) || $award->postings->contains('semester_number', $semester)) continue;
                $amount = $award->amountFor($bill->amount, $bill->discounted);
                if ($amount < 1) continue;
                // A second scholarship for the same bill gets what the first leaves.
                $bill->discounted += $amount;
                $rows->push((object) ['award' => $award, 'person' => $people[$award->registration_id], 'semester' => $semester, 'bill' => $bill->amount, 'amount' => $amount]);
            }
        }

        return $rows;
    }

    /** Post one semester. $amount is what the user reviewed, so that a changed bill is not posted unseen. */
    public function post(int $awardId, int $semester, int $amount, int $userId): void
    {
        DB::transaction(function () use ($awardId, $semester, $amount, $userId) {
            $award = $this->lock($awardId);
            if ($award->postings()->where('semester_number', $semester)->whereNull('reversed_at')->lockForUpdate()->exists()) $this->fail('rows', 'This semester is already posted.');
            if ($this->registrations->find($award->registration_id)?->status !== 'active') $this->fail('rows', 'The student is no longer active.');
            $bill = $this->charges->bills([$award->registration_id])[$award->registration_id][$semester] ?? null;
            if (! $bill || ! $award->covers($semester) || $award->amountFor($bill->amount, $bill->discounted) !== $amount) $this->fail('rows', 'The semester bill has changed. Reload the page and review it.');
            $posting = $this->charges->discount($award->registration_id, $semester, $amount, today()->toDateString(), "Scholarship: {$award->type->name} (Semester {$semester})", $userId);
            $award->postings()->create(['semester_number' => $semester, 'amount' => $amount, 'ledger_posting_id' => $posting, 'created_by' => $userId]);
        });
    }

    public function reverse(int $postingId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($postingId, $reason, $userId) {
            $posting = ScholarshipPosting::with('award.type')->whereKey($postingId)->lockForUpdate()->firstOrFail();
            if ($posting->reversed_at) $this->fail('posting', 'This posting is already reversed.');
            $this->charges->reverse($posting->ledger_posting_id, "Reversal of Scholarship: {$posting->award->type->name} (Semester {$posting->semester_number})", $userId);
            $posting->update(['reversed_at' => now(), 'reversal_reason' => $reason]);
            $this->audit->log('scholarship.reversed', 'Scholarship posting reversed.', $posting, ['reason' => $reason, 'amount' => $posting->amount]);
        });
    }

    /** Names and programs, keyed by registration ID. */
    public function people(iterable $registrationIds): Collection
    {
        $programs = $this->programs->offerings();
        $registrations = $this->registrations->forPrograms($programs->keys()->all())->only(collect($registrationIds)->unique()->all());
        $names = $this->students->names($registrations->pluck('student_id')->unique()->values()->all());

        return $registrations->map(fn ($registration) => (object) [
            'registration' => $registration, 'name' => $names[$registration->student_id]->name ?? '—', 'roll' => $registration->college_roll_number ?? '—',
            'program' => trim($programs->get($registration->session_program_id)?->program.' '.$programs->get($registration->session_program_id)?->session),
        ]);
    }

    private function lock(int $awardId): ScholarshipAward
    {
        $award = ScholarshipAward::whereKey($awardId)->lockForUpdate()->firstOrFail();
        if ($award->status !== 'active') $this->fail('award', 'This scholarship is already stopped.');

        return $award;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

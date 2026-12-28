<?php

namespace Modules\Certificates\Services;

use App\Contracts\CurrentSemesters;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Certificates\Models\Certificate;
use Modules\Certificates\Models\CertificateType;
use Modules\Certificates\Models\ClearanceCheck;
use Modules\Certificates\Models\ClearanceDepartment;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Library\Contracts\LibraryClearance;
use Modules\Settings\Services\SettingsService;

class CertificateService
{
    /** Placeholders allowed in the wording, with what each one stands for. */
    public const PLACEHOLDERS = [
        'name' => 'Student name', 'father_name' => 'Father name', 'cnic' => 'CNIC', 'date_of_birth' => 'Date of birth', 'domicile' => 'Domicile',
        'college_roll_number' => 'College roll number', 'roll_no' => 'University roll number', 'registration_no' => 'University registration number',
        'program' => 'Program', 'session' => 'Session', 'university' => 'University', 'semester' => 'Current semester number', 'institution' => 'Institute name', 'purpose' => 'Purpose of the certificate',
        'he_she' => 'He or She', 'he_she_lower' => 'he or she', 'his_her' => 'his or her', 'him_her' => 'him or her', 'son_daughter' => 'son or daughter',
    ];

    public function __construct(
        private RegistrationRoster $registrations, private StudentDirectory $students, private ProgramCatalog $programs, private CurrentSemesters $semesters,
        private FeeClearance $fees, private SettingsService $settings, private AuditService $audit, private LibraryClearance $library,
    ) {}

    public function request(int $typeId, int $registrationId, ?string $purpose, int $userId): Certificate
    {
        return DB::transaction(function () use ($typeId, $registrationId, $purpose, $userId) {
            // The type is locked so that sending a form twice does not make two requests.
            $type = CertificateType::whereKey($typeId)->where('is_active', true)->lockForUpdate()->first() ?? $this->fail('type_id', 'Select an active certificate type.');
            $this->registration($registrationId);
            if (Certificate::where(['type_id' => $type->id, 'registration_id' => $registrationId, 'status' => 'requested'])->exists()) $this->fail('type_id', 'This certificate is already requested.');

            return Certificate::create(['type_id' => $type->id, 'registration_id' => $registrationId, 'status' => 'requested', 'purpose' => $purpose, 'requested_by' => $userId]);
        });
    }

    /** Request and issue in one step, for a student at the office. */
    public function issueNow(int $typeId, int $registrationId, ?string $purpose, int $userId): Certificate
    {
        return DB::transaction(function () use ($typeId, $registrationId, $purpose, $userId) {
            $certificate = $this->request($typeId, $registrationId, $purpose, $userId);
            $this->issue($certificate->id, $userId);

            return $certificate->refresh();
        });
    }

    public function issue(int $certificateId, int $userId): void
    {
        DB::transaction(function () use ($certificateId, $userId) {
            $certificate = $this->requested($certificateId);
            if ($problems = $this->problems($certificate->type, $certificate->registration_id)) $this->fail('certificate', implode(' ', $problems));
            $body = $this->wording($certificate->type, $certificate->registration_id, $certificate->purpose);
            $year = (int) now()->format('Y');
            DB::table('certificate_sequences')->insertOrIgnore(['year' => $year, 'next_number' => 1]);
            $number = DB::table('certificate_sequences')->where('year', $year)->lockForUpdate()->value('next_number');
            DB::table('certificate_sequences')->where('year', $year)->update(['next_number' => $number + 1]);
            $certificate->update([
                'status' => 'issued', 'number' => 'CERT-'.$year.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'title' => $certificate->type->name, 'body' => $body, 'issued_on' => today(), 'decided_by' => $userId,
                'is_duplicate' => Certificate::where(['type_id' => $certificate->type_id, 'registration_id' => $certificate->registration_id, 'status' => 'issued'])->exists(),
            ]);
            $this->audit->log('certificate.issued', 'Certificate issued.', $certificate, ['number' => $certificate->number, 'type' => $certificate->title]);
        });
    }

    public function reject(int $certificateId, string $reason, int $userId): void
    {
        DB::transaction(fn () => $this->requested($certificateId)->update(['status' => 'rejected', 'reason' => $reason, 'decided_by' => $userId]));
    }

    public function revoke(int $certificateId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($certificateId, $reason, $userId) {
            $certificate = Certificate::whereKey($certificateId)->where('status', 'issued')->lockForUpdate()->first() ?? $this->fail('certificate', 'Only an issued certificate can be cancelled.');
            $certificate->update(['status' => 'revoked', 'reason' => $reason, 'decided_by' => $userId]);
            $this->audit->log('certificate.revoked', 'Certificate cancelled.', $certificate, ['number' => $certificate->number, 'reason' => $reason]);
        });
    }

    /** @return array<int, string> Reasons why the certificate cannot be issued now. */
    public function problems(CertificateType $type, int $registrationId): array
    {
        $problems = [];
        if ($type->needs_completion && $this->registration($registrationId)->status !== 'completed') $problems[] = 'The student has not completed the program.';
        $fee = $this->fees->check([$registrationId])[$registrationId] ?? null;
        if ($type->needs_full_clearance) {
            if ($fee && $fee->balance > 0 && ! $fee->overridden) $problems[] = 'Fees of '.format_currency($fee->balance).' are unpaid.';
            if ($left = $this->clearance($registrationId)->where('cleared', false)->pluck('name')->all()) $problems[] = 'Clearance is missing from '.implode(', ', $left).'.';
        } elseif ($type->needs_fee_clearance && $fee?->blocked) {
            $problems[] = 'Fees of '.format_currency($fee->arrears).' are overdue.';
        }

        return $problems;
    }

    /** Departments that are checked by the system for now, and cannot be cleared by hand. */
    public function automaticDepartments(): Collection
    {
        return $this->library->isInUse() ? ClearanceDepartment::where(['is_active' => true, 'checked_by' => 'library'])->pluck('id') : collect();
    }

    /**
     * How many departments have cleared each student, keyed by registration ID.
     *
     * @return Collection<int, int>
     */
    public function clearedCounts(array $registrationIds): Collection
    {
        $automatic = $this->automaticDepartments();
        $manual = ClearanceCheck::whereIn('registration_id', $registrationIds)->whereIn('department_id', ClearanceDepartment::where('is_active', true)->whereNotIn('id', $automatic)->select('id'))->groupBy('registration_id')->selectRaw('registration_id, COUNT(*) AS total')->pluck('total', 'registration_id');
        $out = $automatic->isEmpty() ? [] : $this->library->booksOut($registrationIds);

        return collect($registrationIds)->mapWithKeys(fn (int $id) => [$id => (int) ($manual[$id] ?? 0) + (isset($out[$id]) ? 0 : $automatic->count())]);
    }

    /** @return Collection<int, object{id: int, name: string, automatic: bool, books: int, cleared: bool, check: ?ClearanceCheck}> */
    public function clearance(int $registrationId): Collection
    {
        $automatic = $this->automaticDepartments();
        $books = $automatic->isEmpty() ? 0 : $this->library->booksOut([$registrationId])[$registrationId] ?? 0;
        $checks = ClearanceCheck::with('clearedBy')->where('registration_id', $registrationId)->get()->keyBy('department_id');

        return ClearanceDepartment::where('is_active', true)->orderBy('name')->get()->toBase()->map(function ($department) use ($checks, $automatic, $books) {
            $check = $checks[$department->id] ?? null;
            $isAutomatic = $automatic->contains($department->id);

            return (object) ['id' => $department->id, 'name' => $department->name, 'automatic' => $isAutomatic, 'books' => $books, 'cleared' => $isAutomatic ? $books === 0 : $check !== null, 'check' => $check];
        });
    }

    public function wording(CertificateType $type, int $registrationId, ?string $purpose): string
    {
        $registration = $this->registration($registrationId);
        $student = $this->students->profiles([$registration->student_id])[$registration->student_id];
        $program = $this->programs->offerings()->get($registration->session_program_id);
        [$he, $his, $him, $child] = match ($student->gender) {
            'Male' => ['He', 'his', 'him', 'son'], 'Female' => ['She', 'her', 'her', 'daughter'], default => ['They', 'their', 'them', 'child'],
        };
        $values = [
            'name' => $student->name, 'father_name' => $student->father_name, 'cnic' => $student->cnic, 'date_of_birth' => $student->date_of_birth ? format_date($student->date_of_birth) : null, 'domicile' => $student->domicile,
            'college_roll_number' => $registration->college_roll_number, 'roll_no' => $registration->roll_no, 'registration_no' => $registration->registration_no,
            'program' => $program?->program, 'session' => $program?->session, 'university' => $program?->university, 'semester' => $this->semesters->current([$registrationId])[$registrationId]->number ?? null,
            'institution' => $this->settings->institution()?->name, 'purpose' => $purpose,
            'he_she' => $he, 'he_she_lower' => mb_strtolower($he), 'his_her' => $his, 'him_her' => $him, 'son_daughter' => $child,
        ];
        $missing = array_filter($this->placeholders($type->body), fn ($name) => trim((string) ($values[$name] ?? '')) === '');
        if ($missing) $this->fail('certificate', 'The certificate needs details that are not recorded: '.implode(', ', array_map(fn ($name) => mb_strtolower(self::PLACEHOLDERS[$name] ?? $name), $missing)).'.');

        // Replaced in one pass, so that braces inside a student's details are never treated as a placeholder.
        return preg_replace_callback('/\{\{\s*([a-z_]+)\s*\}\}/', fn ($match) => (string) $values[$match[1]], $type->body);
    }

    /** @return array<int, string> */
    public function placeholders(string $body): array
    {
        preg_match_all('/\{\{\s*([a-z_]+)\s*\}\}/', $body, $matches);

        return array_values(array_unique($matches[1]));
    }

    /** Names and programs for a list of registrations, keyed by registration ID. */
    public function people(iterable $registrationIds): Collection
    {
        $registrations = collect($registrationIds)->unique()->map(fn ($id) => $this->registrations->find($id))->filter();

        return $this->describe($registrations);
    }

    /** @param  Collection<int, object>  $registrations */
    public function describe(Collection $registrations): Collection
    {
        $students = $this->students->profiles($registrations->pluck('student_id')->unique()->values()->all());
        $programs = $this->programs->offerings();

        return $registrations->mapWithKeys(fn ($registration) => [$registration->id => (object) ['registration' => $registration, 'student' => $students[$registration->student_id] ?? null, 'program' => $programs->get($registration->session_program_id)]]);
    }

    private function requested(int $certificateId): Certificate
    {
        return Certificate::whereKey($certificateId)->where('status', 'requested')->lockForUpdate()->first() ?? $this->fail('certificate', 'This request is already decided.');
    }

    private function registration(int $registrationId): object
    {
        $registration = $this->registrations->find($registrationId);
        if (! $registration || $registration->status === 'pending') $this->fail('certificate', 'The student has no confirmed registration.');

        return $registration;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

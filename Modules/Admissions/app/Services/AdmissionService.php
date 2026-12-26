<?php

namespace Modules\Admissions\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Admissions\Models\AdmissionApplication;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Contracts\ProvisionalRegistrations;
use Modules\IdentityAccess\Services\AuditService;

/**
 * Moves an application through applied, offered, fee pending, and confirmed.
 *
 * Where a step touches both records, the registration is locked before the application,
 * which is the order a fee payment uses.
 */
class AdmissionService
{
    public function __construct(
        private ProvisionalRegistrations $registrations,
        private SeatService $seats,
        private AuditService $audit,
    ) {}

    /** The student who has the inquiry's CNIC, including a deleted one. */
    public function studentFor(AdmissionInquiry $inquiry): ?Student
    {
        return Student::withTrashed()
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cnic, '-', ''), ' ', ''), '(', ''), ')', '') = ?", [preg_replace('/\D/', '', $inquiry->cnic)])
            ->first();
    }

    /** @param  int|array<string, mixed>  $student  An existing student's ID, or the details of a new applicant. */
    public function apply(int|array $student, int $sessionProgramId, ?int $inquiryId, ?string $remarks, ?int $userId): AdmissionApplication
    {
        return DB::transaction(function () use ($student, $sessionProgramId, $inquiryId, $remarks, $userId) {
            $student = is_array($student)
                ? Student::create($student + ['status' => 'draft', 'registration_step' => 1])
                : Student::whereKey($student)->lockForUpdate()->firstOrFail();
            if (AdmissionApplication::open()->where('student_id', $student->id)->where('session_program_id', $sessionProgramId)->exists()) {
                $this->fail('session_program_id', 'This student already has an open application for the selected program.');
            }
            if ($this->registrations->blocked($student->id, $sessionProgramId)) {
                $this->fail('session_program_id', 'This student already has a registration in the selected program.');
            }
            $application = AdmissionApplication::create([
                'student_id' => $student->id, 'session_program_id' => $sessionProgramId, 'admission_inquiry_id' => $inquiryId,
                'remarks' => $remarks, 'created_by' => $userId,
            ]);
            $this->log($application, 'created');

            return $application;
        });
    }

    /** Issue an offer, or change the expiry date of one already issued. */
    public function offer(int $id, string $expiresOn): void
    {
        DB::transaction(function () use ($id, $expiresOn) {
            $application = $this->lock($id, ['applied', 'offered']);
            if ($application->student->trashed() || $application->student->status === 'draft') {
                $this->fail('application', 'Complete the student profile before issuing an offer.');
            }
            $application->update(['status' => 'offered', 'offered_at' => $application->offered_at ?? now(), 'offer_expires_on' => $expiresOn]);
            $this->log($application, 'offered', ['offer_expires_on' => $expiresOn]);
        });
    }

    /** Take a seat and open the registration that Finance bills. */
    public function accept(int $id): void
    {
        DB::transaction(function () use ($id) {
            $application = $this->lock($id, ['offered']);
            if ($application->offerExpired()) $this->fail('application', 'This offer has expired. Extend it before accepting.');
            $this->seats->take($application->session_program_id);
            $registration = $this->registrations->open($application->student_id, $application->session_program_id);
            $application->update(['status' => 'fee_pending', 'accepted_at' => now(), 'registration_id' => $registration]);
            $this->log($application, 'accepted', ['registration_id' => $registration]);
        });
    }

    /** Confirm the admission billed through a registration, if one is waiting for payment. */
    public function confirmPaid(int $registrationId, string $challanNumber): void
    {
        $id = AdmissionApplication::where('registration_id', $registrationId)->where('status', 'fee_pending')->value('id');
        if ($id) $this->confirm($id, $registrationId, 'Challan '.$challanNumber);
    }

    public function confirmManually(int $id, string $reason): void
    {
        $application = AdmissionApplication::findOrFail($id);
        if ($application->status !== 'fee_pending') $this->fail('application', 'Only an application waiting for its fee can be confirmed.');
        $this->confirm($id, $application->registration_id, 'Without Payment', $reason);
    }

    private function confirm(int $id, int $registrationId, string $through, ?string $reason = null): void
    {
        DB::transaction(function () use ($id, $registrationId, $through, $reason) {
            $this->registrations->activate($registrationId);
            $application = $this->lock($id, ['fee_pending']);
            $application->update(['status' => 'confirmed', 'confirmed_at' => now(), 'confirmed_through' => $through, 'decision_reason' => $reason]);
            $this->log($application, 'confirmed', ['through' => $through, 'reason' => $reason]);
        });
    }

    /**
     * Reject or withdraw an application, releasing its seat.
     *
     * @return int The balance left on the student's ledger.
     */
    public function close(int $id, string $outcome, string $reason): int
    {
        return DB::transaction(function () use ($id, $outcome, $reason) {
            $current = AdmissionApplication::findOrFail($id);
            $balance = $current->status === 'fee_pending' ? $this->registrations->release($current->registration_id) : 0;
            $application = $this->lock($id, [$current->status]);
            $allowed = $outcome === 'rejected' ? ['applied', 'offered'] : ['applied', 'offered', 'fee_pending'];
            if (! in_array($application->status, $allowed, true)) {
                $this->fail('outcome', $application->status === 'fee_pending' ? 'An accepted offer can only be withdrawn.' : 'This application is already closed.');
            }
            $application->update(['status' => $outcome, 'closed_at' => now(), 'decision_reason' => $reason]);
            $this->log($application, $outcome, ['reason' => $reason]);

            return $balance;
        });
    }

    /** @param  array<int, string>  $statuses */
    private function lock(int $id, array $statuses): AdmissionApplication
    {
        $application = AdmissionApplication::whereKey($id)->lockForUpdate()->firstOrFail();
        if (! in_array($application->status, $statuses, true)) $this->fail('application', 'This application has changed. Reload the page and try again.');

        return $application;
    }

    private function log(AdmissionApplication $application, string $event, array $properties = []): void
    {
        $this->audit->log("admission.{$event}", "Admission application {$event}.", $application, $application->only(['student_id', 'session_program_id']) + $properties);
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

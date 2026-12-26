<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Validation\ValidationException;
use Modules\FinanceAccounting\Contracts\ProvisionalRegistrations;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class ProvisionalRegistrationService implements ProvisionalRegistrations
{
    public function __construct(private StudentLedgerService $ledger) {}

    public function blocked(int $studentId, int $sessionProgramId): bool
    {
        $existing = $this->existing($studentId, $sessionProgramId)->first();

        return $existing !== null && ! $this->reusable($existing);
    }

    public function open(int $studentId, int $sessionProgramId): int
    {
        $registration = $this->existing($studentId, $sessionProgramId)->lockForUpdate()->first();
        if ($registration && ! $this->reusable($registration)) {
            throw ValidationException::withMessages(['registration' => 'This student already has a registration in the selected program. Check Student Registration, including deleted records.']);
        }

        $details = ['status' => 'pending', 'enrollment_date' => now()->toDateString()];
        $registration
            ? $registration->update($details)
            : $registration = ProgramEnrollment::create($details + ['student_id' => $studentId, 'session_program_id' => $sessionProgramId]);
        $this->ledger->ensureStudentAccount($registration);

        return $registration->id;
    }

    public function activate(int $registrationId): void
    {
        $this->lockPending($registrationId)->update(['status' => 'active']);
    }

    public function release(int $registrationId): int
    {
        $registration = $this->lockPending($registrationId);
        foreach ($registration->challans()->whereNotNull('ledger_amount')->where('status', 'unpaid')->get() as $challan) {
            $this->ledger->cancelChallan($registration, $challan);
        }
        $registration->update(['status' => 'dropped']);

        return $this->ledger->balance($this->ledger->ensureStudentAccount($registration));
    }

    public function summary(int $registrationId): object
    {
        $registration = ProgramEnrollment::withTrashed()->with('ledgerAccount')->findOrFail($registrationId);
        $lines = $registration->ledgerAccount?->lines()->whereHas('entry', fn ($query) => $query->whereNotNull('posted_at'));
        $billed = (int) $lines?->clone()->sum('debit');
        $credited = (int) $lines?->clone()->sum('credit');

        return (object) [
            'status' => $registration->trashed() ? 'deleted' : $registration->status,
            'college_roll_number' => $registration->college_roll_number,
            'billed' => $billed,
            'credited' => $credited,
            'balance' => $billed - $credited,
            'unpaid_challans' => $registration->challans()->where('status', 'unpaid')->count(),
        ];
    }

    private function existing(int $studentId, int $sessionProgramId)
    {
        return ProgramEnrollment::withTrashed()->where('student_id', $studentId)->where('session_program_id', $sessionProgramId);
    }

    private function reusable(ProgramEnrollment $registration): bool
    {
        return ! $registration->trashed() && $registration->status === 'dropped' && ! $registration->hasRecordedPayments();
    }

    private function lockPending(int $registrationId): ProgramEnrollment
    {
        $registration = ProgramEnrollment::whereKey($registrationId)->lockForUpdate()->firstOrFail();
        if ($registration->status !== 'pending') {
            throw ValidationException::withMessages(['registration' => 'This registration is no longer pending. Reload the page.']);
        }

        return $registration;
    }
}

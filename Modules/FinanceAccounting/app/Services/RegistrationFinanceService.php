<?php

namespace Modules\FinanceAccounting\Services;

use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\SemesterBill;

class RegistrationFinanceService implements RegistrationFinance
{
    public function hasFinancialActivity(int $registrationId): bool
    {
        // Every ledger operation takes the same row lock before posting.
        $registration = ProgramEnrollment::withTrashed()->whereKey($registrationId)->lockForUpdate()->firstOrFail();

        return $registration->ledgerAccount()->whereHas('lines')->exists()
            || $registration->challans()->withTrashed()->exists()
            || $registration->feePackage()->withTrashed()->exists();
    }

    public function hasRegistrations(array $sessionProgramIds): bool
    {
        return $sessionProgramIds !== []
            && ProgramEnrollment::withTrashed()->whereIn('session_program_id', $sessionProgramIds)->exists();
    }

    public function semesterBilled(int $studentSemesterId): bool
    {
        return SemesterBill::active()->where('student_semester_id', $studentSemesterId)->exists();
    }

    public function occupiedSeats(array $sessionProgramIds): array
    {
        if ($sessionProgramIds === []) return [];

        $counts = ProgramEnrollment::whereIn('session_program_id', $sessionProgramIds)->where('status', '!=', 'dropped')
            ->groupBy('session_program_id')->selectRaw('session_program_id, COUNT(*) AS seats')->pluck('seats', 'session_program_id');

        return collect($sessionProgramIds)->mapWithKeys(fn ($id) => [$id => (int) ($counts[$id] ?? 0)])->all();
    }
}

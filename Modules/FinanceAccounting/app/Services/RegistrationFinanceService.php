<?php

namespace Modules\FinanceAccounting\Services;

use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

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
}

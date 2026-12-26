<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * Registration facts that Finance publishes to other modules.
 *
 * Other modules depend on this interface, never on Finance models or tables.
 */
interface RegistrationFinance
{
    /**
     * Whether charges, challans, or a legacy fee package were ever recorded for the registration.
     *
     * Inside a transaction this also locks the registration, so Finance cannot post
     * to it until the caller has finished.
     */
    public function hasFinancialActivity(int $registrationId): bool;

    /**
     * Whether any registration, including deleted ones, belongs to the given session programs.
     *
     * @param  array<int, int>  $sessionProgramIds
     */
    public function hasRegistrations(array $sessionProgramIds): bool;
}

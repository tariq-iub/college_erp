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

    /** Whether a student's semester, identified by its Academics ID, has a bill that is not reversed. */
    public function semesterBilled(int $studentSemesterId): bool;

    /**
     * Registrations that hold a seat, keyed by session program ID, with zero for programs that
     * have none. Deleted and dropped registrations do not hold a seat.
     *
     * @param  array<int, int>  $sessionProgramIds
     * @return array<int, int>
     */
    public function occupiedSeats(array $sessionProgramIds): array;
}

<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * Registrations that exist only so an admission fee can be billed.
 *
 * A provisional registration has the status "pending". It holds a seat and has a
 * ledger, and becomes active when the admission is confirmed. Call the methods that
 * change a registration inside a transaction; each locks the registration.
 */
interface ProvisionalRegistrations
{
    /** Whether the student already has a registration that prevents a new admission to the program. */
    public function blocked(int $studentId, int $sessionProgramId): bool;

    /** Open a pending registration and return its ID. An earlier dropped, unpaid registration is reopened. */
    public function open(int $studentId, int $sessionProgramId): int;

    /** Make a pending registration active. */
    public function activate(int $registrationId): void;

    /**
     * Drop a pending registration and cancel its unpaid challans.
     *
     * Posted charges are not reversed.
     *
     * @return int The balance left on the ledger.
     */
    public function release(int $registrationId): int;

    /** @return object{status: string, college_roll_number: ?string, billed: int, credited: int, balance: int, unpaid_challans: int} */
    public function summary(int $registrationId): object;
}

<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * Posts scholarships and fines to a student's ledger. Amounts are positive whole numbers.
 *
 * Call these methods inside the transaction that changes the calling module's record.
 */
interface StudentCharges
{
    /**
     * Semester bills that are not reversed, keyed by registration ID and semester number. "discounted" is
     * the part of the bill that scholarships already cover.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, array<int, object{amount: int, discounted: int}>>
     */
    public function bills(array $registrationIds): array;

    /**
     * Post a scholarship against a semester bill. It is refused when it exceeds what is left of the bill,
     * or when an unpaid challan already asks for the same money.
     *
     * @return int The posting ID.
     */
    public function discount(int $registrationId, int $semester, int $amount, string $date, string $narration, ?int $userId): int;

    /**
     * Charge a fine, such as a library fine.
     *
     * @return int The posting ID.
     */
    public function fine(int $registrationId, int $amount, string $date, string $narration, ?int $userId): int;

    /** Reverse a scholarship or a fine. A fine that is already paid or on an unpaid challan is refused. */
    public function reverse(int $postingId, string $narration, ?int $userId): void;
}

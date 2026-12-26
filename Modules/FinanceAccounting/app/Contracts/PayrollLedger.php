<?php

namespace Modules\FinanceAccounting\Contracts;

/**
 * Posts payroll to the ledger. Amounts are positive whole numbers.
 *
 * Call these methods inside the transaction that changes the payroll record.
 */
interface PayrollLedger
{
    /**
     * Post the salaries of a month: the whole amount is an expense, and is owed to employees and to
     * whoever the deductions are for.
     *
     * @return int The posting ID.
     */
    public function accrue(int $runId, string $date, string $narration, int $gross, int $deductions, ?int $userId): int;

    /**
     * Post a payment of net salaries, or of deductions held. Without a bank it is a cash payment.
     *
     * @return int The posting ID.
     */
    public function pay(int $runId, bool $deductions, string $date, string $narration, int $amount, ?int $bankId, ?string $reference, ?int $userId): int;

    /** Reverse a posting. A payment matched to a bank statement is refused. */
    public function reverse(int $postingId, string $narration, ?int $userId): void;
}

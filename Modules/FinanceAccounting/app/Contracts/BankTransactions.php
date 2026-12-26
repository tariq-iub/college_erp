<?php

namespace Modules\FinanceAccounting\Contracts;

use Illuminate\Support\Collection;

/** Money that Finance has recorded in and out of each bank account. */
interface BankTransactions
{
    /**
     * Bank accounts keyed by ID.
     *
     * @return array<int, string>
     */
    public function banks(bool $activeOnly = false): array;

    /**
     * Transactions of a bank, oldest first, keyed by a permanent key. Money in is positive. Cancelled
     * and reversed payments are left out.
     *
     * Pass $lock with keys inside a transaction to keep them unchanged until it ends.
     *
     * @param  array<int, string>|null  $keys  Only these transactions.
     * @return Collection<string, object{key: string, date: string, description: string, reference: ?string, amount: int}>
     */
    public function forBank(int $bankId, ?array $keys = null, bool $lock = false): Collection;

    /** @return object{count: int, amount: int} Challans paid without recording which bank took the deposit. */
    public function depositsWithoutBank(): object;

    /**
     * Post a bank charge (negative) or bank profit (positive).
     *
     * @return string The transaction key.
     */
    public function postAdjustment(int $bankId, string $date, int $amount, string $narration, ?int $userId): string;

    /** Reverse a bank charge or profit. Other transactions are left as they are. */
    public function reverseAdjustment(string $key, ?int $userId): void;
}

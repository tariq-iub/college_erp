<?php

namespace Modules\FinanceAccounting\Contracts;

use Illuminate\Support\Collection;

/** Ledger totals for reports. */
interface FinanceFigures
{
    /**
     * Debit and credit totals of each account with entries between two dates. Student accounts are
     * added up as one. Without a start date, everything up to the end date counts.
     *
     * @return Collection<int, object{code: string, name: string, type: string, debit: int, credit: int}>
     */
    public function accounts(?string $from, string $to): Collection;

    /**
     * Challans paid between two dates, by deposit date.
     *
     * @return Collection<int, object{challan_no: string, date: string, registration_id: int, session_program_id: int, bank: ?string, deposit_slip_no: ?string, amount: int, fine: int}>
     */
    public function collections(string $from, string $to): Collection;
}

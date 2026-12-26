<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\FinanceAccounting\Contracts\FinanceFigures;
use Modules\FinanceAccounting\Models\Expense;
use Modules\FinanceAccounting\Models\FeeChallan;

class FinanceFiguresService implements FinanceFigures
{
    public function accounts(?string $from, string $to): Collection
    {
        $student = 'a.student_registration_id IS NOT NULL';

        return DB::table('journal_lines as l')->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')->join('ledger_accounts as a', 'a.id', '=', 'l.ledger_account_id')
            ->whereNotNull('e.posted_at')->whereDate('e.entry_date', '<=', $to)->when($from, fn ($query) => $query->whereDate('e.entry_date', '>=', $from))
            ->selectRaw("CASE WHEN $student THEN 'STUDENTS' ELSE a.code END AS account_code, CASE WHEN $student THEN 'Student Receivables' ELSE a.name END AS account_name, a.type AS account_type, SUM(l.debit) AS debit, SUM(l.credit) AS credit")
            ->groupByRaw("CASE WHEN $student THEN 'STUDENTS' ELSE a.code END, CASE WHEN $student THEN 'Student Receivables' ELSE a.name END, a.type")
            ->get()->map(fn ($row) => (object) ['code' => $row->account_code, 'name' => $row->account_name, 'type' => $row->account_type, 'debit' => (int) $row->debit, 'credit' => (int) $row->credit])
            ->sortBy([['type', 'asc'], ['name', 'asc']])->values();
    }

    public function collections(string $from, string $to): Collection
    {
        return FeeChallan::where('status', 'paid')->whereNotNull('ledger_amount')->whereRaw('COALESCE(deposited_on, DATE(paid_at)) BETWEEN ? AND ?', [$from, $to.' 23:59:59'])
            ->with(['bank', 'enrollment' => fn ($query) => $query->withTrashed()])->orderByRaw('COALESCE(deposited_on, DATE(paid_at))')->orderBy('id')->get()
            ->map(fn (FeeChallan $challan) => (object) [
                'challan_no' => $challan->challan_no, 'date' => ($challan->deposited_on ?? $challan->paid_at)->toDateString(), 'registration_id' => $challan->program_enrollment_id,
                'session_program_id' => $challan->enrollment->session_program_id, 'bank' => $challan->bank?->bank_name, 'deposit_slip_no' => $challan->deposit_slip_no,
                'amount' => (int) $challan->paid_amount, 'fine' => (int) $challan->fine_amount,
            ])->toBase();
    }

    /** @return array<string, int> */
    public function overview(): array
    {
        $today = today()->toDateString();
        $month = $this->accounts(today()->startOfMonth()->toDateString(), $today);
        $all = $this->accounts(null, $today);
        $net = fn (Collection $accounts, string $type) => $accounts->where('type', $type)->sum(fn ($account) => in_array($type, ['income', 'liability'], true) ? $account->credit - $account->debit : $account->debit - $account->credit);
        $balance = fn (string $code) => ($account = $all->firstWhere('code', $code)) ? $account->debit - $account->credit : 0;
        $unpaid = FeeChallan::where('status', 'unpaid')->whereNotNull('ledger_amount');

        return [
            'collected' => (int) $this->collections(today()->startOfMonth()->toDateString(), $today)->sum('amount'), 'income' => $net($month, 'income'), 'expense' => $net($month, 'expense'),
            'cash' => $balance('BANK-CASH'), 'receivable' => $balance('STUDENTS'), 'payable' => $net($all, 'liability'),
            'unpaid_challans' => (clone $unpaid)->count(), 'overdue_challans' => (clone $unpaid)->whereDate('due_date', '<', $today)->count(), 'overdue_amount' => (int) (clone $unpaid)->whereDate('due_date', '<', $today)->sum('ledger_amount'),
            'unpaid_expenses' => Expense::whereIn('status', ['unpaid', 'partially_paid'])->count(),
        ];
    }
}

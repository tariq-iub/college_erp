<?php
namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\DataLibrary\Models\ExpenseHead;
use Modules\FinanceAccounting\Models\{Bank, Expense, JournalEntry, LedgerAccount, PaymentVoucher, Vendor};

class ExpenseLedgerService
{
    private function amount(mixed $amount): int {
        if (! is_int($amount) || $amount < 1 || $amount > 9999999999) throw ValidationException::withMessages(['amount' => 'Enter a positive whole amount up to 9,999,999,999.']);
        return $amount;
    }
    private function number(string $key, string $prefix): string {
        $year = now()->format('Y'); $period = $key.$year;
        DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $next = (int) DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        if ($next > 9999) throw ValidationException::withMessages(['number' => 'The yearly numbering limit has been reached.']);
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $next + 1]);
        return $prefix.$year.str_pad((string) $next, 4, '0', STR_PAD_LEFT);
    }
    private function post(string $date, string $narration, string $type, LedgerAccount $debit, LedgerAccount $credit, int $amount, ?int $userId, $reference): JournalEntry {
        if ($debit->id === $credit->id) throw new \LogicException('Journal accounts must be distinct.');
        $period = now()->format('Ym');
        DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $number = DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $number + 1]);
        $entry = JournalEntry::create(['entry_number' => 'JE-'.$period.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'entry_date' => $date, 'narration' => mb_substr($narration, 0, 255), 'entry_type' => $type, 'created_by' => $userId, 'reference_type' => $reference->getMorphClass(), 'reference_id' => $reference->id]);
        $entry->lines()->create(['ledger_account_id' => $debit->id, 'debit' => $amount, 'credit' => 0]);
        $entry->lines()->create(['ledger_account_id' => $credit->id, 'debit' => 0, 'credit' => $amount]);
        $totals = $entry->lines()->selectRaw('SUM(debit) AS debit_total, SUM(credit) AS credit_total')->first();
        if ((int) $totals->debit_total !== $amount || (int) $totals->credit_total !== $amount) throw new \LogicException('Journal entries must balance.');
        DB::table('journal_entries')->where('id', $entry->id)->update(['posted_at' => now()]);
        return $entry->refresh();
    }
    public function recordExpense(array $data, ?int $userId): Expense {
        return DB::transaction(function () use ($data, $userId) {
            $amount = $this->amount($data['amount'] ?? null);
            if (! isset($data['narration']) || ! is_string($data['narration']) || trim($data['narration']) === '') throw ValidationException::withMessages(['narration' => 'A narration is required.']);
            $head = ExpenseHead::with('ledgerAccount')->where('is_active', true)->lockForUpdate()->findOrFail($data['expense_head_id']);
            $vendor = Vendor::with('ledgerAccount')->where('is_active', true)->lockForUpdate()->findOrFail($data['vendor_id']);
            if (! $head->ledgerAccount || ! $head->ledgerAccount->is_active || $head->ledgerAccount->type !== 'expense' || ! $vendor->ledgerAccount || ! $vendor->ledgerAccount->is_active || $vendor->ledgerAccount->type !== 'liability') throw ValidationException::withMessages(['expense_head_id' => 'Select active expense and vendor accounts.']);
            $expense = Expense::create(array_merge(\Illuminate\Support\Arr::only($data, ['expense_date', 'due_date', 'expense_head_id', 'vendor_id', 'bill_reference', 'amount', 'narration']), ['expense_number' => $this->number('E', 'EXP-'), 'paid_amount' => 0, 'status' => 'unpaid', 'created_by' => $userId]));
            $entry = $this->post($data['expense_date'], $data['narration'], 'expense_accrual', $head->ledgerAccount, $vendor->ledgerAccount, $amount, $userId, $expense);
            $expense->update(['journal_entry_id' => $entry->id]);
            return $expense;
        });
    }
    public function recordPaymentVoucher(Expense $expense, array $data, ?int $userId): PaymentVoucher {
        return DB::transaction(function () use ($expense, $data, $userId) {
            $expense = Expense::with(['vendor.ledgerAccount'])->lockForUpdate()->findOrFail($expense->id);
            $amount = $this->amount($data['amount'] ?? null);
            if ($expense->status === 'cancelled' || $amount > $expense->amount - $expense->paid_amount) throw ValidationException::withMessages(['amount' => 'Payment cannot exceed the outstanding expense balance.']);
            if (! in_array($data['payment_method'], ['cash','bank_transfer','cheque','online'], true)) throw ValidationException::withMessages(['payment_method' => 'Select a valid payment method.']);
            if ($data['payment_method'] !== 'cash') Bank::where('is_active', true)->findOrFail($data['bank_id'] ?? null); else $data['bank_id'] = null;
            $cash = LedgerAccount::where('code', 'BANK-CASH')->where('is_system', true)->where('is_active', true)->where('type', 'asset')->firstOrFail();
            $vendorAccount = $expense->vendor?->ledgerAccount;
            if (! $vendorAccount || $vendorAccount->type !== 'liability') throw ValidationException::withMessages(['vendor' => 'The vendor liability account is unavailable.']);
            $voucher = PaymentVoucher::create(array_merge(\Illuminate\Support\Arr::only($data, ['payment_date', 'amount', 'payment_method', 'bank_id', 'reference_number', 'narration']), ['voucher_number' => $this->number('P', 'PV-'), 'expense_id' => $expense->id, 'vendor_id' => $expense->vendor_id, 'status' => 'posted', 'created_by' => $userId]));
            $entry = $this->post($data['payment_date'], ($data['narration'] ?? null) ?: 'Payment '.$voucher->voucher_number, 'expense_payment', $vendorAccount, $cash, $amount, $userId, $voucher);
            $voucher->update(['journal_entry_id' => $entry->id]);
            $paid = $expense->paid_amount + $amount;
            $expense->update(['paid_amount' => $paid, 'status' => $paid === $expense->amount ? 'paid' : 'partially_paid']);
            return $voucher;
        });
    }
    public function cancelVoucher(PaymentVoucher $voucher, ?int $userId): void {
        DB::transaction(function () use ($voucher, $userId) {
            $expense = Expense::lockForUpdate()->findOrFail($voucher->expense_id);
            $voucher = PaymentVoucher::with('journalEntry.lines.account')->lockForUpdate()->findOrFail($voucher->id);
            if ($voucher->status !== 'posted' || ! $voucher->journalEntry) throw ValidationException::withMessages(['voucher' => 'Only a posted voucher can be cancelled.']);
            app(LedgerPostingService::class)->refuseReconciled('voucher-'.$voucher->id);
            $lines = $voucher->journalEntry->lines; $debit = $lines->first(fn ($line) => $line->credit > 0); $credit = $lines->first(fn ($line) => $line->debit > 0);
            if (! $debit || ! $credit) throw new \LogicException('The original payment entry is incomplete.');
            $this->post(now()->toDateString(), 'Reversal of '.$voucher->voucher_number, 'adjustment', $debit->account, $credit->account, $voucher->amount, $userId, $voucher);
            $voucher->update(['status' => 'cancelled']);
            $paid = $expense->paid_amount - $voucher->amount;
            if ($paid < 0) throw new \LogicException('The expense payment total is inconsistent.');
            $expense->update(['paid_amount' => $paid, 'status' => $paid === 0 ? 'unpaid' : 'partially_paid']);
        });
    }
    public function cancelExpense(Expense $expense, ?int $userId): void {
        DB::transaction(function () use ($expense, $userId) {
            $expense = Expense::with('journalEntry.lines.account')->lockForUpdate()->findOrFail($expense->id);
            if ($expense->status !== 'unpaid' || $expense->paid_amount !== 0 || ! $expense->journalEntry) throw ValidationException::withMessages(['expense' => 'Only an unpaid expense can be cancelled.']);
            $lines = $expense->journalEntry->lines; $debit = $lines->first(fn ($line) => $line->credit > 0); $credit = $lines->first(fn ($line) => $line->debit > 0);
            if (! $debit || ! $credit) throw new \LogicException('The original expense entry is incomplete.');
            $this->post(now()->toDateString(), 'Reversal of '.$expense->expense_number, 'adjustment', $debit->account, $credit->account, $expense->amount, $userId, $expense);
            $expense->update(['status' => 'cancelled']);
        });
    }
}

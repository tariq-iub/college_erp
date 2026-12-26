<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\BankReconciliation\Contracts\ReconciledTransactions;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Modules\FinanceAccounting\Contracts\PayrollLedger;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LedgerAccount;
use Modules\FinanceAccounting\Models\LedgerPosting;
use Modules\FinanceAccounting\Models\PaymentVoucher;

/** Entries that Payroll and Bank Reconciliation post through Finance, and the transactions of each bank. */
class LedgerPostingService implements BankTransactions, PayrollLedger
{
    private const MAX_AMOUNT = 9999999999;

    public function accrue(int $runId, string $date, string $narration, int $gross, int $deductions, ?int $userId): int
    {
        if ($deductions < 0 || $deductions > $gross) throw new \InvalidArgumentException('Deductions cannot be more than the salaries.');

        return $this->record('salary_accrual', $runId, null, $date, $narration, null, $gross, ['SALARY-EXPENSE' => $gross, 'SALARY-PAYABLE' => $deductions - $gross, 'PAYROLL-DEDUCTIONS' => -$deductions], $userId)->id;
    }

    public function pay(int $runId, bool $deductions, string $date, string $narration, int $amount, ?int $bankId, ?string $reference, ?int $userId): int
    {
        if ($bankId && ! Bank::whereKey($bankId)->where('is_active', true)->exists()) throw ValidationException::withMessages(['bank_id' => 'Select an active bank.']);

        return $this->record($deductions ? 'deductions_payment' : 'salary_payment', $runId, $bankId, $date, $narration, $reference, $amount, [$deductions ? 'PAYROLL-DEDUCTIONS' : 'SALARY-PAYABLE' => $amount, 'BANK-CASH' => -$amount], $userId)->id;
    }

    public function reverse(int $postingId, string $narration, ?int $userId): void
    {
        DB::transaction(function () use ($postingId, $narration, $userId) {
            $posting = LedgerPosting::whereKey($postingId)->lockForUpdate()->firstOrFail();
            if ($posting->reversal_entry_id) throw ValidationException::withMessages(['posting' => 'This entry is already reversed.']);
            $this->refuseReconciled('posting-'.$posting->id);
            $lines = JournalEntry::findOrFail($posting->journal_entry_id)->lines()->with('account')->get()->mapWithKeys(fn ($line) => [$line->account->code => $line->credit - $line->debit])->all();
            $posting->update(['reversal_entry_id' => $this->post(today()->toDateString(), $narration, 'adjustment', $lines, $posting, $userId)->id]);
        });
    }

    public function banks(bool $activeOnly = false): array
    {
        return Bank::query()->when($activeOnly, fn ($query) => $query->where('is_active', true), fn ($query) => $query->withTrashed())->orderBy('bank_name')->orderBy('id')->get()
            ->mapWithKeys(fn (Bank $bank) => [$bank->id => "{$bank->bank_name} — {$bank->account_number}"])->all();
    }

    public function forBank(int $bankId, ?array $keys = null, bool $lock = false): Collection
    {
        $ids = [];
        foreach ($keys ?? [] as $key) if (preg_match('/^(challan|voucher|posting)-(\d{1,18})$/', $key, $match)) $ids[$match[1]][] = (int) $match[2];
        $only = fn ($query, string $kind) => $query->where('bank_id', $bankId)->when($keys !== null, fn ($query) => $query->whereIn('id', $ids[$kind] ?? []))->when($lock, fn ($query) => $query->lockForUpdate())->orderBy('id')->get();
        $row = fn (string $key, $date, string $description, ?string $reference, int $amount) => (object) ['key' => $key, 'date' => $date->toDateString(), 'description' => $description, 'reference' => $reference, 'amount' => $amount];

        return collect()
            ->concat($only(FeeChallan::where('status', 'paid')->whereNotNull('ledger_amount'), 'challan')->map(fn ($challan) => $row('challan-'.$challan->id, $challan->deposited_on ?? $challan->paid_at, 'Fee Challan '.$challan->challan_no, $challan->deposit_slip_no, (int) $challan->paid_amount)))
            ->concat($only(PaymentVoucher::where('status', 'posted'), 'voucher')->load('vendor')->map(fn ($voucher) => $row('voucher-'.$voucher->id, $voucher->payment_date, trim($voucher->voucher_number.' '.$voucher->vendor?->name), $voucher->reference_number, -$voucher->amount)))
            ->concat($only(LedgerPosting::whereNull('reversal_entry_id'), 'posting')->map(fn ($posting) => $row('posting-'.$posting->id, $posting->posted_on, $posting->narration, $posting->reference, in_array($posting->purpose, LedgerPosting::RECEIPTS, true) ? $posting->amount : -$posting->amount)))
            ->sortBy([['date', 'asc'], ['key', 'asc']])->keyBy('key');
    }

    public function depositsWithoutBank(): object
    {
        $row = FeeChallan::where('status', 'paid')->whereNotNull('ledger_amount')->whereNull('bank_id')->selectRaw('COUNT(*) AS challans, COALESCE(SUM(paid_amount), 0) AS amount')->first();

        return (object) ['count' => (int) $row->challans, 'amount' => (int) $row->amount];
    }

    public function postAdjustment(int $bankId, string $date, int $amount, string $narration, ?int $userId): string
    {
        $size = abs($amount);
        $lines = $amount < 0 ? ['BANK-CHARGES' => $size, 'BANK-CASH' => -$size] : ['BANK-CASH' => $size, 'BANK-PROFIT' => -$size];

        return 'posting-'.$this->record($amount < 0 ? 'bank_charge' : 'bank_profit', null, $bankId, $date, $narration, null, $size, $lines, $userId)->id;
    }

    public function reverseAdjustment(string $key, ?int $userId): void
    {
        $posting = preg_match('/^posting-(\d{1,18})$/', $key, $match) ? LedgerPosting::whereIn('purpose', ['bank_charge', 'bank_profit'])->whereNull('reversal_entry_id')->find($match[1]) : null;
        if ($posting) $this->reverse($posting->id, 'Reversal of '.$posting->narration, $userId);
    }

    /** Call this with the source record locked, before cancelling a payment. */
    public function refuseReconciled(string $key): void
    {
        if (app(ReconciledTransactions::class)->includes($key)) throw ValidationException::withMessages(['posting' => 'This payment is matched to a bank statement. Remove the match first.']);
    }

    /** @param  array<string, int>  $lines  Amounts keyed by system account code: debits are positive and credits negative. */
    private function record(string $purpose, ?int $sourceId, ?int $bankId, string $date, string $narration, ?string $reference, int $amount, array $lines, ?int $userId): LedgerPosting
    {
        if ($amount < 1 || $amount > self::MAX_AMOUNT) throw ValidationException::withMessages(['amount' => 'Enter a positive whole amount up to 9,999,999,999.']);

        return DB::transaction(function () use ($purpose, $sourceId, $bankId, $date, $narration, $reference, $amount, $lines, $userId) {
            $posting = LedgerPosting::create(['purpose' => $purpose, 'source_id' => $sourceId, 'bank_id' => $bankId, 'posted_on' => $date, 'amount' => $amount, 'narration' => mb_substr($narration, 0, 255), 'reference' => $reference, 'created_by' => $userId]);
            $posting->update(['journal_entry_id' => $this->post($date, $narration, $purpose, $lines, $posting, $userId)->id]);

            return $posting;
        });
    }

    private function post(string $date, string $narration, string $type, array $lines, LedgerPosting $reference, ?int $userId): JournalEntry
    {
        $lines = array_filter($lines);
        if (array_sum($lines) !== 0 || count($lines) < 2) throw new \LogicException('Journal entries must balance.');
        $accounts = LedgerAccount::whereIn('code', array_keys($lines))->where('is_system', true)->where('is_active', true)->pluck('id', 'code');
        if ($accounts->count() !== count($lines)) throw new \LogicException('A system ledger account is missing or inactive.');
        $period = now()->format('Ym');
        DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $number = DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $number + 1]);
        $entry = JournalEntry::create(['entry_number' => 'JE-'.$period.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'entry_date' => $date, 'narration' => mb_substr($narration, 0, 255), 'entry_type' => $type, 'created_by' => $userId, 'reference_type' => $reference->getMorphClass(), 'reference_id' => $reference->id]);
        foreach ($lines as $code => $amount) $entry->lines()->create(['ledger_account_id' => $accounts[$code], 'debit' => max(0, $amount), 'credit' => max(0, -$amount)]);
        DB::table('journal_entries')->where('id', $entry->id)->update(['posted_at' => now()]);

        return $entry;
    }
}

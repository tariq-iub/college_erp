<?php
namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Contracts\RegistrationFeePaid;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LedgerAccount;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class StudentLedgerService
{
    private const MAX_AMOUNT = 9999999999;

    public function ensureStudentAccount(ProgramEnrollment $registration): LedgerAccount
    {
        return DB::transaction(function () use ($registration) {
            $registration = ProgramEnrollment::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            return LedgerAccount::firstOrCreate(['student_registration_id' => $registration->id], [
                'code' => 'STUDENT-'.$registration->id, 'name' => 'Student Receivable - '.($registration->college_roll_number ?: $registration->id),
                'type' => 'asset', 'is_system' => false, 'is_active' => true,
            ]);
        });
    }

    public function balance(LedgerAccount $account): int
    {
        $totals = $account->lines()->whereHas('entry', fn ($q) => $q->whereNotNull('posted_at'))->selectRaw('COALESCE(SUM(debit), 0) AS debit_total, COALESCE(SUM(credit), 0) AS credit_total')->first();
        return (int) $totals->debit_total - (int) $totals->credit_total;
    }

    public function postFeeCharge(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId) {
            $this->validateAmount($amount); $this->lockRegistration($registration);
            return $this->post($date, $narration, 'fee_charge', $this->ensureStudentAccount($registration), $this->system('FEE-REVENUE'), $amount, $userId);
        });
    }

    public function templateFingerprint(?FeeTemplate $template): string
    {
        return hash('sha256', json_encode([$template?->id, $template?->heads->map(fn ($head) => [$head->id, $head->fee_head_id, $head->feeHead?->title, $head->amount])->all()], JSON_THROW_ON_ERROR));
    }

    public function templateCanPost(?FeeTemplate $template): bool
    {
        if (! $template || $template->heads->isEmpty()) return false;
        foreach ($template->heads as $head) {
            $amount = (string) $head->amount;
            $name = $head->feeHead?->title;
            if (! $name || trim($name) === '' || mb_strlen($name) > 255 || ! preg_match('/\A\d+(?:\.0+)?\z/', $amount) || (int) $amount < 1 || (int) $amount > self::MAX_AMOUNT) return false;
        }
        return true;
    }

    /** Number of fee charges already posted to the registration for any head in the template. */
    public function postedTemplateCharges(ProgramEnrollment $registration, ?FeeTemplate $template): int
    {
        $titles = $template?->heads->map(fn ($head) => $head->feeHead?->title)->filter()->unique()->values()->all() ?? [];
        if ($titles === []) return 0;
        return JournalEntry::where('entry_type', 'fee_charge')->whereNotNull('posted_at')->whereIn('narration', $titles)
            ->whereHas('lines', fn ($q) => $q->where('debit', '>', 0)->whereIn('ledger_account_id', LedgerAccount::where('student_registration_id', $registration->id)->select('id')))
            ->count();
    }

    /**
     * Repeating a template is valid, for example for a later semester, but must be deliberate:
     * $confirmedCharges has to equal the number of matching charges already on the ledger.
     */
    public function postTemplateCharges(ProgramEnrollment $registration, string $date, ?int $userId, string $fingerprint, int $confirmedCharges = 0): void
    {
        DB::transaction(function () use ($registration, $date, $userId, $fingerprint, $confirmedCharges) {
            $registration = ProgramEnrollment::whereKey($registration->id)->lockForUpdate()->firstOrFail();
            $registration->load('sessionProgram.program.feeTemplate.heads.feeHead');
            $template = $registration->sessionProgram?->program?->feeTemplate;
            if (! hash_equals($this->templateFingerprint($template), $fingerprint)) {
                throw ValidationException::withMessages(['template' => 'The program fee template has changed. Reload the page and review it before posting.']);
            }
            if (! $this->templateCanPost($template)) {
                throw ValidationException::withMessages(['template' => 'The program fee template must contain fee heads with positive whole amounts.']);
            }
            if ($this->postedTemplateCharges($registration, $template) !== $confirmedCharges) {
                throw ValidationException::withMessages(['confirm_repeat' => 'Fees from this template are already on the ledger. Review the ledger, then confirm that you want to charge them again.']);
            }
            foreach ($template->heads as $head) {
                $this->postFeeCharge($registration, (int) $head->amount, $date, $head->feeHead->title, $userId);
            }
        });
    }

    public function postDiscount(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId) {
            $this->validateAmount($amount); $this->lockRegistration($registration); $student = $this->ensureStudentAccount($registration);
            if ($amount > $this->balance($student)) throw ValidationException::withMessages(['amount' => 'The discount cannot exceed the pending balance.']);
            return $this->post($date, $narration, 'discount', $this->system('FEE-DISCOUNT'), $student, $amount, $userId);
        });
    }

    public function postAdjustment(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId, string $offsetCode, string $studentSide): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId, $offsetCode, $studentSide) {
            $this->validateAmount($amount);
            if (! in_array($offsetCode, ['FEE-REVENUE', 'FEE-DISCOUNT', 'BANK-CASH'], true) || ! in_array($studentSide, ['debit', 'credit'], true)) throw ValidationException::withMessages(['adjustment' => 'Select a valid adjustment account and direction.']);
            $this->lockRegistration($registration); $student = $this->ensureStudentAccount($registration); $offset = $this->system($offsetCode);
            if ($studentSide === 'credit' && $amount > $this->balance($student)) throw ValidationException::withMessages(['amount' => 'The adjustment cannot exceed the pending balance.']);
            return $this->post($date, $narration, 'adjustment', $studentSide === 'debit' ? $student : $offset, $studentSide === 'credit' ? $student : $offset, $amount, $userId);
        });
    }

    public function generateChallan(ProgramEnrollment $registration, mixed $amount, string $dueDate, string $narration): FeeChallan
    {
        return DB::transaction(function () use ($registration, $amount, $dueDate, $narration) {
            $this->validateAmount($amount); $this->validateNarration($narration); $this->lockRegistration($registration); $account = $this->ensureStudentAccount($registration);
            if ($amount > $this->balance($account)) throw ValidationException::withMessages(['amount' => 'The challan amount cannot exceed the pending balance.']);
            $challan = FeeChallan::create(['challan_no' => app(ChallanNumberService::class)->next(), 'program_enrollment_id' => $registration->id, 'issue_date' => now()->toDateString(), 'due_date' => $dueDate, 'subtotal' => $amount, 'fine_amount' => 0, 'total_amount' => $amount, 'paid_amount' => 0, 'status' => 'unpaid', 'remarks' => $narration, 'ledger_amount' => $amount]);
            $challan->items()->create(['description' => $narration, 'amount' => $amount]);
            return $challan;
        });
    }

    public function markChallanPaid(ProgramEnrollment $registration, FeeChallan $challan, ?int $userId): void
    {
        DB::transaction(function () use ($registration, $challan, $userId) {
            $this->lockRegistration($registration);
            $challan = FeeChallan::whereKey($challan->id)->where('program_enrollment_id', $registration->id)->lockForUpdate()->firstOrFail();
            if ($challan->ledger_amount === null || $challan->status !== 'unpaid' || $challan->journal_entry_id !== null) throw ValidationException::withMessages(['challan' => 'Only an unpaid ledger challan can be marked as paid.']);
            $student = $this->ensureStudentAccount($registration); $amount = $challan->ledger_amount; $this->validateAmount($amount);
            if ($amount > $this->balance($student)) throw ValidationException::withMessages(['challan' => 'The challan exceeds the current pending balance.']);
            $entry = $this->post(now()->toDateString(), 'Payment for '.$challan->challan_no, 'payment', $this->system('BANK-CASH'), $student, $amount, $userId, $challan);
            $challan->update(['journal_entry_id' => $entry->id, 'status' => 'paid', 'paid_amount' => $amount, 'paid_at' => now()]);
            event(new RegistrationFeePaid($registration->id, $challan->challan_no));
        });
    }

    public function cancelChallan(ProgramEnrollment $registration, FeeChallan $challan): void
    {
        DB::transaction(function () use ($registration, $challan) {
            $this->lockRegistration($registration);
            $challan = FeeChallan::whereKey($challan->id)->where('program_enrollment_id', $registration->id)->lockForUpdate()->firstOrFail();
            if ($challan->ledger_amount === null || $challan->status !== 'unpaid' || $challan->journal_entry_id !== null) throw ValidationException::withMessages(['challan' => 'Only an unpaid ledger challan can be cancelled.']);
            $challan->update(['status' => 'cancelled']);
        });
    }

    private function post(string $date, string $narration, string $type, LedgerAccount $debit, LedgerAccount $credit, int $amount, ?int $userId, ?FeeChallan $reference = null): JournalEntry
    {
        $this->validateNarration($narration);
        if ($debit->id === $credit->id || ! $debit->is_active || ! $credit->is_active) throw new \LogicException('Journal accounts must be distinct and active.');
        $period = now()->format('Ym'); DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $number = DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $number + 1]);
        $entry = JournalEntry::create(['entry_number' => 'JE-'.$period.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'entry_date' => $date, 'narration' => $narration, 'entry_type' => $type, 'created_by' => $userId, 'reference_type' => $reference ? $reference->getMorphClass() : null, 'reference_id' => $reference?->id]);
        $entry->lines()->create(['ledger_account_id' => $debit->id, 'debit' => $amount, 'credit' => 0]);
        $entry->lines()->create(['ledger_account_id' => $credit->id, 'debit' => 0, 'credit' => $amount]);
        $totals = $entry->lines()->selectRaw('SUM(debit) AS debit_total, SUM(credit) AS credit_total')->first();
        if ((int) $totals->debit_total !== (int) $totals->credit_total || (int) $totals->debit_total !== $amount) throw new \LogicException('Journal entries must balance.');
        DB::table('journal_entries')->where('id', $entry->id)->update(['posted_at' => now()]);
        return $entry->refresh();
    }
    private function lockRegistration(ProgramEnrollment $registration): void { ProgramEnrollment::whereKey($registration->id)->lockForUpdate()->firstOrFail(); }
    private function system(string $code): LedgerAccount { return LedgerAccount::where('code', $code)->where('is_system', true)->firstOrFail(); }
    private function validateAmount(mixed $amount): void { if (! is_int($amount) || $amount < 1 || $amount > self::MAX_AMOUNT) throw ValidationException::withMessages(['amount' => 'Enter a positive whole amount up to 9,999,999,999.']); }
    private function validateNarration(string $narration): void { if (trim($narration) === '' || mb_strlen($narration) > 255) throw ValidationException::withMessages(['narration' => 'A narration is required.']); }
}

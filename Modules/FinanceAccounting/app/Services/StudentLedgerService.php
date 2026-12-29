<?php
namespace Modules\FinanceAccounting\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\IdentityAccess\Services\AuditService;
use Modules\DataLibrary\Models\FeeTemplate;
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

    /**
     * How much of the pending balance is not on an unpaid challan yet.
     *
     * @return object{balance: int, on_challans: int, remaining: int}
     */
    public function challanable(ProgramEnrollment $registration): object
    {
        $balance = $this->balance($this->ensureStudentAccount($registration));
        $onChallans = (int) $registration->challans()->openOnLedger()->sum('ledger_amount');

        return (object) ['balance' => $balance, 'on_challans' => $onChallans, 'remaining' => max(0, $balance - $onChallans)];
    }

    /**
     * Balances keyed by registration ID. Registrations without a ledger are left out.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, int>
     */
    public function balances(array $registrationIds): array
    {
        return DB::table('ledger_accounts as a')->join('journal_lines as l', 'l.ledger_account_id', '=', 'a.id')->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->whereIn('a.student_registration_id', $registrationIds)->whereNotNull('e.posted_at')->groupBy('a.student_registration_id')
            ->selectRaw('a.student_registration_id AS id, SUM(l.debit) - SUM(l.credit) AS balance')->pluck('balance', 'id')->map(fn ($balance) => (int) $balance)->all();
    }

    /**
     * Charges and unpaid amounts by semester. Payments and discounts settle the oldest semester
     * first; semester zero holds entries posted without a semester.
     *
     * @return array<int, object{charged: int, outstanding: int}>
     */
    public function semesterBalances(LedgerAccount $account): array
    {
        $rows = DB::table('journal_lines as l')->join('journal_entries as e', 'e.id', '=', 'l.journal_entry_id')
            ->where('l.ledger_account_id', $account->id)->whereNotNull('e.posted_at')
            ->selectRaw("COALESCE(e.semester_number, 0) AS semester, SUM(l.debit) AS debit, SUM(l.credit) AS credit, SUM(CASE WHEN e.entry_type = 'adjustment' AND e.semester_number IS NOT NULL THEN l.credit ELSE 0 END) AS reversed")
            ->groupByRaw('COALESCE(e.semester_number, 0)')->orderBy('semester')->get();
        $settled = (int) $rows->sum('credit') - (int) $rows->sum('reversed');
        $result = [];
        foreach ($rows as $row) {
            $charged = (int) $row->debit - (int) $row->reversed;
            if ($charged === 0) continue;
            $outstanding = max(0, $charged - $settled);
            $settled -= $charged - $outstanding;
            $result[(int) $row->semester] = (object) ['charged' => $charged, 'outstanding' => $outstanding];
        }

        return $result;
    }

    public function postFeeCharge(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId, ?int $semester = null): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId, $semester) {
            $this->validateAmount($amount); $this->lockRegistration($registration);
            return $this->post($date, $narration, 'fee_charge', $this->ensureStudentAccount($registration), $this->system('FEE-REVENUE'), $amount, $userId, semester: $semester);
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
    public function postTemplateCharges(ProgramEnrollment $registration, string $date, ?int $userId, string $fingerprint, int $confirmedCharges = 0, ?int $semester = null): void
    {
        DB::transaction(function () use ($registration, $date, $userId, $fingerprint, $confirmedCharges, $semester) {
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
                $this->postFeeCharge($registration, (int) $head->amount, $date, $head->feeHead->title, $userId, $semester);
            }
        });
    }

    public function postDiscount(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId, ?Model $reference = null): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId, $reference) {
            $this->validateAmount($amount); $this->lockRegistration($registration); $student = $this->ensureStudentAccount($registration);
            if ($amount > $this->balance($student)) throw ValidationException::withMessages(['amount' => 'The discount cannot exceed the pending balance.']);
            return $this->post($date, $narration, 'discount', $this->system('FEE-DISCOUNT'), $student, $amount, $userId, $reference);
        });
    }

    public function postFine(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId, ?Model $reference = null): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId, $reference) {
            $this->validateAmount($amount); $this->lockRegistration($registration);
            return $this->post($date, $narration, 'fee_charge', $this->ensureStudentAccount($registration), $this->system('STUDENT-FINE'), $amount, $userId, $reference);
        });
    }

    public function postAdjustment(ProgramEnrollment $registration, mixed $amount, string $date, string $narration, ?int $userId, string $offsetCode, string $studentSide, ?int $semester = null, ?Model $reference = null): JournalEntry
    {
        return DB::transaction(function () use ($registration, $amount, $date, $narration, $userId, $offsetCode, $studentSide, $semester, $reference) {
            $this->validateAmount($amount);
            if (! in_array($offsetCode, ['FEE-REVENUE', 'FEE-DISCOUNT', 'BANK-CASH', 'STUDENT-FINE'], true) || ! in_array($studentSide, ['debit', 'credit'], true)) throw ValidationException::withMessages(['adjustment' => 'Select a valid adjustment account and direction.']);
            $this->lockRegistration($registration); $student = $this->ensureStudentAccount($registration); $offset = $this->system($offsetCode);
            if ($studentSide === 'credit' && $amount > $this->balance($student)) throw ValidationException::withMessages(['amount' => 'The adjustment cannot exceed the pending balance.']);
            return $this->post($date, $narration, 'adjustment', $studentSide === 'debit' ? $student : $offset, $studentSide === 'credit' ? $student : $offset, $amount, $userId, $reference, $semester);
        });
    }

    /** @param  array<int, array{description: string, amount: int}>|null  $items  A breakdown that adds up to the amount. */
    public function generateChallan(ProgramEnrollment $registration, mixed $amount, string $dueDate, string $narration, ?int $semester = null, ?array $items = null): FeeChallan
    {
        return DB::transaction(function () use ($registration, $amount, $dueDate, $narration, $semester, $items) {
            $this->validateAmount($amount); $this->validateNarration($narration); $this->lockRegistration($registration);
            $available = $this->challanable($registration);
            if ($amount > $available->remaining) {
                throw ValidationException::withMessages(['amount' => match (true) {
                    $available->on_challans === 0 => 'The challan amount cannot exceed the pending balance.',
                    $available->remaining === 0 => 'Unpaid challans already cover the pending balance. Cancel one before generating another.',
                    default => 'The challan amount cannot exceed '.format_currency($available->remaining).'. The rest of the pending balance is on unpaid challans.',
                }]);
            }
            $challan = FeeChallan::create(['challan_no' => app(ChallanNumberService::class)->next(), 'program_enrollment_id' => $registration->id, 'issue_date' => now()->toDateString(), 'due_date' => $dueDate, 'subtotal' => $amount, 'fine_amount' => 0, 'total_amount' => $amount, 'paid_amount' => 0, 'status' => 'unpaid', 'remarks' => $narration, 'ledger_amount' => $amount, 'semester_number' => $semester]);
            $items ??= [['description' => $narration, 'amount' => $amount]];
            if (array_sum(array_column($items, 'amount')) !== $amount) throw new \LogicException('Challan items must add up to its amount.');
            $challan->items()->createMany($items);
            return $challan;
        });
    }

    /**
     * Record the payment of a challan, with a late fine when one applies and is not waived.
     *
     * @param  array{deposited_on?: ?string, bank_id?: ?int, deposit_slip_no?: ?string, fine_waiver_reason?: ?string}  $deposit
     * @return int The late fine charged.
     */
    public function markChallanPaid(ProgramEnrollment $registration, FeeChallan $challan, ?int $userId, array $deposit = []): int
    {
        return DB::transaction(function () use ($registration, $challan, $userId, $deposit) {
            $this->lockRegistration($registration);
            $challan = FeeChallan::whereKey($challan->id)->where('program_enrollment_id', $registration->id)->lockForUpdate()->firstOrFail();
            if ($challan->ledger_amount === null || $challan->status !== 'unpaid' || $challan->journal_entry_id !== null) throw ValidationException::withMessages(['challan' => 'Only an unpaid ledger challan can be marked as paid.']);
            $student = $this->ensureStudentAccount($registration); $amount = $challan->ledger_amount; $this->validateAmount($amount);
            if ($amount > $this->balance($student)) throw ValidationException::withMessages(['challan' => 'The challan exceeds the current pending balance.']);
            $date = \Illuminate\Support\Carbon::parse($deposit['deposited_on'] ?? today());
            $waiver = $deposit['fine_waiver_reason'] ?? null;
            $due = app(LateFineService::class)->fine($challan, $date);
            $fine = $waiver === null ? $due : 0;
            if ($fine > 0) $this->post($date->toDateString(), 'Late Fine for '.$challan->challan_no, 'fee_charge', $student, $this->system('FEE-FINE'), $fine, $userId, $challan, $challan->semester_number);
            $entry = $this->post($date->toDateString(), 'Payment for '.$challan->challan_no, 'payment', $this->system('BANK-CASH'), $student, $amount + $fine, $userId, $challan, $challan->semester_number);
            $challan->update([
                'journal_entry_id' => $entry->id, 'status' => 'paid', 'paid_amount' => $amount + $fine, 'paid_at' => now(), 'fine_amount' => $fine, 'total_amount' => $amount + $fine,
                'deposited_on' => $date->toDateString(), 'bank_id' => $deposit['bank_id'] ?? null, 'deposit_slip_no' => $deposit['deposit_slip_no'] ?? null, 'fine_waiver_reason' => $due > 0 ? $waiver : null,
            ]);
            app(AuditService::class)->log('challan.paid', 'Challan marked as paid.', $challan, ['challan_no' => $challan->challan_no, 'amount' => $amount, 'fine' => $fine, 'fine_waived' => $due - $fine, 'deposited_on' => $date->toDateString()]);

            return $fine;
        });
    }

    public function cancelChallan(ProgramEnrollment $registration, FeeChallan $challan): void
    {
        DB::transaction(function () use ($registration, $challan) {
            $this->lockRegistration($registration);
            $challan = FeeChallan::whereKey($challan->id)->where('program_enrollment_id', $registration->id)->lockForUpdate()->firstOrFail();
            if ($challan->ledger_amount === null || $challan->status !== 'unpaid' || $challan->journal_entry_id !== null) throw ValidationException::withMessages(['challan' => 'Only an unpaid ledger challan can be cancelled.']);
            $challan->update(['status' => 'cancelled']);
            app(AuditService::class)->log('challan.cancelled', 'Challan cancelled.', $challan, ['challan_no' => $challan->challan_no, 'amount' => $challan->ledger_amount]);
        });
    }

    private function post(string $date, string $narration, string $type, LedgerAccount $debit, LedgerAccount $credit, int $amount, ?int $userId, ?Model $reference = null, ?int $semester = null): JournalEntry
    {
        $this->validateNarration($narration);
        if ($debit->id === $credit->id || ! $debit->is_active || ! $credit->is_active) throw new \LogicException('Journal accounts must be distinct and active.');
        $period = now()->format('Ym'); DB::table('ledger_sequences')->insertOrIgnore(['period' => $period, 'next_number' => 1]);
        $number = DB::table('ledger_sequences')->where('period', $period)->lockForUpdate()->value('next_number');
        DB::table('ledger_sequences')->where('period', $period)->update(['next_number' => $number + 1]);
        $entry = JournalEntry::create(['entry_number' => 'JE-'.$period.'-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'entry_date' => $date, 'narration' => $narration, 'entry_type' => $type, 'created_by' => $userId, 'reference_type' => $reference ? $reference->getMorphClass() : null, 'reference_id' => $reference?->id, 'semester_number' => $semester]);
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

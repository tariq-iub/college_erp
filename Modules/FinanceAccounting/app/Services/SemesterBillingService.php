<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\DataLibrary\Contracts\FeeCatalog;
use Modules\FinanceAccounting\Models\LedgerPosting;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\SemesterBill;
use Modules\FinanceAccounting\Models\SemesterFee;
use Modules\IdentityAccess\Services\AuditService;

/** Semester fee plans, and the bills and challans made from them. */
class SemesterBillingService
{
    public function __construct(
        private StudentLedgerService $ledger,
        private ProgramCatalog $catalog,
        private StudentProgress $progress,
        private FeeCatalog $fees,
        private AuditService $audit,
    ) {}

    /**
     * Fees of a semester with their titles, in title order.
     *
     * @return Collection<int, object{fee_head_id: int, title: string, amount: int}>
     */
    public function plan(int $programId, int $semester): Collection
    {
        $amounts = SemesterFee::where('session_program_id', $programId)->where('semester_number', $semester)->pluck('amount', 'fee_head_id');

        return collect($this->fees->heads())->filter(fn ($head) => isset($amounts[$head->id]))
            ->map(fn ($head) => (object) ['fee_head_id' => $head->id, 'title' => $head->title, 'amount' => (int) $amounts[$head->id]])->values();
    }

    /** Identifies the fees a user reviewed, so that a changed plan is not billed unseen. */
    public function fingerprint(Collection $plan): string
    {
        return hash('sha256', $plan->toJson());
    }

    /** @param  array<int, array<int, int|null>>  $fees  Amounts keyed by fee head ID and semester. */
    public function savePlan(int $programId, array $fees): void
    {
        $heads = $this->fees->heads();
        $limit = $this->catalog->semesterCount($programId);
        $rows = [];
        foreach ($fees as $headId => $semesters) {
            foreach ($semesters as $semester => $amount) {
                if (! $amount) continue;
                if (! isset($heads[$headId]) || $semester < 1 || $semester > $limit) $this->fail('fees', 'The fee heads or semesters have changed. Reload the page and try again.');
                $rows[] = ['session_program_id' => $programId, 'semester_number' => $semester, 'fee_head_id' => $headId, 'amount' => (int) $amount, 'created_at' => now(), 'updated_at' => now()];
            }
        }
        DB::transaction(function () use ($programId, $rows) {
            $this->catalog->lockSeatLimit($programId);
            $old = SemesterFee::where('session_program_id', $programId)->get(['semester_number', 'fee_head_id', 'amount'])->toArray();
            SemesterFee::where('session_program_id', $programId)->delete();
            foreach (array_chunk($rows, 200) as $chunk) SemesterFee::insert($chunk);
            $this->audit->log('semester_fees.saved', 'Semester fees saved.', null, ['session_program_id' => $programId, 'old' => $old, 'new' => array_map(fn ($row) => array_diff_key($row, array_flip(['session_program_id', 'created_at', 'updated_at'])), $rows)]);
        });
    }

    /** Replace a plan with the fee template of the program (source null), or with the plan of another program. */
    public function copyPlan(int $programId, ?int $sourceId): void
    {
        $limit = $this->catalog->semesterCount($programId);
        $fees = [];
        if ($sourceId === null) {
            $templateId = $this->catalog->offerings()->get($programId)?->fee_template_id;
            foreach ($templateId ? $this->fees->templateAmounts($templateId) : [] as $headId => $amount) {
                if (! preg_match('/\A\d+(\.0+)?\z/', $amount)) $this->fail('source_id', 'The fee template has fractional amounts. Semester fees must be whole amounts.');
                $fees[$headId] = array_fill(1, $limit, (int) $amount);
            }
        } else {
            foreach (SemesterFee::where('session_program_id', $sourceId)->where('semester_number', '<=', $limit)->get() as $fee) {
                $fees[$fee->fee_head_id][$fee->semester_number] = $fee->amount;
            }
        }
        if ($fees === []) $this->fail('source_id', 'The selected source has no fees to copy.');
        $this->savePlan($programId, $fees);
    }

    /**
     * Charge one student for a semester, and optionally generate the challan.
     *
     * @return object{billed: bool, challan: bool}
     */
    public function bill(int $registrationId, int $semesterId, int $semester, string $fingerprint, string $date, ?string $dueDate, bool $withArrears, int $userId): object
    {
        return DB::transaction(function () use ($registrationId, $semesterId, $semester, $fingerprint, $date, $dueDate, $withArrears, $userId) {
            $registration = ProgramEnrollment::whereKey($registrationId)->lockForUpdate()->firstOrFail();
            $current = $this->progress->current([$registrationId])[$registrationId] ?? null;
            if ($registration->status !== 'active' || $current?->id !== $semesterId || $current->number !== $semester) {
                $this->fail('students', 'The registration or semester has changed.');
            }
            if ($this->activeBill($semesterId)) $this->fail('students', 'This semester is already billed.');
            $plan = $this->plan($registration->session_program_id, $semester);
            if ($plan->isEmpty() || ! hash_equals($this->fingerprint($plan), $fingerprint)) $this->fail('students', 'The semester fees have changed. Reload the page and review them.');

            foreach ($plan as $fee) $this->ledger->postFeeCharge($registration, $fee->amount, $date, $fee->title, $userId, $semester);
            $bill = SemesterBill::create(['registration_id' => $registrationId, 'student_semester_id' => $semesterId, 'semester_number' => $semester, 'amount' => $plan->sum('amount'), 'created_by' => $userId]);

            return (object) ['billed' => true, 'challan' => $dueDate !== null && $this->addChallan($registration, $bill, $plan, $dueDate, $withArrears)];
        });
    }

    /** Generate the challan of a semester that is already billed. */
    public function challan(int $registrationId, int $semesterId, string $dueDate, bool $withArrears): bool
    {
        return DB::transaction(function () use ($registrationId, $semesterId, $dueDate, $withArrears) {
            $registration = ProgramEnrollment::whereKey($registrationId)->lockForUpdate()->firstOrFail();
            $bill = $this->activeBill($semesterId);
            if (! $bill || $bill->registration_id !== $registrationId) $this->fail('students', 'This semester is not billed yet.');
            if (! $bill->needsChallan()) $this->fail('students', 'This semester already has a challan.');

            return $this->addChallan($registration, $bill, collect(), $dueDate, $withArrears);
        });
    }

    /** Reverse a bill made by mistake. Its unpaid challan is cancelled, and the charges are credited back. */
    public function reverse(int $billId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($billId, $reason, $userId) {
            $registration = ProgramEnrollment::withTrashed()->whereKey(SemesterBill::findOrFail($billId)->registration_id)->lockForUpdate()->firstOrFail();
            $bill = SemesterBill::active()->with('challan')->whereKey($billId)->lockForUpdate()->first();
            if (! $bill) $this->fail('bill', 'This bill is already reversed.');
            if ($bill->challan?->status === 'paid') $this->fail('bill', 'The challan of this bill is paid, so the bill cannot be reversed.');
            if (LedgerPosting::activeScholarships([$bill->id])->lockForUpdate()->exists()) $this->fail('bill', 'A scholarship is posted against this bill. Reverse the scholarship first.');
            if ($bill->challan?->status === 'unpaid') $this->ledger->cancelChallan($registration, $bill->challan);
            if ($bill->amount > $this->ledger->balance($this->ledger->ensureStudentAccount($registration))) {
                $this->fail('bill', 'Payments or discounts already cover part of this bill, so it cannot be reversed.');
            }
            $this->ledger->postAdjustment($registration, $bill->amount, now()->toDateString(), 'Reversal of Semester '.$bill->semester_number.' Bill', $userId, 'FEE-REVENUE', 'credit', $bill->semester_number);
            $bill->update(['reversed_at' => now(), 'reversal_reason' => $reason]);
            $this->audit->log('semester_bill.reversed', 'Semester bill reversed.', $bill, ['reason' => $reason, 'amount' => $bill->amount]);
        });
    }

    private function activeBill(int $semesterId): ?SemesterBill
    {
        return SemesterBill::active()->with('challan')->where('student_semester_id', $semesterId)->first();
    }

    /**
     * A challan never repeats an amount that is already on another unpaid challan, so paying
     * one cannot leave another that can no longer be collected.
     */
    private function addChallan(ProgramEnrollment $registration, SemesterBill $bill, Collection $plan, string $dueDate, bool $withArrears): bool
    {
        $open = (int) $registration->challans()->whereNotNull('ledger_amount')->where('status', 'unpaid')->sum('ledger_amount');
        $available = $this->ledger->balance($this->ledger->ensureStudentAccount($registration)) - $open;
        $scholarship = (int) LedgerPosting::activeScholarships([$bill->id])->sum('amount');
        $due = $bill->amount - $scholarship;
        $amount = $withArrears ? $available : min($available, $due);
        if ($amount < 1) return false;

        $items = $plan->isEmpty()
            ? [['description' => 'Semester '.$bill->semester_number.' Fee', 'amount' => $bill->amount]]
            : $plan->map(fn ($fee) => ['description' => $fee->title, 'amount' => $fee->amount])->all();
        if ($scholarship > 0) $items[] = ['description' => 'Less: Scholarship', 'amount' => -$scholarship];
        $difference = $amount - $due;
        if ($difference !== 0) $items[] = ['description' => $difference > 0 ? 'Previous Balance' : 'Less: Already Settled or on Another Challan', 'amount' => $difference];
        $challan = $this->ledger->generateChallan($registration, $amount, $dueDate, 'Semester '.$bill->semester_number.' Fee', $bill->semester_number, $items);
        $bill->update(['fee_challan_id' => $challan->id]);

        return true;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

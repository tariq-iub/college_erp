<?php

namespace Modules\Payroll\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FinanceAccounting\Contracts\PayrollLedger;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Payroll\Models\PayrollPayment;
use Modules\Payroll\Models\PayrollRun;
use Modules\Payroll\Models\Payslip;
use Modules\Payroll\Models\SalaryComponent;
use Modules\Payroll\Models\SalaryStructure;

/**
 * Monthly payroll: prepared as a draft, approved, then paid.
 *
 * Every change locks the run first. Payslips cannot change after approval.
 */
class PayrollService
{
    public function __construct(private EmployeeDirectory $employees, private PayrollLedger $ledger, private AuditService $audit) {}

    public function create(string $month, int $userId): PayrollRun
    {
        $month = Carbon::createFromFormat('!Y-m', $month);
        if ($month->isFuture()) $this->fail('month', 'Payroll cannot be prepared for a future month.');

        return DB::transaction(function () use ($month, $userId) {
            if (PayrollRun::whereDate('month', $month)->exists()) $this->fail('month', 'Payroll already exists for this month.');
            $run = PayrollRun::create(['month' => $month->toDateString(), 'created_by' => $userId]);
            if ($this->addPayslips($run) === 0) $this->fail('month', 'No employee has a salary for this month. Set employee salaries first.');
            $this->audit->log('payroll.created', 'Payroll prepared.', $run, ['month' => $run->title()]);

            return $run;
        });
    }

    /** Add payslips for employees who got a salary after the payroll was prepared. */
    public function addMissing(int $runId): int
    {
        return DB::transaction(fn () => $this->addPayslips($this->draft($runId)));
    }

    /**
     * Employees of the month without a payslip, and whether each has a salary.
     *
     * @return array<int, object{name: string, code: string, has_salary: bool}>
     */
    public function missing(PayrollRun $run): array
    {
        $employees = array_diff_key($this->employees->employedBy($run->month->copy()->endOfMonth()->toDateString()), $run->payslips()->pluck('id', 'employee_id')->all());
        $salaries = $this->salaries(array_keys($employees), $run->month);

        return array_map(fn ($employee) => (object) ['name' => $employee->name, 'code' => $employee->code, 'has_salary' => isset($salaries[$employee->id])], $employees);
    }

    /** @param  array{basic: int, unpaid_days: float, remarks: ?string, items: array<int, array{name: string, kind: string, amount: int}>}  $data */
    public function updatePayslip(int $runId, int $payslipId, array $data): void
    {
        DB::transaction(function () use ($runId, $payslipId, $data) {
            $run = $this->draft($runId);
            $slip = $run->payslips()->findOrFail($payslipId);
            $slip->update($data + $this->amounts($data['basic'], $data['items'], $data['unpaid_days'], $run->month->daysInMonth));
        });
    }

    public function removePayslip(int $runId, int $payslipId): void
    {
        DB::transaction(fn () => $this->draft($runId)->payslips()->findOrFail($payslipId)->delete());
    }

    public function delete(int $runId): void
    {
        DB::transaction(function () use ($runId) {
            $run = $this->draft($runId);
            if ($run->payments()->exists()) $this->fail('payroll', 'This payroll has payment records, so it cannot be deleted.');
            $this->audit->log('payroll.deleted', 'Payroll deleted.', $run, ['month' => $run->title()]);
            $run->delete();
        });
    }

    /** Lock the payslips and post the salaries to the ledger. */
    public function approve(int $runId, int $userId): void
    {
        DB::transaction(function () use ($runId, $userId) {
            $run = $this->draft($runId);
            $gross = (int) $run->payslips()->sum('gross');
            $deductions = (int) $run->payslips()->sum('deductions');
            if ($gross < 1) $this->fail('payroll', 'This payroll has no salaries to approve.');
            $date = min(today()->toDateString(), $run->month->copy()->endOfMonth()->toDateString());
            $run->update(['approved_at' => now(), 'approved_by' => $userId, 'posting_id' => $this->ledger->accrue($run->id, $date, 'Salaries for '.$run->title(), $gross, $deductions, $userId)]);
            $this->audit->log('payroll.approved', 'Payroll approved.', $run, ['month' => $run->title(), 'gross' => $gross, 'deductions' => $deductions]);
        });
    }

    /** Return an approved payroll to draft and reverse its ledger entry. */
    public function reopen(int $runId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($runId, $reason, $userId) {
            $run = $this->approved($runId);
            if ($run->payments()->whereNull('reversed_at')->exists()) $this->fail('payroll', 'Reverse the payments of this payroll first.');
            $this->ledger->reverse($run->posting_id, 'Reversal of salaries for '.$run->title(), $userId);
            $run->update(['approved_at' => null, 'approved_by' => null, 'posting_id' => null]);
            $this->audit->log('payroll.reopened', 'Payroll returned to draft.', $run, ['month' => $run->title(), 'reason' => $reason]);
        });
    }

    /**
     * Pay the net salaries of the selected payslips together.
     *
     * @param  array<int, int>  $payslipIds
     * @param  array{paid_on: string, bank_id: ?int, reference: ?string}  $data
     */
    public function pay(int $runId, array $payslipIds, array $data, int $userId): int
    {
        return DB::transaction(function () use ($runId, $payslipIds, $data, $userId) {
            $run = $this->approved($runId);
            $slips = $run->payslips()->whereIn('id', $payslipIds)->whereNull('payment_id')->where('net', '>', 0)->get();
            if ($slips->isEmpty() || $slips->count() !== count(array_unique($payslipIds))) $this->fail('payslips', 'The payslips have changed. Reload the page and select them again.');
            $payment = $this->recordPayment($run, false, $slips->sum('net'), $data, $userId);
            Payslip::whereIn('id', $slips->modelKeys())->update(['payment_id' => $payment->id]);

            return $slips->count();
        });
    }

    /** Pay deductions held, such as income tax, to whoever they are for. */
    public function payDeductions(int $runId, int $amount, array $data, int $userId): void
    {
        DB::transaction(function () use ($runId, $amount, $data, $userId) {
            $run = $this->approved($runId);
            if ($amount > $this->deductionsHeld($run)) $this->fail('amount', 'The amount is more than the deductions still held.');
            $this->recordPayment($run, true, $amount, $data, $userId);
        });
    }

    public function reversePayment(int $runId, int $paymentId, string $reason, int $userId): void
    {
        DB::transaction(function () use ($runId, $paymentId, $reason, $userId) {
            $run = $this->approved($runId);
            $payment = $run->payments()->whereNull('reversed_at')->findOrFail($paymentId);
            $this->ledger->reverse($payment->posting_id, 'Reversal of payroll payment for '.$run->title(), $userId);
            Payslip::where('payment_id', $payment->id)->update(['payment_id' => null]);
            $payment->update(['reversed_at' => now(), 'reversal_reason' => $reason]);
            $this->audit->log('payroll.payment_reversed', 'Payroll payment reversed.', $run, ['month' => $run->title(), 'amount' => $payment->amount, 'reason' => $reason]);
        });
    }

    public function deductionsHeld(PayrollRun $run): int
    {
        return (int) $run->payslips()->sum('deductions') - (int) $run->payments()->where('is_deductions', true)->whereNull('reversed_at')->sum('amount');
    }

    /**
     * The salary of each employee in a month, keyed by employee ID.
     *
     * @param  array<int, int>  $employeeIds
     * @return array<int, SalaryStructure>
     */
    public function salaries(array $employeeIds, Carbon $month): array
    {
        return SalaryStructure::whereIn('employee_id', $employeeIds)->whereDate('effective_from', '<=', $month->copy()->endOfMonth())->orderBy('effective_from')->get()->keyBy('employee_id')->all();
    }

    private function addPayslips(PayrollRun $run): int
    {
        $components = SalaryComponent::where('is_active', true)->orderBy('id')->get()->keyBy('id');
        $employees = $this->employees->employedBy($run->month->copy()->endOfMonth()->toDateString());
        $existing = $run->payslips()->pluck('id', 'employee_id');
        $leave = $this->employees->unpaidLeaveDays(array_keys($employees), $run->month->toDateString(), $run->month->copy()->endOfMonth()->toDateString());
        $count = 0;
        foreach ($this->salaries(array_keys($employees), $run->month) as $id => $salary) {
            if (isset($existing[$id])) continue;
            $employee = $employees[$id];
            $items = $components->filter(fn ($component) => ($salary->items[$component->id] ?? 0) > 0)->map(fn ($component) => ['name' => $component->name, 'kind' => $component->kind, 'amount' => (int) $salary->items[$component->id]])->values()->all();
            // Someone who joined during the month is not paid for the days before.
            $before = $employee->joining_date > $run->month->toDateString() ? (float) (Carbon::parse($employee->joining_date)->day - 1) : 0.0;
            $unpaid = min((float) $run->month->daysInMonth, $before + ($leave[$id] ?? 0.0));
            $remarks = implode(', ', array_filter([$before > 0 ? 'Joined during the month' : null, isset($leave[$id]) ? 'Unpaid leave: '.$leave[$id].' '.($leave[$id] == 1 ? 'day' : 'days') : null])) ?: null;
            $run->payslips()->create(['employee_id' => $id, 'name' => $employee->name, 'code' => $employee->code, 'designation' => $employee->designation, 'basic' => $salary->basic, 'items' => $items, 'unpaid_days' => $unpaid, 'remarks' => $remarks]
                + $this->amounts($salary->basic, $items, $unpaid, $run->month->daysInMonth, $employee->name));
            $count++;
        }

        return $count;
    }

    /** @return array{unpaid_amount: int, gross: int, deductions: int, net: int} Gross is after unpaid days. */
    private function amounts(int $basic, array $items, float $unpaidDays, int $daysInMonth, string $name = 'This employee'): array
    {
        if ($unpaidDays > $daysInMonth) $this->fail('unpaid_days', 'Unpaid days cannot be more than the days in the month.');
        $sum = fn (string $kind) => array_sum(array_column(array_filter($items, fn ($item) => $item['kind'] === $kind), 'amount'));
        $full = $basic + $sum('allowance');
        $unpaid = (int) round($full * $unpaidDays / $daysInMonth);
        $deductions = $sum('deduction');
        if ($deductions > $full - $unpaid) $this->fail('payroll', "{$name} has more deductions than pay. Reduce the deductions first.");

        return ['unpaid_amount' => $unpaid, 'gross' => $full - $unpaid, 'deductions' => $deductions, 'net' => $full - $unpaid - $deductions];
    }

    private function recordPayment(PayrollRun $run, bool $deductions, int $amount, array $data, int $userId): PayrollPayment
    {
        $payment = $run->payments()->create($data + ['is_deductions' => $deductions, 'amount' => $amount, 'created_by' => $userId]);
        $narration = ($deductions ? 'Payroll deductions for ' : 'Salaries paid for ').$run->title();
        $payment->update(['posting_id' => $this->ledger->pay($run->id, $deductions, $data['paid_on'], $narration, $amount, $data['bank_id'], $data['reference'], $userId)]);
        $this->audit->log('payroll.paid', $deductions ? 'Payroll deductions paid.' : 'Salaries paid.', $run, ['month' => $run->title(), 'amount' => $amount]);

        return $payment;
    }

    private function draft(int $runId): PayrollRun
    {
        $run = PayrollRun::whereKey($runId)->lockForUpdate()->firstOrFail();
        if ($run->approved_at) $this->fail('payroll', 'This payroll is approved, so it cannot change. Return it to draft first.');

        return $run;
    }

    private function approved(int $runId): PayrollRun
    {
        $run = PayrollRun::whereKey($runId)->lockForUpdate()->firstOrFail();
        if (! $run->approved_at) $this->fail('payroll', 'This payroll is not approved.');

        return $run;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

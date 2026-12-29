<?php

namespace Modules\Payroll\Services;

use App\Contracts\DashboardSource;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\Payroll\Models\PayrollRun;
use Modules\Payroll\Models\Payslip;

final class DashboardData implements DashboardSource
{
    /** The latest approved payslip of the employee with this user account. */
    public function read(string $panel, int $userId, array $context): array
    {
        $payslip = Payslip::with('run')->where('employee_id', app(EmployeeDirectory::class)->idForUser($userId) ?? 0)
            ->whereHas('run', fn ($query) => $query->whereNotNull('approved_at'))
            ->orderByDesc(PayrollRun::select('month')->whereColumn('payroll_runs.id', 'payslips.run_id'))->first();

        return ['payslip' => $payslip ? [
            'id' => $payslip->id, 'month' => $payslip->run->month->format('F Y'), 'gross' => $payslip->gross,
            'deductions' => $payslip->deductions, 'net' => $payslip->net, 'paid' => $payslip->payment_id !== null,
        ] : null];
    }
}

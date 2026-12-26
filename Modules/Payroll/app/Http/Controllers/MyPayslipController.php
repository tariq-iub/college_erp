<?php

namespace Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\Payroll\Models\PayrollRun;
use Modules\Payroll\Models\Payslip;
use Modules\Settings\Services\SettingsService;

/** Approved payslips of the signed-in employee only. */
class MyPayslipController extends Controller
{
    public function __construct(private EmployeeDirectory $employees) {}

    public function index(Request $request): View
    {
        $payslips = $this->own($request)->with(['run', 'payment'])->orderByDesc(PayrollRun::select('month')->whereColumn('payroll_runs.id', 'payslips.run_id'))->paginate((int) setting('rows_per_page', 15));

        return view('payroll::my.index', ['payslips' => $payslips, 'linked' => $this->employees->idForUser($request->user()->id) !== null]);
    }

    public function pdf(Request $request, SettingsService $settings, int $payslip): Response
    {
        $payslip = $this->own($request)->with(['run', 'payment'])->findOrFail($payslip);

        return Pdf::loadView('payroll::payslip-print', ['run' => $payslip->run, 'payslip' => $payslip, 'institution' => $settings->institution(), 'logo' => $settings->logoDataUri(), 'isPdf' => true])->setPaper('a4')
            ->download('payslip-'.$payslip->run->month->format('Y-m').'.pdf');
    }

    private function own(Request $request)
    {
        return Payslip::where('employee_id', $this->employees->idForUser($request->user()->id) ?? 0)->whereHas('run', fn ($query) => $query->whereNotNull('approved_at'));
    }
}

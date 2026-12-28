<?php

namespace Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Csv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Modules\Payroll\Models\PayrollRun;
use Modules\Payroll\Models\SalaryComponent;
use Modules\Payroll\Services\PayrollService;
use Modules\Settings\Services\SettingsService;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PayrollController extends Controller
{
    public function __construct(private PayrollService $payroll) {}

    public function index(): View
    {
        $runs = PayrollRun::withCount(['payslips', 'payslips as unpaid_count' => fn ($query) => $query->whereNull('payment_id')->where('net', '>', 0)])
            ->withSum('payslips', 'gross')->withSum('payslips', 'net')->latest('month')->paginate((int) setting('rows_per_page', 15));

        return view('payroll::runs.index', ['runs' => $runs]);
    }

    public function store(Request $request): RedirectResponse
    {
        $run = $this->payroll->create($request->validate(['month' => ['required', 'date_format:Y-m']])['month'], $request->user()->id);

        return redirect()->route('payroll.runs.show', $run)->with('success', 'Payroll prepared. Check the payslips before approval.');
    }

    public function show(EmployeeDirectory $employees, BankTransactions $banks, int $run): View
    {
        $run = PayrollRun::with(['payslips.payment', 'payments'])->findOrFail($run);

        return view('payroll::runs.show', [
            'run' => $run, 'missing' => $run->approved_at ? [] : $this->payroll->missing($run), 'held' => $this->payroll->deductionsHeld($run),
            'present' => $employees->daysPresent($run->payslips->pluck('employee_id')->all(), $run->month->toDateString(), $run->month->copy()->endOfMonth()->toDateString()),
            'leave' => $employees->unpaidLeaveDays($run->payslips->pluck('employee_id')->all(), $run->month->toDateString(), $run->month->copy()->endOfMonth()->toDateString()),
            'banks' => $banks->banks(true), 'bankNames' => $banks->banks(),
        ]);
    }

    public function destroy(int $run): RedirectResponse
    {
        $this->payroll->delete($run);

        return redirect()->route('payroll.runs.index')->with('success', 'Payroll deleted successfully.');
    }

    public function addMissing(int $run): RedirectResponse
    {
        $count = $this->payroll->addMissing($run);

        return $count ? back()->with('success', $count.' '.Str::plural('payslip', $count).' added.') : back()->with('error', 'No other employee has a salary for this month.');
    }

    public function edit(int $run, int $payslip): View|RedirectResponse
    {
        $run = PayrollRun::findOrFail($run);
        if ($run->approved_at) return redirect()->route('payroll.runs.show', $run)->with('error', 'This payroll is approved, so it cannot change.');

        return view('payroll::runs.payslip', ['run' => $run, 'payslip' => $run->payslips()->findOrFail($payslip), 'components' => SalaryComponent::where('is_active', true)->orderBy('name')->pluck('name')]);
    }

    public function update(Request $request, int $run, int $payslip): RedirectResponse
    {
        $data = $request->validate([
            'basic' => ['required', 'integer', 'between:0,99999999'], 'unpaid_days' => ['required', 'numeric', 'decimal:0,1', 'between:0,31'], 'remarks' => ['nullable', 'string', 'max:255'],
            'items' => ['nullable', 'array', 'max:40'], 'items.*.name' => ['nullable', 'required_with:items.*.amount', 'string', 'max:100'],
            'items.*.kind' => ['required', Rule::in(array_keys(SalaryComponent::KINDS))], 'items.*.amount' => ['nullable', 'required_with:items.*.name', 'integer', 'between:0,99999999'],
        ], [], ['items.*.name' => 'name', 'items.*.amount' => 'amount']);
        $items = collect($data['items'] ?? [])->filter(fn ($item) => (int) ($item['amount'] ?? 0) > 0)->map(fn ($item) => ['name' => $item['name'], 'kind' => $item['kind'], 'amount' => (int) $item['amount']])->values()->all();
        $this->payroll->updatePayslip($run, $payslip, ['basic' => (int) $data['basic'], 'unpaid_days' => (float) $data['unpaid_days'], 'remarks' => $data['remarks'] ?? null, 'items' => $items]);

        return redirect()->route('payroll.runs.show', $run)->with('success', 'Payslip saved successfully.');
    }

    public function remove(int $run, int $payslip): RedirectResponse
    {
        $this->payroll->removePayslip($run, $payslip);

        return back()->with('success', 'Payslip removed.');
    }

    public function register(int $run): StreamedResponse
    {
        $run = PayrollRun::with('payslips.payment')->findOrFail($run);
        $names = fn (string $kind) => $run->payslips->flatMap(fn ($slip) => array_column($slip->itemsOf($kind), 'name'))->unique()->values()->all();
        [$allowances, $deductions] = [$names('allowance'), $names('deduction')];
        $amounts = fn ($slip, string $kind, array $columns) => array_map(fn ($name) => array_sum(array_column(array_filter($slip->itemsOf($kind), fn ($item) => $item['name'] === $name), 'amount')), $columns);
        $rows = [['Code', 'Name', 'Designation', 'Basic', ...$allowances, 'Unpaid Days', 'Unpaid Amount', 'Gross', ...$deductions, 'Total Deductions', 'Net', 'Paid On']];
        foreach ($run->payslips as $slip) {
            $rows[] = [$slip->code, $slip->name, $slip->designation, $slip->basic, ...$amounts($slip, 'allowance', $allowances), $slip->unpaid_days, $slip->unpaid_amount, $slip->gross, ...$amounts($slip, 'deduction', $deductions), $slip->deductions, $slip->net, $slip->payment?->paid_on->toDateString()];
        }

        return Csv::download('payroll-'.$run->month->format('Y-m').'.csv', $rows);
    }

    public function print(SettingsService $settings, int $run, int $payslip): View
    {
        $run = PayrollRun::whereNotNull('approved_at')->findOrFail($run);

        return view('payroll::payslip-print', ['run' => $run, 'payslip' => $run->payslips()->with('payment')->findOrFail($payslip), 'institution' => $settings->institution(), 'logo' => $settings->logoDataUri(), 'isPdf' => false]);
    }
}

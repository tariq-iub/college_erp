<?php

namespace Modules\Payroll\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Payroll\Models\SalaryComponent;
use Modules\Payroll\Models\SalaryStructure;
use Modules\Payroll\Services\PayrollService;

class SalaryController extends Controller
{
    public function __construct(private EmployeeDirectory $employees) {}

    public function index(Request $request, PayrollService $payroll): View
    {
        $search = mb_strtolower(trim($request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? ''));
        $employees = collect($this->employees->employedBy(today()->toDateString()))->filter(fn ($employee) => $search === '' || Str::contains(mb_strtolower($employee->name.' '.$employee->code), $search));
        $size = (int) setting('rows_per_page', 15);
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('payroll::salaries.index', [
            'employees' => new LengthAwarePaginator($employees->forPage($page, $size), $employees->count(), $size, $page, ['path' => $request->url(), 'query' => $request->query()]),
            'salaries' => $payroll->salaries($employees->keys()->all(), today()), 'components' => SalaryComponent::orderBy('kind')->orderBy('name')->get(),
        ]);
    }

    public function edit(int $employee): View
    {
        $history = SalaryStructure::where('employee_id', $employee)->latest('effective_from')->get();

        return view('payroll::salaries.edit', [
            'employee' => $this->employee($employee), 'history' => $history, 'components' => SalaryComponent::orderBy('name')->get()->groupBy('kind'),
            'locked' => $history->first()?->effective_from,
        ]);
    }

    public function update(Request $request, AuditService $audit, int $employee): RedirectResponse
    {
        $person = $this->employee($employee);
        $data = $request->validate([
            'effective_from' => ['required', 'date_format:Y-m-d'], 'basic' => ['required', 'integer', 'between:0,99999999'],
            'items' => ['nullable', 'array:'.SalaryComponent::where('is_active', true)->pluck('id')->join(',')], 'items.*' => ['nullable', 'integer', 'between:0,99999999'],
        ], [], ['items.*' => 'amount']);
        $latest = SalaryStructure::where('employee_id', $employee)->max('effective_from');
        if ($latest && $data['effective_from'] < substr($latest, 0, 10)) return back()->withInput()->withErrors(['effective_from' => 'The date cannot be before the latest salary change.']);
        $salary = SalaryStructure::where('employee_id', $employee)->whereDate('effective_from', $data['effective_from'])->first() ?? new SalaryStructure(['employee_id' => $employee, 'effective_from' => $data['effective_from']]);
        $salary->fill(['basic' => (int) $data['basic'], 'items' => array_filter(array_map('intval', $data['items'] ?? [])), 'created_by' => $request->user()->id])->save();
        $audit->log('salary.saved', 'Employee salary saved.', $salary, ['employee' => $person->code, 'effective_from' => $data['effective_from']]);

        return redirect()->route('payroll.salaries.index')->with('success', 'Salary saved successfully.');
    }

    public function storeComponent(Request $request): RedirectResponse
    {
        SalaryComponent::create($request->validate(['name' => ['required', 'string', 'max:100', Rule::unique('salary_components')], 'kind' => ['required', Rule::in(array_keys(SalaryComponent::KINDS))]]));

        return back()->with('success', 'Salary component added successfully.');
    }

    public function toggleComponent(int $component): RedirectResponse
    {
        $component = SalaryComponent::findOrFail($component);
        $component->update(['is_active' => ! $component->is_active]);

        return back()->with('success', $component->is_active ? 'Salary component activated.' : 'Salary component deactivated. New payslips will leave it out.');
    }

    private function employee(int $id): object
    {
        return $this->employees->employedBy(today()->addYear()->toDateString())[$id] ?? abort(404);
    }
}

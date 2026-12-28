<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;
use Modules\FacultyHR\Models\LeaveType;
use Modules\FacultyHR\Services\LeaveService;

/** The HR office records and decides leave here. */
class LeaveController extends Controller
{
    public function __construct(private LeaveService $leave) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'status' => ['nullable', Rule::in(array_keys(LeaveRequest::STATUSES))]]);
        $search = '%'.addcslashes(trim($filters['search'] ?? ''), '%_\\').'%';

        return view('facultyhr::leave.index', [
            'requests' => LeaveRequest::with(['employee', 'type'])->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
                ->when($search !== '%%', fn ($query) => $query->whereHas('employee', fn ($query) => $query->where(fn ($query) => $query->where('name', 'like', $search)->orWhere('employee_code', 'like', $search))))
                ->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")->latest('starts_on')->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString(),
            'filters' => $filters, 'employees' => Employee::where('status', '!=', 'inactive')->orderBy('name')->get(['id', 'name', 'employee_code']), 'types' => LeaveType::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $employee = (int) $request->validate(['employee_id' => ['required', 'integer', Rule::exists('employees', 'id')->withoutTrashed()]])['employee_id'];
        $this->leave->request($employee, self::details($request), $request->user()->id);

        return back()->with('success', 'Leave request added. Approve it to count the days.');
    }

    public function show(int $leave): View
    {
        $leave = LeaveRequest::with(['employee.designation', 'type'])->findOrFail($leave);

        return view('facultyhr::leave.show', ['leave' => $leave, 'balances' => $this->leave->balances($leave->employee_id, $leave->starts_on->year)]);
    }

    public function approve(Request $request, int $leave): RedirectResponse
    {
        $this->leave->approve($leave, $request->user()->id);

        return back()->with('success', 'Leave approved.');
    }

    public function refuse(Request $request, int $leave): RedirectResponse
    {
        $this->leave->refuse($leave, $request->validate(['note' => ['required', 'string', 'max:255']])['note'], $request->user()->id);

        return back()->with('success', 'Leave request updated.');
    }

    public function saveType(Request $request, ?int $type = null): RedirectResponse
    {
        $type = $type ? LeaveType::findOrFail($type) : new LeaveType;
        $data = $request->validateWithBag('type', ['name' => ['required', 'string', 'max:100', Rule::unique('leave_types')->ignore($type)], 'days_per_year' => ['nullable', 'integer', 'between:1,366']]);
        $type->fill($data + ['days_per_year' => null, 'is_paid' => $request->boolean('is_paid'), 'is_active' => $request->boolean('is_active')])->save();

        return back()->with('success', 'Leave type saved successfully.');
    }

    /** @return array{leave_type_id: int, starts_on: string, ends_on: string, half_day: bool, reason: string} */
    public static function details(Request $request): array
    {
        $data = $request->validate(['leave_type_id' => ['required', 'integer'], 'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'], 'half_day' => ['nullable', 'boolean'], 'reason' => ['required', 'string', 'max:255']]);

        return ['leave_type_id' => (int) $data['leave_type_id'], 'starts_on' => $data['starts_on'], 'ends_on' => $data['ends_on'], 'half_day' => (bool) ($data['half_day'] ?? false), 'reason' => $data['reason']];
    }
}

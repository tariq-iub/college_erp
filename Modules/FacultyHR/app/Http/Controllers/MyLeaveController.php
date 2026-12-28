<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;
use Modules\FacultyHR\Models\LeaveType;
use Modules\FacultyHR\Services\LeaveService;

/** The signed-in employee's own leave. */
class MyLeaveController extends Controller
{
    public function __construct(private LeaveService $leave) {}

    public function index(Request $request): View
    {
        $employee = Employee::where('user_id', $request->user()->id)->first();

        return view('facultyhr::leave.my', [
            'employee' => $employee, 'types' => LeaveType::where('is_active', true)->orderBy('name')->get(), 'balances' => $employee ? $this->leave->balances($employee->id, today()->year) : [],
            'requests' => LeaveRequest::with('type')->where('employee_id', $employee?->id ?? 0)->latest('starts_on')->latest('id')->paginate((int) setting('rows_per_page', 15)),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->leave->request($this->employeeId($request), LeaveController::details($request), $request->user()->id);

        return back()->with('success', 'Leave request sent.');
    }

    public function destroy(Request $request, int $leave): RedirectResponse
    {
        $this->leave->cancelOwn($leave, $this->employeeId($request));

        return back()->with('success', 'Leave request cancelled.');
    }

    private function employeeId(Request $request): int
    {
        return Employee::where('user_id', $request->user()->id)->value('id') ?? abort(403, 'Your login is not linked to an employee record.');
    }
}

<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Modules\FacultyHR\Models\Employee;
use Modules\IdentityAccess\Contracts\LoginAccounts;

class EmployeeLoginController extends Controller
{
    /** Roles that can be given from the employee directory; the first is the default. */
    public const ROLES = ['employee', 'teacher'];

    public function store(Request $request, Employee $employee, LoginAccounts $accounts): RedirectResponse
    {
        $data = $request->validate([
            'role' => ['required', 'string', Rule::in(array_keys($accounts->roleOptions(self::ROLES)))],
            'password' => ['required', 'confirmed', Password::defaults()],
        ]);

        DB::transaction(function () use ($employee, $data, $accounts) {
            $employee = Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
            if ($employee->user_id) {
                throw ValidationException::withMessages(['email' => 'This employee already has a login account.']);
            }
            if (! filter_var($employee->email, FILTER_VALIDATE_EMAIL)) {
                throw ValidationException::withMessages(['email' => 'Add a valid employee email address first.']);
            }
            if ($accounts->emailInUse($employee->email)) {
                throw ValidationException::withMessages(['email' => 'An account already uses this email address. To use that account, link it from Edit Employee.']);
            }

            $employee->update(['user_id' => $accounts->create($employee->name, $employee->email, $data['password'], $data['role'])]);
        });

        return back()->with('success', 'Employee login created successfully.');
    }
}

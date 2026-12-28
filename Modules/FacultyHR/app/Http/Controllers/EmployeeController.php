<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Modules\DataLibrary\Models\Designation;
use Modules\FacultyHR\Models\Employee;
use Modules\IdentityAccess\Contracts\LoginAccounts;
use Throwable;

class EmployeeController extends Controller
{
    public function restore(int $id): RedirectResponse
    {
        Employee::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Employee restored successfully.');
    }
    public function index(Request $request, LoginAccounts $accounts)
    {
        $query = Employee::with(['designation', 'media']);
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('employee_code', 'like', "%{$search}%")
                    ->orWhere('name', 'like', "%{$search}%")
                    ->orWhere('cnic', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('department', 'like', "%{$search}%");
                \App\Support\MaskedNumberSearch::addAlternatives($q, $search, ['cnic', 'phone']);
            });
        }

        if ($request->filled('designation_id')) {
            $query->where('designation_id', $request->designation_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $employees = $query->orderBy('name')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $designations = Designation::where('is_active', true)->orderBy('title')->get();

        $loginRoles = $accounts->roleOptions(EmployeeLoginController::ROLES);

        return view('facultyhr::employees.index', compact('employees', 'designations', 'loginRoles'));
    }

    public function create()
    {
        $designations = Designation::where('is_active', true)->orderBy('title')->get();

        $users = User::where('is_active', true)->orderBy('name')->get(['id', 'name', 'email']);
        return view('facultyhr::employees.create', compact('designations', 'users'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code'   => ['required', 'string', 'max:50', 'unique:employees,employee_code'],
            'biometric_id'    => ['nullable', 'string', 'max:50', 'unique:employees,biometric_id'],
            'user_id'         => ['nullable', 'integer', 'exists:users,id', 'unique:employees,user_id'],
            'name'            => ['required', 'string', 'max:255'],
            'father_name'     => ['nullable', 'string', 'max:255'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cnic'            => ['nullable', 'string', 'max:30', 'unique:employees,cnic', new \App\Rules\UniqueNormalizedCnic('employees')],
            'gender'          => ['nullable', 'in:male,female,other'],
            'date_of_birth'   => ['nullable', 'date'],
            'email'           => ['required', 'email', 'max:255', 'unique:employees,email'],
            'phone'           => ['nullable', 'string', 'max:30'],
            'address'         => ['nullable', 'string', 'max:1000'],
            'designation_id'  => ['nullable', 'exists:designations,id'],
            'department'      => ['nullable', 'string', 'max:255'],
            'qualification'   => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:permanent,contract,visiting'],
            'joining_date'    => ['nullable', 'date'],
            'basic_salary'    => ['nullable', 'numeric', 'min:0'],
            'status'          => ['required', 'in:active,on_leave,inactive'],
        ]);

        $storedFile = null;

        try {
            DB::transaction(function () use ($validated, $request, &$storedFile) {
                $employee = Employee::create(Arr::except($validated, ['photo']));

                if ($request->hasFile('photo')) {
                    $storedFile = $employee->addMedia($request->file('photo'))->file_name;
                }
            });
        } catch (Throwable $exception) {
            if ($storedFile) {
                Storage::disk('media')->delete($storedFile);
            }
            throw $exception;
        }

        return redirect()
            ->route('facultyhr.index')
            ->with('success', 'Employee created successfully.');
    }

    public function show(Employee $employee)
    {
        $employee->load(['designation', 'media']);

        return view('facultyhr::employees.show', compact('employee'));
    }

    public function edit(Employee $employee)
    {
        $designations = Designation::where('is_active', true)->orderBy('title')->get();

        $users = User::where('is_active', true)->orWhere('id', $employee->user_id)->orderBy('name')->get(['id', 'name', 'email']);
        return view('facultyhr::employees.edit', compact('employee', 'designations', 'users'));
    }

    public function update(Request $request, Employee $employee): RedirectResponse
    {
        $validated = $request->validate([
            'employee_code'   => ['required', 'string', 'max:50', Rule::unique('employees', 'employee_code')->ignore($employee->id)],
            'biometric_id'    => ['nullable', 'string', 'max:50', Rule::unique('employees', 'biometric_id')->ignore($employee->id)],
            'user_id'         => ['nullable', 'integer', 'exists:users,id', Rule::unique('employees', 'user_id')->ignore($employee->id)],
            'name'            => ['required', 'string', 'max:255'],
            'father_name'     => ['nullable', 'string', 'max:255'],
            'photo'           => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cnic'            => ['nullable', 'string', 'max:30', Rule::unique('employees', 'cnic')->ignore($employee->id), new \App\Rules\UniqueNormalizedCnic('employees', $employee->id)],
            'gender'          => ['nullable', 'in:male,female,other'],
            'date_of_birth'   => ['nullable', 'date'],
            'email'           => ['required', 'email', 'max:255', Rule::unique('employees', 'email')->ignore($employee->id)],
            'phone'           => ['nullable', 'string', 'max:30'],
            'address'         => ['nullable', 'string', 'max:1000'],
            'designation_id'  => ['nullable', 'exists:designations,id'],
            'department'      => ['nullable', 'string', 'max:255'],
            'qualification'   => ['nullable', 'string', 'max:255'],
            'employment_type' => ['required', 'in:permanent,contract,visiting'],
            'joining_date'    => ['nullable', 'date'],
            'basic_salary'    => ['nullable', 'numeric', 'min:0'],
            'status'          => ['required', 'in:active,on_leave,inactive'],
        ]);

        $storedFile = null;
        $oldFilesToDelete = [];

        try {
            DB::transaction(function () use ($validated, $request, $employee, &$storedFile, &$oldFilesToDelete) {
                $employee->update(Arr::except($validated, ['photo']));

                if ($request->boolean('remove_photo') || $request->hasFile('photo')) {
                    $existingMedia = $employee->media()->get();
                    foreach ($existingMedia as $media) {
                        if (! empty($media->file_name)) {
                            $oldFilesToDelete[] = $media->file_name;
                        }
                        $media->delete();
                    }
                }

                if ($request->hasFile('photo')) {
                    $storedFile = $employee->addMedia($request->file('photo'))->file_name;
                }
            });

            foreach ($oldFilesToDelete as $oldFile) {
                Storage::disk('media')->delete($oldFile);
            }
        } catch (Throwable $exception) {
            if ($storedFile) {
                Storage::disk('media')->delete($storedFile);
            }
            throw $exception;
        }

        return redirect()
            ->route('facultyhr.index')
            ->with('success', 'Employee updated successfully.');
    }

    public function destroy(Employee $employee): RedirectResponse
    {
        $employee->delete();

        return redirect()
            ->route('facultyhr.index')
            ->with('success', 'Employee deleted successfully.');
    }
}

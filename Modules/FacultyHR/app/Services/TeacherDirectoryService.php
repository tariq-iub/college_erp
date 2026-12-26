<?php

namespace Modules\FacultyHR\Services;

use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FacultyHR\Models\Employee;

class TeacherDirectoryService implements TeacherDirectory
{
    public function active(): array
    {
        return Employee::where('status', 'active')->with('designation')->orderBy('name')->get()->mapWithKeys(fn (Employee $employee) => [$employee->id => (object) [
            'id' => $employee->id, 'name' => $employee->name, 'code' => $employee->employee_code,
            'designation' => $employee->designation?->title, 'has_login' => $employee->user_id !== null,
        ]])->all();
    }

    public function names(array $employeeIds): array
    {
        return Employee::withTrashed()->whereIn('id', $employeeIds)->pluck('name', 'id')->all();
    }

    public function idForUser(int $userId): ?int
    {
        return Employee::where('user_id', $userId)->where('status', '!=', 'inactive')->value('id');
    }
}

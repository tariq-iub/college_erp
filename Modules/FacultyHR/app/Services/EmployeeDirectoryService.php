<?php

namespace Modules\FacultyHR\Services;

use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;

class EmployeeDirectoryService implements EmployeeDirectory
{
    public function employedBy(string $date): array
    {
        return Employee::where('status', '!=', 'inactive')->where(fn ($query) => $query->whereNull('joining_date')->orWhereDate('joining_date', '<=', $date))
            ->with('designation')->orderBy('name')->get()->mapWithKeys(fn (Employee $employee) => [$employee->id => (object) [
                'id' => $employee->id, 'name' => $employee->name, 'code' => $employee->employee_code, 'designation' => $employee->designation?->title, 'department' => $employee->department,
                'joining_date' => $employee->joining_date?->toDateString(), 'basic_salary' => $employee->basic_salary === null ? null : (int) round((float) $employee->basic_salary),
            ]])->all();
    }

    public function idForUser(int $userId): ?int
    {
        return Employee::where('user_id', $userId)->value('id');
    }

    public function daysPresent(array $employeeIds, string $from, string $to): array
    {
        return Attendance::whereIn('employee_id', $employeeIds)->whereDate('date', '>=', $from)->whereDate('date', '<=', $to)
            ->groupBy('employee_id')->selectRaw('employee_id, COUNT(*) AS days')->pluck('days', 'employee_id')->map(fn ($days) => (int) $days)->all();
    }
}

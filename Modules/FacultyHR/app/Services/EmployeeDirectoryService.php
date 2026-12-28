<?php

namespace Modules\FacultyHR\Services;

use Illuminate\Support\Carbon;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;

class EmployeeDirectoryService implements EmployeeDirectory, \App\Contracts\DemoEmployeeProfile
{
    public function ensure(int $userId, array $attributes): void
    {
        Employee::firstOrCreate(['user_id' => $userId], $attributes);
    }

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

    public function unpaidLeaveDays(array $employeeIds, string $from, string $to): array
    {
        $days = [];
        foreach (LeaveRequest::whereIn('employee_id', $employeeIds)->where('status', 'approved')->where('is_paid', false)->whereDate('starts_on', '<=', $to)->whereDate('ends_on', '>=', $from)->get() as $leave) {
            $start = max($from, $leave->starts_on->toDateString());
            $end = min($to, $leave->ends_on->toDateString());
            // Half-day leave is always a single day.
            $days[$leave->employee_id] = ($days[$leave->employee_id] ?? 0.0) + min($leave->days, (float) (Carbon::parse($start)->diffInDays($end) + 1));
        }

        return $days;
    }
}

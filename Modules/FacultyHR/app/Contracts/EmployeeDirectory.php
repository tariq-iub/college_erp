<?php

namespace Modules\FacultyHR\Contracts;

/** Employees that FacultyHR publishes to Payroll. */
interface EmployeeDirectory
{
    /**
     * Employees who are not inactive and joined by a date, keyed by ID and ordered by name.
     *
     * @return array<int, object{id: int, name: string, code: string, designation: ?string, department: ?string, joining_date: ?string, basic_salary: ?int}>
     */
    public function employedBy(string $date): array;

    /** The employee linked to a user account, whatever the employee's status, unless deleted. */
    public function idForUser(int $userId): ?int;

    /**
     * Days with an attendance record between two dates, keyed by employee ID.
     *
     * @param  array<int, int>  $employeeIds
     * @return array<int, int>
     */
    public function daysPresent(array $employeeIds, string $from, string $to): array;

    /**
     * Days of approved unpaid leave between two dates, keyed by employee ID. Employees without any are left out.
     *
     * @param  array<int, int>  $employeeIds
     * @return array<int, float>
     */
    public function unpaidLeaveDays(array $employeeIds, string $from, string $to): array;
}

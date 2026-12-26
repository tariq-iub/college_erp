<?php

namespace Modules\FacultyHR\Contracts;

/** Employees that FacultyHR publishes to other modules as teachers. */
interface TeacherDirectory
{
    /**
     * Active employees keyed by ID, ordered by name.
     *
     * @return array<int, object{id: int, name: string, code: string, designation: ?string, has_login: bool}>
     */
    public function active(): array;

    /**
     * Names keyed by employee ID, including inactive and deleted employees.
     *
     * @param  array<int, int>  $employeeIds
     * @return array<int, string>
     */
    public function names(array $employeeIds): array;

    /** The employee linked to a user account, unless the employee is inactive or deleted. */
    public function idForUser(int $userId): ?int;
}

<?php

namespace Modules\FinanceAccounting\Contracts;

use Illuminate\Support\Collection;

/**
 * The registrations in a program, for modules that attach academic records to them.
 */
interface RegistrationRoster
{
    /**
     * Registrations of the given session programs, keyed by registration ID. Deleted registrations are left out.
     *
     * Pass $lock inside a transaction to keep the registrations unchanged until it ends.
     *
     * @param  array<int, int>  $sessionProgramIds
     * @return Collection<int, object{id: int, student_id: int, session_program_id: int, college_roll_number: ?string, roll_no: ?string, registration_no: ?string, status: string}>
     */
    public function forPrograms(array $sessionProgramIds, bool $lock = false): Collection;

    /** @return object{id: int, student_id: int, session_program_id: int, college_roll_number: ?string, roll_no: ?string, registration_no: ?string, status: string}|null */
    public function find(int $registrationId): ?object;

    /**
     * Registrations of a student, keyed by registration ID.
     *
     * @return Collection<int, object{id: int, student_id: int, session_program_id: int, college_roll_number: ?string, roll_no: ?string, registration_no: ?string, status: string}>
     */
    public function forStudent(int $studentId): Collection;
}

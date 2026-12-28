<?php

namespace Modules\Admissions\Contracts;

/** Student identity that Admissions publishes to other modules. */
interface StudentDirectory
{
    /**
     * Names keyed by student ID, including deleted students.
     *
     * @param  array<int, int>  $studentIds
     * @return array<int, object{name: string, father_name: ?string}>
     */
    public function names(array $studentIds): array;

    /**
     * Personal details keyed by student ID, including deleted students, for documents and returns.
     *
     * @param  array<int, int>  $studentIds
     * @return array<int, object{name: string, father_name: ?string, cnic: ?string, date_of_birth: ?string, gender: ?string, domicile: ?string, contact_no: ?string, emergency_contact_phone: ?string, photo_url: ?string}>
     */
    public function profiles(array $studentIds): array;

    /**
     * IDs of students whose name or CNIC matches, including deleted students.
     *
     * @return array<int, int>
     */
    public function matching(string $search): array;

    /** The student linked to a user account. */
    public function idForUser(int $userId): ?int;
}

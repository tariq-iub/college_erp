<?php

namespace App\Contracts;

/** Implemented by the module that records which semester a student is in. */
interface CurrentSemesters
{
    /**
     * The semester each registration is in, keyed by registration ID. Registrations without a current semester are left out.
     *
     * @param  array<int, int>  $registrationIds
     * @return array<int, object{id: int, number: int, section: ?string}>
     */
    public function current(array $registrationIds): array;
}

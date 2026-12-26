<?php

namespace Modules\Teaching\Contracts;

/** Lets Academics check for teaching records before it removes what they refer to. */
interface TeachingRecords
{
    /**
     * Whether any of these course registrations has attendance, submissions, or marks.
     *
     * @param  array<int, int>  $courseRegistrationIds
     */
    public function existFor(array $courseRegistrationIds): bool;

    /** Whether a class is allocated to the section. */
    public function useSection(int $sectionId): bool;
}

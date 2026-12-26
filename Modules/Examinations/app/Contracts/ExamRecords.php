<?php

namespace Modules\Examinations\Contracts;

/** Lets Academics check for exam records before it removes what they refer to. */
interface ExamRecords
{
    /**
     * Whether any of these course registrations has exam marks or results.
     *
     * @param  array<int, int>  $courseRegistrationIds
     */
    public function existFor(array $courseRegistrationIds): bool;
}

<?php

namespace Modules\Teaching\Contracts;

/** Student attendance for reports. */
interface AttendanceFigures
{
    /**
     * Attendance keyed by course registration ID. Late counts as attended, and leave is not counted.
     * Course registrations without lectures are left out.
     *
     * @param  array<int, int>  $courseRegistrationIds
     * @return array<int, object{held: int, attended: int, percent: ?int}>
     */
    public function forCourseRegistrations(array $courseRegistrationIds): array;
}

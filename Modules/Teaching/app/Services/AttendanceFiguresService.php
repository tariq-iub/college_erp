<?php

namespace Modules\Teaching\Services;

use Modules\Teaching\Contracts\AttendanceFigures;
use Modules\Teaching\Models\ClassAttendance;

class AttendanceFiguresService implements AttendanceFigures
{
    public function __construct(private AttendanceBook $attendance) {}

    public function forCourseRegistrations(array $courseRegistrationIds): array
    {
        $figures = [];
        foreach (array_chunk($courseRegistrationIds, 1000) as $ids) {
            $classes = ClassAttendance::join('class_lectures as l', 'l.id', '=', 'class_attendance.lecture_id')->whereIn('course_registration_id', $ids)->distinct()->pluck('l.class_id')->all();
            $figures += array_intersect_key($this->attendance->summary($classes), array_flip($ids));
        }

        return $figures;
    }
}

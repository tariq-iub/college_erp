<?php

namespace Modules\Teaching\Contracts;

/** Coursework totals that Teaching publishes for exam results. */
interface CourseworkMarks
{
    /**
     * Each student's percentage in all assessments whose marks are released, keyed by course
     * registration ID. Work without marks counts as zero. Students in a class without released
     * marks are left out.
     *
     * @return array<int, float>
     */
    public function percentages(int $sessionProgramId, int $semester, int $courseId): array;
}

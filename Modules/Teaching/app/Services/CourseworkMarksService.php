<?php

namespace Modules\Teaching\Services;

use Modules\Teaching\Contracts\CourseworkMarks;
use Modules\Teaching\Models\ClassSubmission;
use Modules\Teaching\Models\TeachingClass;

class CourseworkMarksService implements CourseworkMarks
{
    public function __construct(private ClassService $classes) {}

    public function percentages(int $sessionProgramId, int $semester, int $courseId): array
    {
        $percentages = [];
        $classes = TeachingClass::where(['session_program_id' => $sessionProgramId, 'semester_number' => $semester, 'course_id' => $courseId])->orderBy('id')->get();
        foreach ($classes as $class) {
            $assessments = $class->assessments()->whereNotNull('marks_released_at')->get();
            $total = $assessments->sum('total_marks');
            if ($total <= 0) continue;
            $marks = ClassSubmission::whereIn('assessment_id', $assessments->modelKeys())->groupBy('course_registration_id')
                ->selectRaw('course_registration_id, SUM(marks) AS obtained')->pluck('obtained', 'course_registration_id');
            foreach ($this->classes->students($class)->keys() as $id) $percentages[$id] = (float) ($marks[$id] ?? 0) * 100 / $total;
        }

        return $percentages;
    }
}

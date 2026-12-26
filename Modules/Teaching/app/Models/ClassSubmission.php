<?php

namespace Modules\Teaching\Models;

use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/** A student's work, marks, or both, for one assessment. */
class ClassSubmission extends Model
{
    protected $fillable = ['assessment_id', 'course_registration_id', 'started_at', 'submitted_at', 'answers', 'response', 'file_path', 'file_name', 'marks', 'is_absent', 'remarks', 'marked_by'];

    protected $attributes = ['is_absent' => false];

    protected function casts(): array
    {
        return ['assessment_id' => 'integer', 'course_registration_id' => 'integer', 'started_at' => 'datetime', 'submitted_at' => 'datetime', 'answers' => 'array', 'marks' => 'float', 'is_absent' => 'boolean'];
    }

    /** When an online quiz attempt ends: after its duration, or when the quiz closes. */
    public function endsAt(ClassAssessment $assessment): CarbonInterface
    {
        $end = $this->started_at->copy()->addMinutes($assessment->duration_minutes);

        return $assessment->due_at && $assessment->due_at->lt($end) ? $assessment->due_at : $end;
    }
}

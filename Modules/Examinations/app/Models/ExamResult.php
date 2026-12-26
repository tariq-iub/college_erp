<?php

namespace Modules\Examinations\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One student's marks in one paper, and their grade once results are published. */
class ExamResult extends Model
{
    protected $fillable = ['paper_id', 'course_registration_id', 'registration_id', 'sessional_marks', 'final_marks', 'is_absent', 'percentage', 'grade', 'grade_points', 'is_passing', 'entered_by'];

    protected $attributes = ['is_absent' => false];

    protected function casts(): array
    {
        return ['paper_id' => 'integer', 'course_registration_id' => 'integer', 'registration_id' => 'integer', 'sessional_marks' => 'float', 'final_marks' => 'float', 'is_absent' => 'boolean', 'percentage' => 'float', 'grade_points' => 'float', 'is_passing' => 'boolean'];
    }

    public function paper(): BelongsTo
    {
        return $this->belongsTo(ExamPaper::class, 'paper_id');
    }

    /** Published results, oldest exam first, so that the last one of a course registration counts. */
    public function scopePublished(Builder $query): void
    {
        $query->select('exam_results.*')->join('exam_papers as p', 'p.id', '=', 'exam_results.paper_id')->join('exams as e', 'e.id', '=', 'p.exam_id')
            ->whereNotNull('e.published_at')->orderBy('e.starts_on')->orderBy('e.id');
    }
}

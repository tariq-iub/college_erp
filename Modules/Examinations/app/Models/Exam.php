<?php

namespace Modules\Examinations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

/** The university exam of one semester of a program, or a supply exam for its failed courses. */
class Exam extends Model
{
    public const KINDS = ['regular' => 'Regular', 'supply' => 'Supply'];

    protected $fillable = ['session_program_id', 'semester_number', 'kind', 'title', 'grade_scheme_id', 'starts_on', 'ends_on', 'instructions', 'slips_released_at', 'result_date', 'published_at', 'published_by', 'created_by'];

    protected function casts(): array
    {
        return ['session_program_id' => 'integer', 'semester_number' => 'integer', 'starts_on' => 'date', 'ends_on' => 'date', 'slips_released_at' => 'datetime', 'result_date' => 'date', 'published_at' => 'datetime'];
    }

    public function scheme(): BelongsTo
    {
        return $this->belongsTo(GradeScheme::class, 'grade_scheme_id');
    }

    /** In date order. Papers without a date come last. */
    public function papers(): HasMany
    {
        return $this->hasMany(ExamPaper::class)->orderByRaw('CASE WHEN held_on IS NULL THEN 1 ELSE 0 END')->orderBy('held_on')->orderBy('starts_at')->orderBy('id');
    }

    public function results(): HasManyThrough
    {
        return $this->hasManyThrough(ExamResult::class, ExamPaper::class, 'exam_id', 'paper_id');
    }

    public function statusLabel(): string
    {
        return $this->published_at ? 'Results Published' : ($this->slips_released_at ? 'Slips Released' : 'In Preparation');
    }
}

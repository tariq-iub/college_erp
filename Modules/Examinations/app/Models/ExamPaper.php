<?php

namespace Modules\Examinations\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ExamPaper extends Model
{
    protected $fillable = ['exam_id', 'course_id', 'sessional_total', 'final_total', 'held_on', 'starts_at', 'ends_at', 'venue'];

    protected function casts(): array
    {
        return ['exam_id' => 'integer', 'course_id' => 'integer', 'sessional_total' => 'float', 'final_total' => 'float', 'held_on' => 'date'];
    }

    public function exam(): BelongsTo
    {
        return $this->belongsTo(Exam::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(ExamResult::class, 'paper_id');
    }
}

<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassAssessment extends Model
{
    public const TYPES = ['quiz' => 'Quiz', 'assignment' => 'Assignment', 'midterm' => 'Midterm', 'other' => 'Other Sessional Work'];

    public const MODES = ['marks' => 'Held in Class', 'upload' => 'Students Submit Online', 'online' => 'Online Multiple-Choice Quiz'];

    protected $fillable = ['class_id', 'type', 'mode', 'title', 'instructions', 'total_marks', 'opens_at', 'due_at', 'duration_minutes', 'allow_late', 'file_path', 'file_name', 'published_at', 'marks_released_at', 'created_by'];

    protected function casts(): array
    {
        return ['class_id' => 'integer', 'total_marks' => 'float', 'opens_at' => 'datetime', 'due_at' => 'datetime', 'duration_minutes' => 'integer', 'allow_late' => 'boolean', 'published_at' => 'datetime', 'marks_released_at' => 'datetime'];
    }

    public function teachingClass(): BelongsTo
    {
        return $this->belongsTo(TeachingClass::class, 'class_id');
    }

    public function questions(): HasMany
    {
        return $this->hasMany(ClassQuestion::class, 'assessment_id')->orderBy('id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(ClassSubmission::class, 'assessment_id');
    }

    public function isOpen(): bool
    {
        return $this->published_at !== null && $this->mode !== 'marks'
            && (! $this->opens_at || $this->opens_at->isPast())
            && (! $this->due_at || $this->due_at->isFuture() || ($this->mode === 'upload' && $this->allow_late));
    }
}

<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One course taught by a teacher to a section, or to a whole semester when there is no section. */
class TeachingClass extends Model
{
    protected $fillable = ['session_program_id', 'semester_number', 'course_id', 'section_id', 'teacher_id', 'starts_on', 'ends_on', 'closed_at', 'created_by'];

    protected function casts(): array
    {
        return ['session_program_id' => 'integer', 'semester_number' => 'integer', 'course_id' => 'integer', 'section_id' => 'integer', 'teacher_id' => 'integer', 'starts_on' => 'date', 'ends_on' => 'date', 'closed_at' => 'datetime'];
    }

    public function slots(): HasMany
    {
        return $this->hasMany(ClassSlot::class, 'class_id')->orderBy('weekday')->orderBy('starts_at');
    }

    public function lectures(): HasMany
    {
        return $this->hasMany(ClassLecture::class, 'class_id')->orderByDesc('held_on')->orderByDesc('starts_at');
    }

    public function materials(): HasMany
    {
        return $this->hasMany(ClassMaterial::class, 'class_id')->latest('id');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(ClassAssessment::class, 'class_id')->orderBy('id');
    }

    /** Classes whose dates share at least one day with the given dates. */
    public function scopeDuring(Builder $query, string $from, string $to): void
    {
        $query->whereDate('starts_on', '<=', $to)->whereDate('ends_on', '>=', $from);
    }

    /**
     * Whether a course registration, as published by Academics, belongs to this class.
     *
     * The dates separate a student's first attempt at a semester from a repeat of it.
     */
    public function includes(object $course): bool
    {
        return $course->course_id === $this->course_id && $course->semester_number === $this->semester_number
            && ($this->section_id === null || $course->section_id === $this->section_id)
            && $course->started_on <= $this->ends_on->toDateString()
            && ($course->ended_on === null || $course->ended_on > $this->starts_on->toDateString());
    }
}

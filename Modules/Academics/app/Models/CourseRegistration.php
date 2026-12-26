<?php

namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A course taken by a student in one semester. */
class CourseRegistration extends Model
{
    protected $fillable = ['student_semester_id', 'course_id', 'credit_hours', 'course_category', 'is_repeat', 'status', 'dropped_at'];

    protected $attributes = ['status' => 'registered'];

    protected function casts(): array
    {
        return ['credit_hours' => 'integer', 'is_repeat' => 'boolean', 'dropped_at' => 'datetime'];
    }

    public function semester(): BelongsTo
    {
        return $this->belongsTo(StudentSemester::class, 'student_semester_id');
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class)->withTrashed();
    }

    public function scopeRegistered(Builder $query): void
    {
        $query->where('status', 'registered');
    }
}

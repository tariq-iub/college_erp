<?php

namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** One attempt at a semester by a registered student. */
class StudentSemester extends Model
{
    public const STATUSES = [
        'current' => 'Current',
        'promoted' => 'Promoted',
        'repeated' => 'To Be Repeated',
        'completed' => 'Final Semester Completed',
    ];

    protected $fillable = ['registration_id', 'semester_number', 'section_id', 'status', 'started_on', 'ended_on', 'created_by'];

    protected $attributes = ['status' => 'current'];

    protected function casts(): array
    {
        return ['semester_number' => 'integer', 'started_on' => 'date', 'ended_on' => 'date'];
    }

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function courses(): HasMany
    {
        return $this->hasMany(CourseRegistration::class)->orderBy('id');
    }

    public function scopeCurrent(Builder $query): void
    {
        $query->where('status', 'current');
    }
}

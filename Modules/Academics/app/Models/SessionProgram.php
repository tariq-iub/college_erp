<?php

namespace Modules\Academics\Models;

use App\Contracts\HasPrivateMedia;
use App\Models\Media;
use App\Models\User;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\Program;
use Modules\DataLibrary\Models\University;

class SessionProgram extends Model implements HasPrivateMedia
{
    use HasFactory;
    use HasMedia;
    use SoftDeletes;

    protected $fillable = [
        'academic_session_id',
        'program_id',
        'university_id',
        'allowed_seats',
        'remarks',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allowed_seats' => 'integer',
            'is_active' => 'boolean',
            'plan_locked_at' => 'datetime',
        ];
    }

    public static function privateMediaUrl(Media $media): string
    {
        return route('session-programs.letter', [$media->model_id, $media->id]);
    }

    /** Collection for letters that were replaced by a newer one. */
    public const PREVIOUS_LETTERS = 'previous_letters';

    public function affiliationRecords(): HasMany
    {
        return $this->hasMany(AffiliationRecord::class)->latest('id');
    }

    /** The most recent approval, including one that has expired. */
    public function currentAffiliation(): HasOne
    {
        return $this->hasOne(AffiliationRecord::class)->ofMany(['valid_from' => 'max', 'id' => 'max'], fn ($query) => $query->where('status', 'approved'));
    }

    public function planLockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'plan_locked_by')->withTrashed();
    }

    public function isPlanLocked(): bool
    {
        return $this->plan_locked_at !== null;
    }

    public function academicSession(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(CatalogProgram::class, 'program_id')->withTrashed();
    }

    public function university(): BelongsTo
    {
        return $this->belongsTo(University::class)->withTrashed();
    }

    public function sessionProgramCourses() { return $this->hasMany(SessionProgramCourse::class)->orderBy('semester_number')->orderBy('sort_order')->orderBy('id'); }
    public function courses() { return $this->belongsToMany(Course::class, 'session_program_courses')->withTrashed()->withPivot(['semester_number','course_category','is_mandatory','sort_order'])->withTimestamps(); }
    public function totalMappedCourses(): int { return $this->sessionProgramCourses()->count(); }
    public function totalCreditHours(): int { return (int) $this->sessionProgramCourses()->join('courses','courses.id','=','session_program_courses.course_id')->sum('courses.credit_hours'); }
    /** The number of semesters, including any already mapped beyond the program duration. */
    public function semesterLimit(): int { return max($this->semesterCount(), (int) $this->sessionProgramCourses()->max('semester_number')); }
    public function semesterCount(): int { $program = $this->program; $duration = (int) ($program?->duration ?? 0); $unit = $program?->duration_unit; return max(1, min(255, $duration > 0 && in_array($unit, ['year','semester'], true) ? ($unit === 'year' ? $duration * 2 : $duration) : 8)); }
}

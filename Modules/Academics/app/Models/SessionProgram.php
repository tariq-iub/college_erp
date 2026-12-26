<?php

namespace Modules\Academics\Models;

use App\Contracts\HasPrivateMedia;
use App\Models\Media;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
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
        ];
    }

    public static function privateMediaUrl(Media $media): string
    {
        return route('session-programs.letter', [$media->model_id, $media->id]);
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
    public function semesterCount(): int { $program = $this->program; $duration = (int) ($program?->duration ?? 0); $unit = $program?->duration_unit; return max(1, min(255, $duration > 0 && in_array($unit, ['year','semester'], true) ? ($unit === 'year' ? $duration * 2 : $duration) : 8)); }
}

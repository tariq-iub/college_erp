<?php

namespace App\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Admissions\Models\Student;

class Announcement extends Model
{
    use HasMedia, SoftDeletes;

    public const TYPES = [
        'news' => 'News',
        'announcement' => 'Announcement',
        'notice' => 'Notice',
        'result' => 'Result',
    ];

    public const TARGET_TYPES = ['all', 'session', 'program', 'students'];

    protected $fillable = [
        'title',
        'type',
        'message',
        'target_type',
        'session_id',
        'program_id',
        'published_at',
        'expires_at',
        'is_active',
        'created_by',
    ];

    protected $attributes = [
        'type' => 'announcement',
        'target_type' => 'all',
        'is_active' => true,
    ];

    protected string $defaultMediaCollection = 'attachments';

    protected array $singleMediaCollections = ['attachments'];

    protected function casts(): array
    {
        return [
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'is_active' => 'boolean',
        ];
    }

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id')->withTrashed();
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(CatalogProgram::class, 'program_id')->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'announcement_student', 'announcement_id', 'student_id')
            ->withTimestamps();
    }

    public function reads(): HasMany
    {
        return $this->hasMany(AnnouncementRead::class);
    }

    public function scopeAvailable(Builder $query): Builder
    {
        $now = now();

        return $query->where('is_active', true)
            ->where(fn (Builder $q) => $q->whereNull('published_at')->orWhere('published_at', '<=', $now))
            ->where(fn (Builder $q) => $q->whereNull('expires_at')->orWhere('expires_at', '>=', $now));
    }

    public function scopeVisibleTo(Builder $query, Student|int $student): Builder
    {
        $studentId = $student instanceof Student ? $student->id : $student;

        return $query->available()->where(function (Builder $query) use ($studentId) {
            $query->where(function (Builder $scope) use ($studentId) {
                $scope->whereIn('target_type', ['all', 'session', 'program'])
                    ->where(function (Builder $target) use ($studentId) {
                        $target->where(fn (Builder $all) => $all->whereNull('session_id')->whereNull('program_id'))
                            ->orWhereExists(function ($exists) use ($studentId) {
                                $exists->selectRaw('1')
                                    ->from('program_enrollments')
                                    ->join('session_programs', 'session_programs.id', '=', 'program_enrollments.session_program_id')
                                    ->where('program_enrollments.student_id', $studentId)
                                    ->whereNull('program_enrollments.deleted_at')
                                    ->whereNull('session_programs.deleted_at')
                                    ->where(function ($sessionMatch) {
                                        $sessionMatch->whereNull('announcements.session_id')
                                            ->orWhereColumn('session_programs.academic_session_id', 'announcements.session_id');
                                    })
                                    ->where(function ($programMatch) {
                                        $programMatch->whereNull('announcements.program_id')
                                            ->orWhereColumn('session_programs.program_id', 'announcements.program_id');
                                    });
                            });
                    });
            })->orWhereExists(function ($exists) use ($studentId) {
                $exists->selectRaw('1')
                    ->from('announcement_student')
                    ->whereColumn('announcement_student.announcement_id', 'announcements.id')
                    ->where('announcement_student.student_id', $studentId);
            });
        });
    }

    public function isReadBy(Student|int $student): bool
    {
        $studentId = $student instanceof Student ? $student->id : $student;

        if ($this->relationLoaded('reads')) {
            return $this->reads->contains(fn (AnnouncementRead $read) => (int) $read->student_id === (int) $studentId && $read->read_at !== null);
        }

        return $this->reads()->where('student_id', $studentId)->whereNotNull('read_at')->exists();
    }

    public function typeLabel(): string
    {
        return self::TYPES[$this->type] ?? Str::headline((string) $this->type);
    }

    public function audienceLabel(): string
    {
        if ($this->target_type === 'students') {
            $count = $this->students_count ?? $this->students()->count();

            return 'Specific Students (' . $count . ')';
        }

        if ($this->program_id) {
            $label = 'Program: ' . ($this->program?->title ?? 'Selected Program');
            if ($this->session) {
                $label .= ' · ' . $this->session->name;
            }

            return $label;
        }

        if ($this->session_id) {
            return 'Session: ' . ($this->session?->name ?? 'Selected Session');
        }

        return 'All Students';
    }
}

<?php

namespace Modules\Teaching\Services;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Models\ClassSlot;
use Modules\Teaching\Models\TeachingClass;

/** Classes, who teaches and attends them, and their timetable. */
class ClassService
{
    /** Registrations with any other status, such as frozen, are not on class lists. */
    private const STUDENT_STATUSES = ['active', 'completed'];

    public function __construct(
        private CourseRoster $courses,
        private ProgramCatalog $programs,
        private StudentDirectory $students,
        private TeacherDirectory $teachers,
        private RegistrationRoster $registrations,
        private AuditService $audit,
    ) {}

    /** Find a class that the user teaches, or any class for users who manage class allocation. */
    public function forStaff(int $classId, User $user): TeachingClass
    {
        $class = TeachingClass::findOrFail($classId);
        abort_unless($class->teacher_id === $this->teachers->idForUser($user->id) || $user->canAccessRoute('teaching.classes.index'), 403);

        return $class;
    }

    /** Lock a class for a change to its records. Must run inside a transaction. */
    public function lockOpen(int $classId): TeachingClass
    {
        $class = TeachingClass::whereKey($classId)->lockForUpdate()->firstOrFail();
        if ($class->closed_at) $this->fail('class', 'This class is closed, so its records cannot be changed.');

        return $class;
    }

    /**
     * Students of a class, keyed by course registration ID.
     *
     * @return Collection<int, object{id: int, registration_id: int, name: string, roll: ?string}>
     */
    public function students(TeachingClass $class): Collection
    {
        $registrations = $this->registrations->forPrograms([$class->session_program_id])->whereIn('status', self::STUDENT_STATUSES);
        $names = $this->students->names($registrations->pluck('student_id')->all());

        return collect($this->courses->registeredCourses($registrations->keys()->all(), $class->course_id, $class->semester_number))
            ->filter(fn ($course) => $class->includes($course))
            ->map(fn ($course) => (object) [
                'id' => $course->id, 'registration_id' => $course->registration_id,
                'name' => $names[$registrations[$course->registration_id]->student_id]->name ?? 'Student',
                'roll' => $registrations[$course->registration_id]->college_roll_number,
            ])->sortBy([['roll', 'asc'], ['name', 'asc']])->keyBy('id');
    }

    /**
     * Classes of the student with this user account, newest first, with the student's
     * course registration ID set as course_registration_id.
     *
     * @return Collection<int, TeachingClass>
     */
    public function forStudent(int $userId): Collection
    {
        $student = $this->students->idForUser($userId);
        if (! $student) return collect();
        $registrations = $this->registrations->forStudent($student)->whereIn('status', self::STUDENT_STATUSES);
        $courses = collect($this->courses->registeredCourses($registrations->keys()->all()));

        return TeachingClass::whereIn('session_program_id', $registrations->pluck('session_program_id'))->whereIn('course_id', $courses->pluck('course_id'))
            ->with('slots')->latest('starts_on')->latest('id')->get()
            ->each(function (TeachingClass $class) use ($courses, $registrations) {
                $class->course_registration_id = $courses->first(fn ($course) => $registrations[$course->registration_id]->session_program_id === $class->session_program_id && $class->includes($course))?->id;
            })->filter(fn (TeachingClass $class) => $class->course_registration_id !== null)->values();
    }

    /**
     * Display names of classes, keyed by class ID.
     *
     * @param  Collection<int, TeachingClass>  $classes
     * @return array<int, object{code: string, title: string, group: string, program: string, session: string, teacher: string}>
     */
    public function describe(Collection $classes): array
    {
        if ($classes->isEmpty()) return [];
        $courses = $this->courses->courses($classes->pluck('course_id')->unique()->all());
        $sections = $this->courses->sectionNames($classes->pluck('section_id')->filter()->unique()->all());
        $teachers = $this->teachers->names($classes->pluck('teacher_id')->unique()->all());
        $programs = $this->programs->offerings();

        return $classes->mapWithKeys(fn (TeachingClass $class) => [$class->id => (object) [
            'code' => $courses[$class->course_id]->code ?? '—', 'title' => $courses[$class->course_id]->title ?? 'Unknown Course',
            'group' => 'Semester '.$class->semester_number.($class->section_id ? ' · Section '.($sections[$class->section_id] ?? '—') : ''),
            'program' => $programs->get($class->session_program_id)?->program ?? 'Unknown Program',
            'session' => $programs->get($class->session_program_id)?->session ?? '—',
            'teacher' => $teachers[$class->teacher_id] ?? 'Unknown Teacher',
        ]])->all();
    }

    /**
     * Allocate courses of a semester to teachers.
     *
     * @param  array<int, int>  $teachers  Teacher IDs keyed by course ID.
     */
    public function allocate(int $programId, int $semester, ?int $sectionId, array $teachers, string $from, string $to, int $userId): int
    {
        if ($semester > $this->programs->semesterCount($programId)) $this->fail('semester_number', 'Select a semester in this program.');
        if ($sectionId && ! isset($this->courses->sections($programId)[$sectionId])) $this->fail('section_id', 'Select a section of this program.');
        $courses = $this->courses->semesterCourses($programId, $semester);
        if (array_diff_key($teachers, $courses)) $this->fail('teachers', 'The courses have changed. Reload the page and try again.');
        foreach ($teachers as $teacherId) $this->checkTeacher($teacherId);

        return DB::transaction(function () use ($programId, $semester, $sectionId, $teachers, $from, $to, $userId, $courses) {
            $this->programs->lockSeatLimit($programId);
            foreach ($teachers as $courseId => $teacherId) {
                $class = new TeachingClass(['session_program_id' => $programId, 'semester_number' => $semester, 'course_id' => $courseId, 'section_id' => $sectionId, 'teacher_id' => $teacherId, 'starts_on' => $from, 'ends_on' => $to, 'created_by' => $userId]);
                if ($this->isDuplicate($class)) $this->fail('teachers', $courses[$courseId]->code.' is already allocated for these students and dates.');
                $class->save();
                $this->audit->log('class.allocated', 'Class allocated.', $class, $class->only(['course_id', 'section_id', 'teacher_id']));
            }

            return count($teachers);
        });
    }

    /** @param  array{teacher_id: int, starts_on: string, ends_on: string}  $data */
    public function update(int $classId, array $data): void
    {
        $programId = TeachingClass::findOrFail($classId)->session_program_id;
        DB::transaction(function () use ($classId, $programId, $data) {
            $this->programs->lockSeatLimit($programId);
            $this->lockRunning($data['starts_on'], $data['ends_on']);
            $class = $this->lockOpen($classId);
            if ((int) $data['teacher_id'] !== $class->teacher_id) $this->checkTeacher((int) $data['teacher_id']);
            $class->fill($data);
            if ($this->isDuplicate($class)) $this->fail('starts_on', 'Another class of this course has the same students and dates.');
            if ($class->lectures()->where(fn ($query) => $query->whereDate('held_on', '<', $data['starts_on'])->orWhereDate('held_on', '>', $data['ends_on']))->exists()) {
                $this->fail('starts_on', 'The dates must include every lecture already recorded.');
            }
            $changes = array_keys($class->getDirty());
            if ($changes === []) return;
            $old = array_intersect_key($class->getOriginal(), array_flip($changes));
            foreach ($class->slots()->get() as $slot) $this->checkClashes($class, $slot);
            $class->save();
            $this->audit->log('class.updated', 'Class updated.', $class, ['old' => $old, 'new' => $class->only($changes)]);
        });
    }

    public function delete(int $classId): void
    {
        DB::transaction(function () use ($classId) {
            $class = $this->lockOpen($classId);
            if ($class->lectures()->exists() || $class->materials()->exists() || $class->assessments()->exists()) {
                $this->fail('class', 'This class has lectures, materials, or assessments, so it cannot be deleted. Close it instead.');
            }
            $this->audit->log('class.deleted', 'Class deleted.', $class, $class->only(['session_program_id', 'semester_number', 'course_id', 'section_id', 'teacher_id']));
            $class->delete();
        });
    }

    public function setClosed(int $classId, bool $closed): void
    {
        DB::transaction(function () use ($classId, $closed) {
            $class = TeachingClass::whereKey($classId)->lockForUpdate()->firstOrFail();
            if (($class->closed_at !== null) === $closed) return;
            $class->update(['closed_at' => $closed ? now() : null]);
            $this->audit->log($closed ? 'class.closed' : 'class.reopened', $closed ? 'Class closed.' : 'Class reopened.', $class);
        });
    }

    /** @param  array{weekday: int, starts_at: string, ends_at: string, room: ?string}  $data */
    public function addSlot(int $classId, array $data): void
    {
        $dates = TeachingClass::findOrFail($classId);
        DB::transaction(function () use ($classId, $dates, $data) {
            $this->lockRunning($dates->starts_on->toDateString(), $dates->ends_on->toDateString());
            $class = $this->lockOpen($classId);
            $slot = new ClassSlot($data + ['class_id' => $classId]);
            $this->checkClashes($class, $slot);
            $slot->save();
            $this->audit->log('class.slot_added', 'Timetable period added.', $class, $data);
        });
    }

    public function removeSlot(int $classId, int $slotId): void
    {
        DB::transaction(function () use ($classId, $slotId) {
            $class = $this->lockOpen($classId);
            $slot = $class->slots()->findOrFail($slotId);
            $slot->delete();
            $this->audit->log('class.slot_removed', 'Timetable period removed.', $class, $slot->only(['weekday', 'starts_at', 'ends_at', 'room']));
        });
    }

    /**
     * Lock every class that runs between two dates, so that two users cannot book the same period.
     * Call it before any plain read in the transaction, or MySQL would show slots as they were before the lock.
     */
    private function lockRunning(string $from, string $to): void
    {
        TeachingClass::during($from, $to)->orderBy('id')->lockForUpdate()->get(['id']);
    }

    /** Refuse a period in which the teacher, the room, or a student is already busy. */
    private function checkClashes(TeachingClass $class, ClassSlot $slot): void
    {
        $busy = ClassSlot::with('teachingClass')->where('weekday', $slot->weekday)->where('starts_at', '<', $slot->ends_at)->where('ends_at', '>', $slot->starts_at)
            ->when($slot->exists, fn ($query) => $query->whereKeyNot($slot->id))
            ->whereHas('teachingClass', fn ($query) => $query->during($class->starts_on->toDateString(), $class->ends_on->toDateString()))->get();
        $students = null;
        foreach ($busy as $other) {
            $same = $other->teachingClass;
            $reason = match (true) {
                $same->id === $class->id => 'This class already has a period',
                $same->teacher_id === $class->teacher_id => 'The teacher has another class',
                $slot->room && $other->room && mb_strtolower($slot->room) === mb_strtolower($other->room) => 'Room '.$slot->room.' is in use',
                $same->session_program_id === $class->session_program_id
                    && ($students ??= $this->students($class)->pluck('registration_id'))->intersect($this->students($same)->pluck('registration_id'))->isNotEmpty() => 'Students of this class have another class',
                default => null,
            };
            if ($reason) $this->fail('starts_at', "{$reason} on ".ClassSlot::DAYS[$slot->weekday].' from '.$other->starts_at.' to '.$other->ends_at.' ('.$this->describe(collect([$same]))[$same->id]->code.').');
        }
    }

    /** Whether another class already teaches the course to the same students in the same period. */
    private function isDuplicate(TeachingClass $class): bool
    {
        return TeachingClass::where($class->only(['session_program_id', 'semester_number', 'course_id']))
            ->when($class->exists, fn ($query) => $query->whereKeyNot($class->id))
            ->when($class->section_id, fn ($query, $section) => $query->where(fn ($query) => $query->whereNull('section_id')->orWhere('section_id', $section)))
            ->during($class->starts_on->toDateString(), $class->ends_on->toDateString())->exists();
    }

    private function checkTeacher(int $teacherId): void
    {
        if (! isset($this->teachers->active()[$teacherId])) $this->fail('teacher_id', 'Select an active employee.');
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

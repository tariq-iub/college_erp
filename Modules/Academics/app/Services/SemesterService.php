<?php

namespace Modules\Academics\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\CourseRegistration;
use Modules\Academics\Models\Section;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Contracts\ExamRecords;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Contracts\TeachingRecords;

/**
 * Starts, promotes, and repeats semesters, and registers their courses.
 *
 * Every change locks the affiliated program first, so changes to one program run one at a time.
 *
 * $selected holds the current semester ID, or zero, keyed by registration ID. It is what the user
 * saw: a selection that has changed since is refused, so sending a form twice cannot promote twice.
 */
class SemesterService
{
    public function __construct(
        private RegistrationRoster $roster,
        private StudentDirectory $students,
        private AuditService $audit,
        private FeeClearance $clearance,
        private RegistrationFinance $finance,
        private TeachingRecords $teaching,
        private ExamRecords $exams,
    ) {}

    /** The number of semesters in a program, including semesters already mapped or reached. */
    public function semesterLimit(SessionProgram $program): int
    {
        return $program->semesterLimit();
    }

    /**
     * Record the first semester of students, which for existing students can be any semester.
     *
     * @param  array<int, int>  $selected
     */
    public function start(int $programId, array $selected, int $number, ?int $sectionId, string $date, int $userId): int
    {
        return DB::transaction(function () use ($programId, $selected, $number, $sectionId, $date, $userId) {
            [$program, $registrations] = $this->cohort($programId, $selected);
            $started = StudentSemester::whereIn('registration_id', $registrations->keys())->pluck('registration_id')->all();
            if ($started) $this->failFor($registrations->only($started), 'already have semester records and cannot be started again.');
            if ($number > $this->semesterLimit($program)) $this->fail('semester_number', 'Select a semester in this program.');
            $this->takePlaces($program, $sectionId, $registrations->keys());
            $this->open($program, $registrations->keys()->map(fn (int $id) => ['registration_id' => $id, 'semester_number' => $number, 'section_id' => $sectionId]), $date, $userId);
            $this->log($program, 'started', $registrations, ['semester' => $number]);

            return $registrations->count();
        });
    }

    /**
     * Move students to their next semester. The final semester is completed instead.
     *
     * Students with unpaid fees are refused or counted in the result, depending on the fee clearance policy.
     *
     * @param  array<int, int>  $selected
     * @return array{promoted: int, completed: int, unpaid: int}
     */
    public function promote(int $programId, array $selected, string $date, int $userId): array
    {
        return DB::transaction(function () use ($programId, $selected, $date, $userId) {
            [$program, $registrations] = $this->cohort($programId, $selected);
            $semesters = $this->currentOf($registrations, $date);
            $fees = collect($this->clearance->check($registrations->keys()->all()));
            $blocked = $fees->where('blocked', true);
            if ($blocked->isNotEmpty()) $this->failFor($registrations->only($blocked->keys()), 'have unpaid fees and need fee clearance from Finance.');
            [$final, $moving] = $semesters->partition('semester_number', '>=', $this->semesterLimit($program));
            $this->close($final, 'completed', $date);
            $this->close($moving, 'promoted', $date);
            $this->open($program, $moving->map(fn (StudentSemester $semester) => ['semester_number' => $semester->semester_number + 1] + $semester->only(['registration_id', 'section_id'])), $date, $userId);
            $unpaid = $fees->where('arrears', '>', 0);
            $this->log($program, 'promoted', $registrations, ['date' => $date, 'unpaid_registration_ids' => $unpaid->keys()->all()]);

            return ['promoted' => $moving->count(), 'completed' => $final->count(), 'unpaid' => $unpaid->count()];
        });
    }

    /** @param  array<int, int>  $selected */
    public function repeat(int $programId, array $selected, string $date, int $userId): int
    {
        return DB::transaction(function () use ($programId, $selected, $date, $userId) {
            [$program, $registrations] = $this->cohort($programId, $selected);
            $semesters = $this->currentOf($registrations, $date);
            $this->close($semesters, 'repeated', $date);
            $this->open($program, $semesters->map->only(['registration_id', 'semester_number', 'section_id']), $date, $userId);
            $this->log($program, 'repeated', $registrations, ['date' => $date]);

            return $semesters->count();
        });
    }

    /** @param  array<int, int>  $selected */
    public function assignSection(int $programId, array $selected, ?int $sectionId): int
    {
        return DB::transaction(function () use ($programId, $selected, $sectionId) {
            [$program, $registrations] = $this->cohort($programId, $selected);
            $semesters = $this->currentOf($registrations);
            $this->takePlaces($program, $sectionId, $registrations->keys());
            StudentSemester::whereKey($semesters->modelKeys())->update(['section_id' => $sectionId]);
            $this->log($program, 'section_assigned', $registrations, ['section_id' => $sectionId]);

            return $semesters->count();
        });
    }

    /**
     * Register one course, or without a course, the mandatory study plan courses of each student's
     * semester. A dropped course is registered again only when it is named.
     *
     * @param  array<int, int>  $selected
     * @return int The number of course registrations added.
     */
    public function registerCourses(int $programId, array $selected, ?int $courseId): int
    {
        return DB::transaction(function () use ($programId, $selected, $courseId) {
            [$program, $registrations] = $this->cohort($programId, $selected);
            $semesters = $this->currentOf($registrations);
            if ($courseId === null) {
                $added = $this->addPlanCourses($program, $semesters);
            } else {
                $course = Course::whereKey($courseId)->where('is_active', true)->first();
                if (! $course) $this->fail('course_id', 'Select an active course.');
                $added = CourseRegistration::whereIn('student_semester_id', $semesters->modelKeys())->where('course_id', $courseId)
                    ->where('status', 'dropped')->update(['status' => 'registered', 'dropped_at' => null]);
                $category = $program->sessionProgramCourses()->where('course_id', $courseId)->value('course_category');
                $added += $this->addCourses($semesters, fn () => [[$course, $category]]);
            }
            if ($added) $this->log($program, 'courses_registered', $registrations, ['course_id' => $courseId, 'added' => $added]);

            return $added;
        });
    }

    public function dropCourse(int $registrationId, int $courseRegistrationId): void
    {
        DB::transaction(function () use ($registrationId, $courseRegistrationId) {
            $program = $this->programOf($registrationId);
            $course = CourseRegistration::registered()->whereKey($courseRegistrationId)
                ->whereHas('semester', fn ($query) => $query->current()->where('registration_id', $registrationId))->first();
            if (! $course) $this->fail('course_id', 'Only a registered course of the current semester can be dropped.');
            if ($this->exams->existFor([$course->id])) $this->fail('course_id', 'This course has exam marks, so it cannot be dropped.');
            $course->update(['status' => 'dropped', 'dropped_at' => now()]);
            $this->audit->log('semester.course_dropped', 'Course dropped.', $program, ['registration_id' => $registrationId, 'course_id' => $course->course_id]);
        });
    }

    /** Undo the student's last start, promotion, repeat, or completion. */
    public function undo(int $registrationId, int $semesterId): void
    {
        DB::transaction(function () use ($registrationId, $semesterId) {
            $program = $this->programOf($registrationId);
            $semesters = StudentSemester::where('registration_id', $registrationId)->latest('id')->limit(2)->get();
            $last = $semesters->first();
            if ($last?->id !== $semesterId) $this->fail('students', 'This record has changed. Reload the page and try again.');
            if ($last->status === 'completed') {
                $reopened = $last;
            } else {
                if ($this->finance->semesterBilled($last->id)) $this->fail('students', 'Finance has billed this semester. Its bill must be reversed in Semester Billing first.');
                if ($this->teaching->existFor($last->courses()->pluck('id')->all())) $this->fail('students', 'This semester has attendance, submissions, or marks, so it cannot be undone.');
                if ($this->exams->existFor($last->courses()->pluck('id')->all())) $this->fail('students', 'This semester has exam marks, so it cannot be undone.');
                $reopened = $semesters->get(1);
                $last->delete();
            }
            $reopened?->update(['status' => 'current', 'ended_on' => null]);
            $this->audit->log('semester.undone', 'Last semester change undone.', $program, ['registration_id' => $registrationId, 'semester' => $last->semester_number, 'current_semester' => $reopened?->semester_number]);
        });
    }

    /** @param  array{name: string, capacity: ?int}  $data */
    public function saveSection(int $programId, ?int $sectionId, array $data): void
    {
        DB::transaction(function () use ($programId, $sectionId, $data) {
            $program = SessionProgram::whereKey($programId)->lockForUpdate()->firstOrFail();
            $section = $sectionId ? Section::where('session_program_id', $programId)->findOrFail($sectionId) : new Section(['session_program_id' => $programId]);
            $filled = $sectionId ? $this->sectionCounts($this->roster->forPrograms([$programId]))[$sectionId] ?? 0 : 0;
            if ($data['capacity'] && $data['capacity'] < $filled) $this->fail('capacity', "This section already has {$filled} students.");
            $section->fill($data)->save();
            $this->audit->log('section.saved', 'Section saved.', $program, ['section_id' => $section->id] + $data);
        });
    }

    public function deleteSection(int $programId, int $sectionId): void
    {
        DB::transaction(function () use ($programId, $sectionId) {
            $program = SessionProgram::whereKey($programId)->lockForUpdate()->firstOrFail();
            $section = Section::where('session_program_id', $programId)->findOrFail($sectionId);
            if ($section->studentSemesters()->exists()) $this->fail('section', 'This section is part of student semester records and cannot be deleted.');
            if ($this->teaching->useSection($sectionId)) $this->fail('section', 'A class is allocated to this section, so it cannot be deleted.');
            $section->delete();
            $this->audit->log('section.deleted', 'Section deleted.', $program, ['section_id' => $sectionId, 'name' => $section->name]);
        });
    }

    /**
     * Students in each section, keyed by section ID. Dropped registrations are not counted.
     *
     * @param  Collection<int, object>  $registrations
     * @return array<int, int>
     */
    public function sectionCounts(Collection $registrations): array
    {
        return StudentSemester::current()->whereNotNull('section_id')
            ->whereIn('registration_id', $registrations->where('status', '!=', 'dropped')->keys())
            ->groupBy('section_id')->selectRaw('section_id, COUNT(*) AS students')->pluck('students', 'section_id')->map(fn ($count) => (int) $count)->all();
    }

    /** @return array{0: SessionProgram, 1: Collection<int, object>} The locked program and selected registrations. */
    private function cohort(int $programId, array $selected): array
    {
        $program = SessionProgram::whereKey($programId)->lockForUpdate()->firstOrFail();
        $registrations = $this->roster->forPrograms([$programId], true)->only(array_keys($selected));
        $current = StudentSemester::current()->whereIn('registration_id', $registrations->keys())->pluck('id', 'registration_id');
        foreach ($selected as $registrationId => $semesterId) {
            if (! $registrations->has($registrationId) || (int) ($current[$registrationId] ?? 0) !== (int) $semesterId) {
                $this->fail('students', 'The selected students have changed. Reload the page and try again.');
            }
        }
        $inactive = $registrations->where('status', '!=', 'active');
        if ($inactive->isNotEmpty()) $this->failFor($inactive, 'do not have an active registration.');

        return [$program, $registrations];
    }

    private function programOf(int $registrationId): SessionProgram
    {
        $registration = $this->roster->find($registrationId);
        abort_unless($registration !== null, 404);

        return SessionProgram::withTrashed()->whereKey($registration->session_program_id)->lockForUpdate()->firstOrFail();
    }

    /** @return Collection<int, StudentSemester> */
    private function currentOf(Collection $registrations, ?string $date = null): Collection
    {
        $semesters = StudentSemester::current()->whereIn('registration_id', $registrations->keys())->orderBy('id')->get();
        $missing = $registrations->except($semesters->pluck('registration_id')->all());
        if ($missing->isNotEmpty()) $this->failFor($missing, 'do not have a current semester.');
        if ($date && ($latest = $semesters->max('started_on')) && $latest->toDateString() > $date) {
            $this->fail('date', 'The date cannot be before the current semester started ('.format_date($latest).').');
        }

        return $semesters;
    }

    private function close(Collection $semesters, string $status, string $date): void
    {
        StudentSemester::whereKey($semesters->modelKeys())->update(['status' => $status, 'ended_on' => $date]);
    }

    /** @param  Collection<int, array<string, mixed>>  $rows */
    private function open(SessionProgram $program, Collection $rows, string $date, int $userId): void
    {
        $semesters = StudentSemester::hydrate([]);
        foreach ($rows as $row) {
            $semesters->push(StudentSemester::create($row + ['started_on' => $date, 'created_by' => $userId]));
        }
        $this->addPlanCourses($program, $semesters);
    }

    private function addPlanCourses(SessionProgram $program, Collection $semesters): int
    {
        $plan = $program->sessionProgramCourses()->where('is_mandatory', true)->whereHas('course', fn ($query) => $query->withoutTrashed())->with('course')->get()->groupBy('semester_number');

        return $this->addCourses($semesters, fn (StudentSemester $semester) => ($plan[$semester->semester_number] ?? collect())->map(fn ($item) => [$item->course, $item->course_category]));
    }

    /**
     * Add courses that a semester does not already have, including as dropped.
     *
     * @param  callable(StudentSemester): iterable<array{0: Course, 1: ?string}>  $coursesFor
     */
    private function addCourses(Collection $semesters, callable $coursesFor): int
    {
        $history = CourseRegistration::join('student_semesters as s', 's.id', '=', 'course_registrations.student_semester_id')
            ->whereIn('s.registration_id', $semesters->pluck('registration_id'))
            ->get(['s.registration_id', 'course_registrations.student_semester_id', 'course_registrations.course_id', 'course_registrations.status'])->groupBy('registration_id');
        $rows = [];
        foreach ($semesters as $semester) {
            $taken = $history[$semester->registration_id] ?? collect();
            foreach ($coursesFor($semester) as [$course, $category]) {
                $earlier = $taken->where('course_id', $course->id);
                if ($earlier->contains('student_semester_id', $semester->id)) continue;
                $rows[] = [
                    'student_semester_id' => $semester->id, 'course_id' => $course->id, 'credit_hours' => $course->credit_hours,
                    'course_category' => $category, 'is_repeat' => $earlier->contains('status', 'registered'), 'status' => 'registered',
                    'created_at' => now(), 'updated_at' => now(),
                ];
            }
        }
        foreach (array_chunk($rows, 200) as $chunk) CourseRegistration::insert($chunk);

        return count($rows);
    }

    /** Check that a section belongs to the program and has room for the students. */
    private function takePlaces(SessionProgram $program, ?int $sectionId, Collection $registrationIds): void
    {
        if ($sectionId === null) return;
        $section = Section::where('session_program_id', $program->id)->find($sectionId);
        if (! $section) $this->fail('section_id', 'Select a section of this program.');
        $others = $this->sectionCounts($this->roster->forPrograms([$program->id])->except($registrationIds->all()))[$sectionId] ?? 0;
        if ($section->capacity && $others + $registrationIds->count() > $section->capacity) {
            $this->fail('section_id', "Section {$section->name} has room for ".max(0, $section->capacity - $others).' more students.');
        }
    }

    private function log(SessionProgram $program, string $event, Collection $registrations, array $properties): void
    {
        $this->audit->log("semester.{$event}", 'Semester records changed.', $program, ['registration_ids' => $registrations->keys()->all()] + $properties);
    }

    /** @param  Collection<int, object>  $registrations */
    private function failFor(Collection $registrations, string $problem): never
    {
        $names = array_column($this->students->names($registrations->pluck('student_id')->all()), 'name');
        $shown = implode(', ', array_slice($names, 0, 5)).(count($names) > 5 ? ' and '.(count($names) - 5).' more' : '');
        $this->fail('students', "These students {$problem} Deselect: {$shown}.");
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

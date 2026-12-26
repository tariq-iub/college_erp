<?php

namespace Modules\ReportsAnalytics\Services;

use App\Contracts\CurrentSemesters;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Contracts\ResultFigures;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\ReportsAnalytics\Support\Report;
use Modules\Teaching\Contracts\AttendanceFigures;

/** Reports built only from what other modules publish. */
class AcademicReports
{
    public function __construct(
        private ProgramCatalog $programs, private RegistrationRoster $registrations, private StudentDirectory $students, private CurrentSemesters $semesters,
        private CourseRoster $courses, private AttendanceFigures $attendance, private ResultFigures $results,
    ) {}

    public function strength(?int $programId): Report
    {
        $programs = $this->programs->offerings()->when($programId, fn ($programs, $id) => $programs->only([$id]));
        $registrations = $this->registrations->forPrograms($programs->keys()->all())->where('status', '!=', 'pending');
        $profiles = $this->students->profiles($registrations->pluck('student_id')->unique()->values()->all());
        $current = $this->semesters->current($registrations->where('status', 'active')->keys()->all());
        $groups = $registrations->groupBy('session_program_id');
        $rows = [];
        foreach ($programs->sortBy([['session', 'desc'], ['program', 'asc']]) as $program) {
            $all = $groups->get($program->id, collect());
            if ($all->isEmpty() && ! $program->is_open) continue;
            $active = $all->where('status', 'active');
            $genders = $active->countBy(fn ($registration) => $profiles[$registration->student_id]->gender ?? 'Other');
            $semesters = $active->map(fn ($registration) => $current[$registration->id]->number ?? null)->filter()->countBy()->sortKeys()->map(fn ($count, $number) => "Semester {$number}: {$count}")->join(', ');
            $rows[] = [$program->program, $program->session, $program->university, $program->allowed_seats ?: null, $active->count(), $genders['Male'] ?? 0, $genders['Female'] ?? 0, $active->count() - ($genders['Male'] ?? 0) - ($genders['Female'] ?? 0), $all->where('status', 'completed')->count(), $all->whereNotIn('status', ['active', 'completed'])->count(), $semesters ?: '—'];
        }
        $total = fn (int $column) => array_sum(array_column($rows, $column));

        return new Report('Enrollment and Strength', 'Male, female, and semester counts are of active students.', ['Program', 'Session', 'University', 'Seats', 'Active', 'Male', 'Female', 'Other', 'Completed', 'Left', 'Active by Semester'], $rows,
            $rows ? ['Total', null, null, $total(3), $total(4), $total(5), $total(6), $total(7), $total(8), $total(9), null] : null);
    }

    public function registrationReturn(int $programId): Report
    {
        $program = $this->programs->offerings()->get($programId);
        $registrations = $this->registrations->forPrograms([$programId])->where('status', 'active')->sortBy('college_roll_number');
        $profiles = $this->students->profiles($registrations->pluck('student_id')->all());
        $rows = $registrations->values()->map(function ($registration, $index) use ($profiles) {
            $student = $profiles[$registration->student_id] ?? null;

            return [$index + 1, $registration->college_roll_number, $registration->registration_no, $student?->name, $student?->father_name, $student?->cnic, $student?->date_of_birth, $student?->gender, $student?->domicile, $student?->contact_no];
        })->all();

        return new Report('University Registration Return', trim("{$program?->program} {$program?->session}".($program?->university ? ", {$program->university}" : '')).'. Active students only.', ['No.', 'Roll Number', 'Registration Number', 'Name', 'Father Name', 'CNIC', 'Date of Birth', 'Gender', 'Domicile', 'Contact'], $rows);
    }

    public function attendance(int $programId, int $below): Report
    {
        $registrations = $this->registrations->forPrograms([$programId])->where('status', 'active');
        $current = $this->semesters->current($registrations->keys()->all());
        $courses = array_filter($this->courses->registeredCourses($registrations->keys()->all()), fn ($course) => $course->semester_number === ($current[$course->registration_id]->number ?? null));
        $figures = $this->attendance->forCourseRegistrations(array_keys($courses));
        $titles = $this->courses->courses(array_values(array_unique(array_column($courses, 'course_id'))));
        $names = $this->students->profiles($registrations->pluck('student_id')->all());
        $rows = [];
        foreach ($courses as $id => $course) {
            $figure = $figures[$id] ?? null;
            if (! $figure || $figure->percent === null || $figure->percent >= $below) continue;
            $registration = $registrations[$course->registration_id];
            $rows[] = [$registration->college_roll_number, $names[$registration->student_id]->name ?? null, $names[$registration->student_id]->contact_no ?? null, $course->semester_number, $titles[$course->course_id]->code.' '.$titles[$course->course_id]->title, $figure->held, $figure->attended, $figure->percent];
        }
        usort($rows, fn ($a, $b) => [$a[0], $a[4]] <=> [$b[0], $b[4]]);

        return new Report('Attendance Shortage', "Active students below {$below}% in a course of their current semester.", ['Roll Number', 'Name', 'Contact', 'Semester', 'Course', 'Lectures Held', 'Attended', 'Attendance %'], $rows);
    }

    public function results(?int $programId): Report
    {
        $programs = $this->programs->offerings();
        $rows = array_map(fn ($exam) => [$exam->result_date, $exam->title, $exam->kind, trim(($programs->get($exam->session_program_id)?->program ?? '').' '.($programs->get($exam->session_program_id)?->session ?? '')), $exam->semester_number, $exam->students, $exam->passed, $exam->students - $exam->passed, $exam->students ? round($exam->passed / $exam->students * 100, 1) : null, $exam->average, $exam->absences], $this->results->published($programId));

        return new Report('Exam Results', 'Published exams. A student passes when every paper taken in the exam is passed.', ['Result Date', 'Exam', 'Type', 'Program', 'Semester', 'Students', 'Passed', 'Not Passed', 'Pass %', 'Average Marks %', 'Absences'], $rows);
    }
}

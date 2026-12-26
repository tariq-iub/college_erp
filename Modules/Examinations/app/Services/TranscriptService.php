<?php

namespace Modules\Examinations\Services;

use Illuminate\Support\Collection;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Models\ExamResult;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

/**
 * Transcripts, built from published results only.
 *
 * The last published result of a course registration counts, so a supply result replaces the one before
 * it. A repeated course counts once in the CGPA, by the repeat rule of the student's latest grade scheme.
 */
class TranscriptService
{
    public const STATUSES = ['pass' => 'Pass', 'supply' => 'Supply', 'fail' => 'Fail', 'pending' => 'Results Awaited'];

    public function __construct(
        private CourseRoster $courses,
        private ProgramCatalog $programs,
        private StudentDirectory $students,
        private RegistrationRoster $registrations,
    ) {}

    public function find(int $registrationId): object
    {
        $registration = $this->registrations->find($registrationId) ?? abort(404);

        return $this->build(collect([$registration->id => $registration]))[$registration->id];
    }

    /** @return array<int, object> Transcripts of the student with this user account, newest registration first. */
    public function forUser(int $userId): array
    {
        $student = $this->students->idForUser($userId);

        return $student ? array_reverse($this->build($this->registrations->forStudent($student)), true) : [];
    }

    /**
     * @param  Collection<int, object>  $registrations  Keyed by registration ID, as published by FinanceAccounting.
     * @return array<int, object{registration: object, student: ?object, program: ?object, semesters: array<int, object>, cgpa: ?float, credits: int, outstanding: array<int, object>, published_on: ?\Carbon\CarbonInterface}>
     */
    public function build(Collection $registrations): array
    {
        $attempts = collect($this->courses->registeredCourses($registrations->keys()->all()));
        $names = $this->courses->courses($attempts->pluck('course_id')->unique()->all());
        $results = ExamResult::published()->with('paper.exam.scheme')->whereIn('exam_results.course_registration_id', $attempts->keys())->get()->groupBy('course_registration_id');
        $students = $this->students->names($registrations->pluck('student_id')->unique()->all());
        $programs = $this->programs->offerings();
        $attempts = $attempts->groupBy('registration_id');

        return $registrations->map(function ($registration) use ($attempts, $names, $results, $students, $programs) {
            $courses = ($attempts[$registration->id] ?? collect())->map(fn ($attempt) => (object) [
                'id' => $attempt->id, 'course_id' => $attempt->course_id, 'code' => $names[$attempt->course_id]->code, 'title' => $names[$attempt->course_id]->title,
                'credits' => $attempt->credit_hours, 'semester_id' => $attempt->student_semester_id, 'semester' => $attempt->semester_number,
                'results' => $results[$attempt->id] ?? collect(), 'result' => ($results[$attempt->id] ?? collect())->last(),
            ]);
            $exams = $courses->pluck('results')->flatten(1)->pluck('paper.exam')->unique('id')->sortBy([['starts_on', 'asc'], ['id', 'asc']]);
            $rule = $exams->last()?->scheme->repeat_rule;
            $counted = [];
            $semesters = [];
            foreach ($courses->sortBy('semester_id')->groupBy('semester_id') as $id => $items) {
                $graded = $items->filter->result;
                foreach ($graded as $item) {
                    $earlier = $counted[$item->course_id] ?? null;
                    if (! $earlier || $rule === 'latest' || $item->result->grade_points >= $earlier->result->grade_points) $counted[$item->course_id] = $item;
                }
                $semesters[] = (object) [
                    'id' => $id, 'number' => $items->first()->semester, 'courses' => $items->sortBy('code')->values(),
                    'credits' => $items->sum('credits'), 'gpa' => $this->average($graded), 'cgpa' => $graded->isEmpty() ? null : $this->average(collect($counted)),
                    'status' => $this->status($items, $graded),
                ];
            }
            $passed = $courses->filter(fn ($item) => $item->result?->is_passing)->pluck('course_id')->flip();

            return (object) [
                'registration' => $registration, 'student' => $students[$registration->student_id] ?? null, 'program' => $programs->get($registration->session_program_id),
                'semesters' => $semesters, 'cgpa' => $this->average(collect($counted)),
                'credits' => collect($counted)->filter(fn ($item) => $item->result->is_passing)->sum('credits'),
                'outstanding' => $courses->filter(fn ($item) => $item->result && ! isset($passed[$item->course_id]))->keyBy('course_id')->values()->all(),
                'published_on' => $exams->max('result_date'),
            ];
        })->all();
    }

    /** Grade point average weighted by credit hours. Courses without credits do not count. */
    private function average(Collection $items): ?float
    {
        $credits = $items->sum('credits');

        return $credits > 0 ? round($items->sum(fn ($item) => $item->credits * $item->result->grade_points) / $credits, 2) : null;
    }

    private function status(Collection $items, Collection $graded): string
    {
        if ($graded->count() < $items->count()) return 'pending';
        $failed = $graded->filter(fn ($item) => ! $item->result->is_passing)->count();
        if ($failed === 0) return 'pass';
        $limit = $graded->sortBy('result.paper.exam.starts_on')->last()->result->paper->exam->scheme->max_supply_courses;

        return $limit === null || $failed <= $limit ? 'supply' : 'fail';
    }
}

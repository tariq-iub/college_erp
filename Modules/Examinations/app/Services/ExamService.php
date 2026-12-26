<?php

namespace Modules\Examinations\Services;

use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Models\ExamPaper;
use Modules\Examinations\Models\ExamResult;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Contracts\CourseworkMarks;

/**
 * Exams, their papers and candidates, marks, and publishing.
 *
 * Every change locks the exam first. Published results cannot change until they are withdrawn.
 */
class ExamService
{
    /** Registrations with any other status, such as frozen, do not sit exams. */
    private const CANDIDATE_STATUSES = ['active', 'completed'];

    public function __construct(
        private CourseRoster $courses,
        private ProgramCatalog $programs,
        private RegistrationRoster $registrations,
        private StudentDirectory $students,
        private CourseworkMarks $coursework,
        private FeeClearance $clearance,
        private AuditService $audit,
    ) {}

    /** @param  array<string, mixed>  $data  The exam, with sessional_total and final_total for its papers. */
    public function create(array $data, int $userId): Exam
    {
        if ($data['semester_number'] > $this->programs->semesterCount($data['session_program_id'])) $this->fail('semester_number', 'Select a semester in this program.');

        return DB::transaction(function () use ($data, $userId) {
            $exam = Exam::create($data + ['created_by' => $userId]);
            foreach ($this->courses->semesterCourses($exam->session_program_id, $exam->semester_number) as $course) {
                $exam->papers()->create(['course_id' => $course->id] + $this->totals($exam, $course->id, $data));
            }
            if ($exam->kind === 'supply') {
                // Only courses that someone has failed need a supply paper.
                foreach ($this->candidates($exam) as $paperId => $candidates) if ($candidates->isEmpty()) ExamPaper::whereKey($paperId)->delete();
                if (! $exam->papers()->exists()) $this->fail('semester_number', 'No student needs a supply exam in this semester. Publish the regular results first.');
            } elseif (! $exam->papers()->exists()) {
                $this->fail('semester_number', 'This semester has no courses. Add them to the study plan or register them for students first.');
            }
            $this->audit->log('exam.created', 'Exam created.', $exam, $exam->only(['title', 'kind', 'session_program_id', 'semester_number']));

            return $exam;
        });
    }

    /**
     * Save the details and date sheet of an exam.
     *
     * @param  array<string, mixed>  $data
     * @param  array<int, array<string, mixed>>  $papers  Keyed by paper ID.
     */
    public function update(int $examId, array $data, array $papers): void
    {
        DB::transaction(function () use ($examId, $data, $papers) {
            $exam = $this->locked($examId);
            $exam->update($data);
            $names = $this->courseNames($exam);
            foreach ($exam->papers as $paper) {
                $row = $papers[$paper->id] ?? $this->fail('papers', 'The papers have changed. Reload the page and try again.');
                $code = $names[$paper->course_id]->code;
                $date = $row['held_on'] ?? null;
                if ($date && ($date < $data['starts_on'] || $date > $data['ends_on'])) $this->fail("papers.{$paper->id}.held_on", "The date of {$code} must be within the exam dates.");
                if ($row['sessional_total'] < $paper->results()->max('sessional_marks') || $row['final_total'] < $paper->results()->max('final_marks')) $this->fail("papers.{$paper->id}.final_total", "Marks above this total are already entered for {$code}.");
                foreach ($papers as $otherId => $other) {
                    if ($otherId < $paper->id && $date && $date === ($other['held_on'] ?? null) && $row['starts_at'] < $other['ends_at'] && $row['ends_at'] > $other['starts_at']) {
                        $this->fail("papers.{$paper->id}.starts_at", "{$code} is at the same time as another paper.");
                    }
                }
                $paper->update($row);
            }
        });
    }

    public function addPaper(int $examId, int $courseId): void
    {
        DB::transaction(function () use ($examId, $courseId) {
            $exam = $this->locked($examId);
            if (! isset($this->missingCourses($exam)[$courseId])) $this->fail('course_id', 'Select a course of this semester that is not in the exam.');
            $exam->papers()->create(['course_id' => $courseId] + $this->totals($exam, $courseId, ['sessional_total' => $exam->papers->first()->sessional_total ?? 40, 'final_total' => $exam->papers->first()->final_total ?? 60]));
        });
    }

    /** @return array<int, object> Courses of the semester without a paper, keyed by course ID. */
    public function missingCourses(Exam $exam): array
    {
        return array_diff_key($this->courses->semesterCourses($exam->session_program_id, $exam->semester_number), $exam->papers->keyBy('course_id')->all());
    }

    public function removePaper(int $examId, int $paperId): void
    {
        DB::transaction(function () use ($examId, $paperId) {
            $paper = $this->locked($examId)->papers()->findOrFail($paperId);
            if ($paper->results()->exists()) $this->fail('papers', 'This paper has marks, so it cannot be removed.');
            $paper->delete();
        });
    }

    public function delete(int $examId): void
    {
        DB::transaction(function () use ($examId) {
            $exam = $this->locked($examId);
            if ($exam->results()->exists()) $this->fail('exam', 'This exam has marks, so it cannot be deleted.');
            $this->audit->log('exam.deleted', 'Exam deleted.', $exam, $exam->only(['title', 'kind', 'session_program_id', 'semester_number']));
            $exam->delete();
        });
    }

    /**
     * Students of each paper, by roll number, keyed by paper ID and then course registration ID.
     *
     * A regular exam takes each student's latest attempt at the course that began by the first exam day.
     * A supply exam takes the attempts whose latest published result is a fail. Students with marks in
     * this exam always stay in it, and a published exam has only them.
     *
     * @return Collection<int, Collection<int, object>>
     */
    public function candidates(Exam $exam): Collection
    {
        $exam->load('papers');
        $papers = $exam->papers->keyBy('course_id');
        $registrations = $this->registrations->forPrograms([$exam->session_program_id]);
        $attempts = collect($this->courses->registeredCourses($registrations->keys()->all()))->whereIn('course_id', $papers->keys());
        $entered = $exam->results()->pluck('exam_results.course_registration_id')->flip();

        if (! $exam->published_at) {
            $before = $this->previousResults($attempts->keys()->all());
            $elsewhere = ExamResult::whereIn('course_registration_id', $attempts->keys())
                ->whereHas('paper', fn ($query) => $query->where('exam_id', '!=', $exam->id)->whereHas('exam', fn ($query) => $query->when($exam->kind === 'supply', fn ($query) => $query->whereNull('published_at'))))
                ->pluck('course_registration_id')->flip();
            $latest = $attempts->filter(fn ($attempt) => $attempt->started_on <= $exam->starts_on->toDateString())
                ->sortBy('id')->keyBy(fn ($attempt) => $attempt->registration_id.'-'.$attempt->course_id)->keyBy('id')
                ->filter(fn ($attempt) => $attempt->semester_number === $exam->semester_number
                    && in_array($registrations[$attempt->registration_id]->status, self::CANDIDATE_STATUSES, true)
                    && ! isset($elsewhere[$attempt->id])
                    && ($exam->kind === 'regular' || ($before[$attempt->id] ?? null)?->is_passing === false));
        }
        $chosen = $attempts->filter(fn ($attempt) => isset($entered[$attempt->id]) || isset($latest[$attempt->id]));
        $names = $this->students->names($registrations->only($chosen->pluck('registration_id')->unique()->all())->pluck('student_id')->all());

        $candidates = $chosen->map(function ($attempt) use ($registrations, $names) {
            $registration = $registrations[$attempt->registration_id];

            return (object) [
                'id' => $attempt->id, 'registration_id' => $attempt->registration_id, 'course_id' => $attempt->course_id,
                'name' => $names[$registration->student_id]->name ?? 'Student', 'father_name' => $names[$registration->student_id]->father_name ?? null,
                'college_roll_number' => $registration->college_roll_number, 'roll_no' => $registration->roll_no, 'registration_no' => $registration->registration_no,
            ];
        })->sortBy([['college_roll_number', 'asc'], ['name', 'asc']])->groupBy('course_id');

        return $papers->mapWithKeys(fn (ExamPaper $paper) => [$paper->id => ($candidates[$paper->course_id] ?? collect())->keyBy('id')]);
    }

    /**
     * Sessional marks that supply candidates bring from their earlier exam, keyed by course registration ID.
     *
     * @return array<int, float>
     */
    public function carriedMarks(Exam $exam, ExamPaper $paper, Collection $candidates): array
    {
        if ($exam->kind !== 'supply') return [];

        return $this->previousResults($candidates->keys()->all())->load('paper')
            ->filter(fn (ExamResult $result) => $result->paper->sessional_total === $paper->sessional_total && $result->sessional_marks !== null)
            ->toBase()->map(fn (ExamResult $result) => $result->sessional_marks)->all();
    }

    /** @param  array<int, array{sessional_marks: ?float, final_marks: ?float, is_absent: bool}>  $rows  Keyed by course registration ID. */
    public function saveMarks(int $examId, int $paperId, array $rows, int $userId): void
    {
        DB::transaction(function () use ($examId, $paperId, $rows, $userId) {
            $exam = $this->locked($examId);
            $paper = $exam->papers()->findOrFail($paperId);
            $this->apply($paper, $this->candidates($exam)[$paperId], $rows, $userId);
        });
    }

    /**
     * Save the marks of several papers together, or none of them.
     *
     * @param  callable(Exam, Collection): array<int, array<int, array{sessional_marks: ?float, final_marks: ?float, is_absent: bool}>>  $read  Returns rows keyed by paper ID.
     */
    public function importMarks(int $examId, callable $read, int $userId): int
    {
        return DB::transaction(function () use ($examId, $read, $userId) {
            $exam = $this->locked($examId);
            $candidates = $this->candidates($exam);
            $count = 0;
            foreach ($read($exam, $candidates) as $paperId => $rows) {
                $this->apply($exam->papers->find($paperId), $candidates[$paperId], $rows, $userId);
                $count += count($rows);
            }

            return $count;
        });
    }

    /** Fill blank sessional marks from the released coursework marks of the students' classes. */
    public function fillSessional(int $examId, int $paperId, int $userId): int
    {
        return DB::transaction(function () use ($examId, $paperId, $userId) {
            $exam = $this->locked($examId);
            $paper = $exam->papers()->findOrFail($paperId);
            $candidates = $this->candidates($exam)[$paperId];
            $existing = $paper->results()->get()->keyBy('course_registration_id');
            $rows = [];
            foreach ($this->coursework->percentages($exam->session_program_id, $exam->semester_number, $paper->course_id) as $id => $percentage) {
                $result = $existing[$id] ?? null;
                if (! isset($candidates[$id]) || $result?->sessional_marks !== null) continue;
                $rows[$id] = ['sessional_marks' => round($percentage * $paper->sessional_total / 100, 2), 'final_marks' => $result?->final_marks, 'is_absent' => (bool) $result?->is_absent];
            }
            $this->apply($paper, $candidates, $rows, $userId);

            return count($rows);
        });
    }

    public function releaseSlips(int $examId, bool $release): void
    {
        DB::transaction(function () use ($examId, $release) {
            $exam = $this->locked($examId);
            if ($release) {
                $candidates = $this->candidates($exam);
                $undated = $exam->papers->filter(fn (ExamPaper $paper) => $candidates[$paper->id]->isNotEmpty() && ! $paper->held_on);
                if ($candidates->every->isEmpty()) $this->fail('exam', 'This exam has no students yet.');
                if ($undated->isNotEmpty()) $this->fail('exam', 'Set the date and time of every paper first: '.$this->codes($exam, $undated).'.');
            }
            $exam->update(['slips_released_at' => $release ? now() : null]);
            $this->audit->log($release ? 'exam.slips_released' : 'exam.slips_withdrawn', $release ? 'Roll number slips released.' : 'Roll number slips withdrawn.', $exam);
        });
    }

    /**
     * Roll number slips, keyed by registration ID. Slips are held while Finance blocks a student for unpaid fees.
     *
     * @return Collection<int, object{student: object, papers: Collection<int, ExamPaper>, held: bool}>
     */
    public function slips(Exam $exam, ?int $registrationId = null): Collection
    {
        $candidates = $this->candidates($exam);
        $slips = collect();
        foreach ($exam->papers as $paper) {
            foreach ($candidates[$paper->id] as $candidate) {
                if ($registrationId && $candidate->registration_id !== $registrationId) continue;
                $slips[$candidate->registration_id] ??= (object) ['student' => $candidate, 'papers' => collect(), 'held' => false];
                $slips[$candidate->registration_id]->papers->push($paper);
            }
        }
        foreach ($this->clearance->check($slips->keys()->all()) as $id => $fees) if (isset($slips[$id])) $slips[$id]->held = $fees->blocked;

        return $slips->sortBy(fn ($slip) => [$slip->student->college_roll_number, $slip->student->name]);
    }

    /** Work out every grade and lock the results. */
    public function publish(int $examId, string $date, int $userId): int
    {
        return DB::transaction(function () use ($examId, $date, $userId) {
            $exam = $this->locked($examId);
            if ($date < $exam->starts_on->toDateString()) $this->fail('result_date', 'The result date cannot be before the exam starts.');
            $candidates = $this->candidates($exam);
            $scheme = $exam->scheme()->lockForUpdate()->with(['bands' => fn ($query) => $query->lockForUpdate()])->first();
            $results = $exam->results()->get()->groupBy('paper_id');
            $rows = [];
            foreach ($exam->papers as $paper) {
                $entered = collect($results[$paper->id] ?? [])->keyBy('course_registration_id')->only($candidates[$paper->id]->keys()->all());
                $missing = $candidates[$paper->id]->reject(fn ($candidate) => ($result = $entered[$candidate->id] ?? null)
                    && ($result->is_absent || ($result->final_marks !== null && ($result->sessional_marks !== null || $paper->sessional_total == 0))));
                if ($missing->isNotEmpty()) $this->fail('exam', $this->codes($exam, collect([$paper])).' has '.$missing->count().' '.Str::plural('student', $missing->count()).' without complete marks, such as '.$missing->first()->name.'. Enter their marks or mark them absent.');
                foreach ($entered as $result) {
                    $percentage = round(($result->sessional_marks + $result->final_marks) * 100 / ($paper->sessional_total + $paper->final_total), 2);
                    $band = $scheme->grade($percentage, round($result->final_marks * 100 / $paper->final_total, 2), $result->is_absent);
                    $result->fill(['percentage' => $percentage, 'grade' => $band->grade, 'grade_points' => $band->grade_points, 'is_passing' => $band->is_passing]);
                    $rows[] = array_intersect_key($result->getAttributes(), array_flip(['id', ...$result->getFillable()]));
                }
            }
            if ($rows === []) $this->fail('exam', 'This exam has no results to publish.');
            foreach (array_chunk($rows, 200) as $chunk) ExamResult::upsert($chunk, ['id'], ['percentage', 'grade', 'grade_points', 'is_passing']);
            $exam->update(['published_at' => now(), 'published_by' => $userId, 'result_date' => $date]);
            $this->audit->log('exam.published', 'Exam results published.', $exam, ['title' => $exam->title, 'results' => count($rows)]);

            return count($rows);
        });
    }

    /** Hide published results so that they can be corrected. */
    public function withdraw(int $examId, string $reason): void
    {
        DB::transaction(function () use ($examId, $reason) {
            $exam = Exam::whereKey($examId)->lockForUpdate()->firstOrFail();
            if (! $exam->published_at) $this->fail('exam', 'These results are not published.');
            $ids = $exam->results()->pluck('exam_results.course_registration_id');
            $later = Exam::where('kind', 'supply')->where('id', '>', $exam->id)->whereHas('results', fn ($query) => $query->whereIn('course_registration_id', $ids))->first();
            if ($later) $this->fail('exam', 'These results are used by '.$later->title.', which already has marks.');
            ExamResult::whereIn('paper_id', $exam->papers()->pluck('id'))->update(['percentage' => null, 'grade' => null, 'grade_points' => null, 'is_passing' => null]);
            $exam->update(['published_at' => null, 'published_by' => null, 'result_date' => null]);
            $this->audit->log('exam.withdrawn', 'Exam results withdrawn.', $exam, ['title' => $exam->title, 'reason' => $reason]);
        });
    }

    /** @return array<int, object{id: int, code: string, title: string}> Keyed by course ID. */
    public function courseNames(Exam $exam): array
    {
        return $this->courses->courses($exam->papers->pluck('course_id')->all());
    }

    private function locked(int $examId): Exam
    {
        $exam = Exam::whereKey($examId)->lockForUpdate()->firstOrFail();
        if ($exam->published_at) $this->fail('exam', 'The results of this exam are published, so it is locked. Withdraw the results to change it.');

        return $exam->load('papers');
    }

    private function apply(ExamPaper $paper, Collection $candidates, array $rows, int $userId): void
    {
        if (array_diff_key($rows, $candidates->all())) $this->fail('rows', 'The students of this paper have changed. Reload the page and try again.');
        $existing = $paper->results()->get()->keyBy('course_registration_id');
        $changes = [];
        foreach ($rows as $id => $row) {
            $row = ['sessional_marks' => $row['sessional_marks'], 'final_marks' => $row['is_absent'] ? null : $row['final_marks'], 'is_absent' => $row['is_absent']];
            foreach (['sessional' => $paper->sessional_total, 'final' => $paper->final_total] as $part => $total) {
                if ($row["{$part}_marks"] > $total) $this->fail("rows.$id.{$part}_marks", $candidates[$id]->name.' has more than '.$total." {$part} marks.");
            }
            $result = $existing[$id] ?? new ExamResult(['paper_id' => $paper->id, 'course_registration_id' => $id, 'registration_id' => $candidates[$id]->registration_id]);
            $old = $result->only(array_keys($row));
            if ($row === $old) continue;
            $empty = $row === ['sessional_marks' => null, 'final_marks' => null, 'is_absent' => false];
            if ($empty && ! $result->exists) continue;
            $changes[$id] = ['old' => $result->exists ? $old : null, 'new' => $row];
            $empty ? $result->delete() : $result->fill($row + ['entered_by' => $userId])->save();
        }
        if ($changes) $this->audit->log('exam.marks_saved', 'Exam marks saved.', $paper->exam, ['paper_id' => $paper->id, 'marks' => $changes]);
    }

    /** @return EloquentCollection<int, ExamResult> The latest published result of each course registration. */
    private function previousResults(array $courseRegistrationIds): EloquentCollection
    {
        return ExamResult::published()->whereIn('exam_results.course_registration_id', $courseRegistrationIds)->get()->keyBy('course_registration_id');
    }

    /** A supply paper keeps the totals of the last published paper, so that sessional marks carry over. */
    private function totals(Exam $exam, int $courseId, array $defaults): array
    {
        $previous = $exam->kind === 'supply'
            ? ExamPaper::where('course_id', $courseId)->whereHas('exam', fn ($query) => $query->whereNotNull('published_at')->where($exam->only(['session_program_id', 'semester_number'])))->latest('id')->first()
            : null;

        return $previous?->only(['sessional_total', 'final_total']) ?? array_intersect_key($defaults, array_flip(['sessional_total', 'final_total']));
    }

    private function codes(Exam $exam, Collection $papers): string
    {
        $names = $this->courseNames($exam);

        return $papers->map(fn (ExamPaper $paper) => $names[$paper->course_id]->code)->join(', ');
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

<?php

namespace Modules\Teaching\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Models\ClassAssessment;
use Modules\Teaching\Models\ClassSubmission;

/** Quizzes, assignments, and midterms: setting them, student work, and marks. */
class AssessmentService
{
    /** Allows for the time an answer sheet needs to reach the server. */
    private const GRACE_SECONDS = 60;

    public function __construct(private ClassService $classes, private ClassFiles $files, private AuditService $audit) {}

    public function save(int $classId, ?int $assessmentId, array $data, ?UploadedFile $file, int $userId): ClassAssessment
    {
        return $this->files->store($file, fn (array $stored) => DB::transaction(function () use ($classId, $assessmentId, $data, $stored, $userId) {
            $class = $this->classes->lockOpen($classId);
            $assessment = $assessmentId ? $class->assessments()->findOrFail($assessmentId) : new ClassAssessment(['class_id' => $classId, 'created_by' => $userId]);
            if ($assessmentId) {
                if ($assessment->submissions()->exists()) {
                    if ($data['mode'] !== $assessment->mode) $this->fail('mode', 'The method cannot change after work or marks are recorded.');
                    if ($data['mode'] === 'online' && (int) $data['duration_minutes'] !== $assessment->duration_minutes) $this->fail('duration_minutes', 'The duration cannot change after a student has started.');
                    if ($data['mode'] !== 'online' && $assessment->submissions()->max('marks') > $data['total_marks']) $this->fail('total_marks', 'Marks above this total are already entered.');
                }
                if ($data['mode'] !== 'online' && $assessment->questions()->exists()) $this->fail('mode', 'Remove the questions before changing the method.');
            }
            // The total of an online quiz is the sum of its questions.
            if ($data['mode'] === 'online') $data['total_marks'] = $assessmentId ? (float) $assessment->questions()->sum('marks') : 0;
            if ($stored) $this->files->deleteLater($assessment->file_path);
            $assessment->fill($data + $stored)->save();

            return $assessment;
        }));
    }

    public function delete(int $classId, int $assessmentId): void
    {
        DB::transaction(function () use ($classId, $assessmentId) {
            $assessment = $this->locked($classId, $assessmentId);
            if ($assessment->submissions()->exists()) $this->fail('assessment', 'This assessment has student work or marks, so it cannot be deleted.');
            $this->files->deleteLater($assessment->file_path);
            $assessment->delete();
            $this->audit->log('assessment.deleted', 'Assessment deleted.', $assessment, ['title' => $assessment->title]);
        });
    }

    public function publish(int $classId, int $assessmentId, bool $publish): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $publish) {
            $assessment = $this->locked($classId, $assessmentId);
            if ($publish && $assessment->mode === 'online' && ! $assessment->questions()->exists()) $this->fail('assessment', 'Add at least one question before publishing this quiz.');
            if (! $publish && $assessment->submissions()->exists()) $this->fail('assessment', 'This assessment has student work or marks, so it cannot be hidden.');
            $assessment->update(['published_at' => $publish ? now() : null]);
        });
    }

    public function release(int $classId, int $assessmentId, bool $release): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $release) {
            $assessment = $this->locked($classId, $assessmentId);
            // Released quizzes show their answers, so nobody may still be able to take them.
            if ($release && $assessment->mode === 'online' && $assessment->due_at->copy()->addSeconds(self::GRACE_SECONDS)->isFuture()) $this->fail('assessment', 'Release the marks after the quiz closes.');
            $assessment->update(['marks_released_at' => $release ? now() : null] + ($release && ! $assessment->published_at ? ['published_at' => now()] : []));
            $this->audit->log($release ? 'marks.released' : 'marks.withdrawn', $release ? 'Marks released to students.' : 'Marks hidden from students.', $assessment);
        });
    }

    /** @param  array{question: string, options: array<int, string>, answer: int, marks: float}  $data */
    public function addQuestion(int $classId, int $assessmentId, array $data): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $data) {
            $assessment = $this->lockedForQuestions($classId, $assessmentId);
            if ($assessment->total_marks + $data['marks'] > 1000) $this->fail('marks', 'A quiz can have up to 1,000 marks.');
            $assessment->questions()->create($data);
            $assessment->update(['total_marks' => $assessment->questions()->sum('marks')]);
        });
    }

    public function removeQuestion(int $classId, int $assessmentId, int $questionId): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $questionId) {
            $assessment = $this->lockedForQuestions($classId, $assessmentId);
            $assessment->questions()->findOrFail($questionId)->delete();
            if ($assessment->published_at && ! $assessment->questions()->exists()) $this->fail('assessment', 'A published quiz needs at least one question. Hide it first.');
            $assessment->update(['total_marks' => $assessment->questions()->sum('marks')]);
        });
    }

    /**
     * Save marks. Marks of a submitted online quiz are calculated, so they are left as they are.
     *
     * @param  array<int, array{marks?: ?string, is_absent?: bool, remarks?: ?string}>  $rows  Keyed by course registration ID.
     */
    public function saveMarks(int $classId, int $assessmentId, array $rows, int $userId): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $rows, $userId) {
            $assessment = $this->locked($classId, $assessmentId);
            if (array_diff_key($rows, $this->classes->students($assessment->teachingClass)->all())) $this->fail('marks', 'The students of this class have changed. Reload the page and try again.');
            $existing = $assessment->submissions()->get()->keyBy('course_registration_id');
            $changes = [];
            foreach ($rows as $id => $row) {
                $submission = $existing[$id] ?? new ClassSubmission(['assessment_id' => $assessmentId, 'course_registration_id' => $id]);
                if ($assessment->mode === 'online' && $submission->started_at) continue;
                $absent = (bool) ($row['is_absent'] ?? false);
                $marks = $absent || ! isset($row['marks']) ? null : (float) $row['marks'];
                if ($marks !== null && $marks > $assessment->total_marks) $this->fail("rows.$id.marks", 'Marks cannot be more than '.$assessment->total_marks.'.');
                if ($absent && $submission->submitted_at) $this->fail("rows.$id.marks", 'A student who submitted work cannot be marked absent.');
                $submission->fill(['marks' => $marks, 'is_absent' => $absent, 'remarks' => $row['remarks'] ?? null]);
                if (! $submission->exists && $marks === null && ! $absent && $submission->remarks === null) continue;
                if (! $submission->isDirty()) continue;
                $changes[$id] = ['old' => $submission->getOriginal('marks'), 'new' => $absent ? 'absent' : $marks];
                $submission->fill(['marked_by' => $userId])->save();
            }
            if ($changes) $this->audit->log('marks.saved', 'Marks saved.', $assessment, ['marks' => $changes]);
        });
    }

    /** Remove a quiz attempt, so that the student can take the quiz again. */
    public function resetAttempt(int $classId, int $assessmentId, int $submissionId): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $submissionId) {
            $assessment = $this->locked($classId, $assessmentId);
            abort_unless($assessment->mode === 'online', 404);
            $submission = $assessment->submissions()->findOrFail($submissionId);
            $this->audit->log('quiz.attempt_reset', 'Quiz attempt reset.', $assessment, $submission->only(['course_registration_id', 'marks', 'answers']) + ['started_at' => $submission->started_at?->toDateTimeString()]);
            $submission->delete();
        });
    }

    /** Submit or replace assignment work. */
    public function submitWork(int $classId, int $assessmentId, int $courseRegistrationId, ?string $response, ?UploadedFile $file): void
    {
        $this->files->store($file, fn (array $stored) => DB::transaction(function () use ($classId, $assessmentId, $courseRegistrationId, $response, $stored) {
            $assessment = $this->locked($classId, $assessmentId);
            abort_unless($assessment->mode === 'upload' && $assessment->published_at, 404);
            if (! $assessment->isOpen()) $this->fail('file', 'Submissions are not open.');
            $submission = $assessment->submissions()->firstOrNew(['course_registration_id' => $courseRegistrationId]);
            if ($submission->marks !== null || $submission->is_absent || $assessment->marks_released_at) $this->fail('file', 'This work is already marked, so it cannot be changed.');
            if (! $stored && ! $submission->file_path && ! $response) $this->fail('file', 'Attach a file or write a response.');
            if ($stored) $this->files->deleteLater($submission->file_path);
            $submission->fill($stored + ['response' => $response, 'submitted_at' => now()])->save();
        }));
    }

    public function startQuiz(int $classId, int $assessmentId, int $courseRegistrationId): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $courseRegistrationId) {
            $assessment = $this->locked($classId, $assessmentId);
            abort_unless($assessment->mode === 'online' && $assessment->published_at, 404);
            if (! $assessment->isOpen() || $assessment->marks_released_at) $this->fail('quiz', 'This quiz is not open.');
            $submission = $assessment->submissions()->firstOrNew(['course_registration_id' => $courseRegistrationId]);
            if ($submission->is_absent || $submission->marks !== null) $this->fail('quiz', 'This quiz is already marked.');
            if (! $submission->started_at) $submission->fill(['started_at' => now()])->save();
        });
    }

    /** @param  array<int, int>  $answers  Chosen option positions keyed by question ID. */
    public function submitQuiz(int $classId, int $assessmentId, int $courseRegistrationId, array $answers): void
    {
        DB::transaction(function () use ($classId, $assessmentId, $courseRegistrationId, $answers) {
            $assessment = $this->locked($classId, $assessmentId);
            abort_unless($assessment->mode === 'online' && $assessment->published_at, 404);
            $submission = $assessment->submissions()->where('course_registration_id', $courseRegistrationId)->first();
            if (! $submission?->started_at) $this->fail('quiz', 'Start the quiz first.');
            if ($submission->submitted_at) $this->fail('quiz', 'You have already submitted this quiz.');
            if ($submission->endsAt($assessment)->copy()->addSeconds(self::GRACE_SECONDS)->isPast()) $this->fail('quiz', 'The time for this quiz is over. Contact your teacher.');
            $questions = $assessment->questions()->get()->keyBy('id');
            $answers = array_map('intval', array_intersect_key($answers, $questions->all()));
            $marks = $questions->filter(fn ($question) => ($answers[$question->id] ?? null) === $question->answer)->sum('marks');
            $submission->update(['answers' => $answers, 'marks' => $marks, 'submitted_at' => now()]);
        });
    }

    private function locked(int $classId, int $assessmentId): ClassAssessment
    {
        $class = $this->classes->lockOpen($classId);

        return $class->assessments()->findOrFail($assessmentId)->setRelation('teachingClass', $class);
    }

    private function lockedForQuestions(int $classId, int $assessmentId): ClassAssessment
    {
        $assessment = $this->locked($classId, $assessmentId);
        abort_unless($assessment->mode === 'online', 404);
        if ($assessment->submissions()->exists()) $this->fail('assessment', 'The questions cannot change after a student has started or marks are entered.');

        return $assessment;
    }

    private function fail(string $field, string $message): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}

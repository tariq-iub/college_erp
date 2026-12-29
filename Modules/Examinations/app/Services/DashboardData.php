<?php

namespace Modules\Examinations\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Examinations\Models\ExamPaper;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        return $panel === 'results' ? $this->results($userId) : ['events' => $this->papers($userId, $context)];
    }

    /** The newest semester with published results. */
    private function results(int $userId): array
    {
        foreach (app(TranscriptService::class)->forUser($userId) as $transcript) {
            foreach (array_reverse($transcript->semesters) as $semester) {
                $graded = $semester->courses->filter->result;
                if ($graded->isEmpty()) {
                    continue;
                }

                return ['results' => [
                    'semester' => $semester->number, 'gpa' => $semester->gpa, 'cgpa' => $transcript->cgpa, 'status' => TranscriptService::STATUSES[$semester->status],
                    'courses' => $graded->map(fn ($course) => ['title' => $course->title, 'percentage' => $course->result->percentage, 'grade' => $course->result->grade, 'passed' => $course->result->is_passing])->values()->all(),
                ]];
            }
        }

        return ['results' => null];
    }

    /** Dated papers. A student sees only papers on a roll number slip that is released and not held. */
    private function papers(int $userId, array $context): array
    {
        $query = ExamPaper::with('exam')->whereDate('held_on', '>=', $context['from'])->whereDate('held_on', '<=', $context['to'])->orderBy('held_on');
        if ($context['own'] ?? false) {
            $slips = array_filter(app(StudentResultsPage::class)->slips($userId), fn ($slip) => ! $slip->held);
            $query->whereIn('id', collect($slips)->flatMap(fn ($slip) => collect($slip->papers)->pluck('id'))->all());
        } elseif (isset($context['offerings'])) {
            $query->whereHas('exam', fn ($exam) => $exam->whereIn('session_program_id', $context['offerings']));
        }
        $papers = $query->limit(120)->get();
        $courses = app(CourseRoster::class)->courses($papers->pluck('course_id')->unique()->all());

        return $papers->map(fn ($paper) => [
            'date' => $paper->held_on->toDateString(), 'title' => 'Exam · '.($courses[$paper->course_id]->title ?? $paper->exam->title), 'type' => 'exam',
        ])->all();
    }
}

<?php

namespace Modules\Examinations\Services;

use Modules\Examinations\Contracts\ResultFigures;
use Modules\Examinations\Models\Exam;

class ResultFiguresService implements ResultFigures
{
    public function published(?int $sessionProgramId = null): array
    {
        return Exam::whereNotNull('published_at')->when($sessionProgramId, fn ($query, $id) => $query->where('session_program_id', $id))->with('results')->latest('result_date')->latest('id')->get()
            ->map(function (Exam $exam) {
                $students = $exam->results->groupBy('registration_id');

                return (object) [
                    'id' => $exam->id, 'title' => $exam->title, 'kind' => Exam::KINDS[$exam->kind], 'session_program_id' => $exam->session_program_id, 'semester_number' => $exam->semester_number, 'result_date' => $exam->result_date->toDateString(),
                    'students' => $students->count(), 'passed' => $students->filter(fn ($results) => $results->every('is_passing'))->count(), 'absences' => $exam->results->where('is_absent', true)->count(),
                    'average' => $exam->results->isEmpty() ? null : round($exam->results->avg('percentage'), 1),
                ];
            })->all();
    }

    public function registrations(int $examId): array
    {
        return Exam::whereNotNull('published_at')->find($examId)?->results()->distinct()->pluck('registration_id')->map(fn ($id) => (int) $id)->all() ?? [];
    }
}

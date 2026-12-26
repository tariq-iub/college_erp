<?php

namespace Modules\Examinations\Contracts;

/** Published exam results for reports. */
interface ResultFigures
{
    /**
     * Published exams, newest first. "passed" counts students who passed every paper they took in the exam.
     *
     * @return array<int, object{id: int, title: string, kind: string, session_program_id: int, semester_number: int, result_date: string, students: int, passed: int, absences: int, average: ?float}>
     */
    public function published(?int $sessionProgramId = null): array;

    /**
     * Registrations with a result in a published exam. Empty when the exam is not published.
     *
     * @return array<int, int>
     */
    public function registrations(int $examId): array;
}

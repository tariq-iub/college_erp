<?php

namespace Modules\Examinations\Services;

use App\Contracts\StudentResults;
use Illuminate\Contracts\View\View;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Models\Exam;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

class StudentResultsPage implements StudentResults
{
    public function __construct(
        private TranscriptService $transcripts,
        private ExamService $exams,
        private StudentDirectory $students,
        private RegistrationRoster $registrations,
    ) {}

    public function page(int $userId): View
    {
        $slips = $this->slips($userId);

        return view('examinations::student.results', [
            'transcripts' => $this->transcripts->forUser($userId), 'slips' => $slips,
            'courses' => collect($slips)->mapWithKeys(fn ($slip) => [$slip->exam->id => $this->exams->courseNames($slip->exam)])->all(),
        ]);
    }

    /**
     * Released slips of the student's exams that are not over.
     *
     * @return array<int, object>
     */
    public function slips(int $userId): array
    {
        $student = $this->students->idForUser($userId);
        if (! $student) return [];
        $slips = [];
        foreach ($this->registrations->forStudent($student) as $registration) {
            $exams = Exam::where('session_program_id', $registration->session_program_id)->whereNotNull('slips_released_at')->whereNull('published_at')->whereDate('ends_on', '>=', today())->orderBy('starts_on')->get();
            foreach ($exams as $exam) {
                $slip = $this->exams->slips($exam, $registration->id)->first();
                if ($slip) $slips[] = (object) ['exam' => $exam, 'student' => $slip->student, 'papers' => $slip->papers, 'held' => $slip->held];
            }
        }

        return $slips;
    }
}

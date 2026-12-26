<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Services\ExamService;
use Modules\Settings\Services\SettingsService;

class SlipController extends Controller
{
    public function __construct(private ExamService $exams) {}

    public function index(int $exam): View
    {
        $exam = Exam::findOrFail($exam);

        return view('examinations::exams.slips', ['exam' => $exam, 'slips' => $this->exams->slips($exam)]);
    }

    public function release(Request $request, int $exam): RedirectResponse
    {
        $on = (bool) $request->validate(['on' => ['required', 'boolean']])['on'];
        $this->exams->releaseSlips($exam, $on);

        return back()->with('success', $on ? 'Roll number slips released to students.' : 'Roll number slips withdrawn.');
    }

    /** Print one slip, or every slip that is not held for unpaid fees. */
    public function print(SettingsService $settings, ProgramCatalog $programs, int $exam, ?int $registration = null): View
    {
        $exam = Exam::whereNotNull('slips_released_at')->findOrFail($exam);
        $slips = $this->exams->slips($exam, $registration);
        abort_if($registration && $slips->isEmpty(), 404);
        abort_if($registration && $slips->first()->held, 403, 'This slip is held for unpaid fees.');

        return view('examinations::exams.slip-print', [
            'exam' => $exam, 'slips' => $slips->where('held', false), 'courses' => $this->exams->courseNames($exam), 'program' => $programs->offerings()->get($exam->session_program_id),
            'institution' => $settings->institution(), 'logo' => $settings->logoDataUri(), 'isPdf' => false,
        ]);
    }
}

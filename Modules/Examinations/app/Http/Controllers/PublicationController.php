<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Modules\Examinations\Services\ExamService;

/** Publishing has its own menu permission, so that a role can enter marks without publishing them. */
class PublicationController extends Controller
{
    public function store(Request $request, ExamService $exams, int $exam): RedirectResponse
    {
        $exams->publish($exam, $request->validate(['result_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:today']])['result_date'], $request->user()->id);

        return redirect()->route('examinations.exams.results', $exam)->with('success', 'Results published and locked.');
    }

    public function destroy(Request $request, ExamService $exams, int $exam): RedirectResponse
    {
        $exams->withdraw($exam, $request->validate(['reason' => ['required', 'string', 'max:500']])['reason']);

        return redirect()->route('examinations.exams.show', $exam)->with('success', 'Results withdrawn. Students can no longer see them.');
    }
}

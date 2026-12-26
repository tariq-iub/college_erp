<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Services\ExamService;
use Modules\Examinations\Services\MarkSheet;
use Symfony\Component\HttpFoundation\StreamedResponse;

class MarksController extends Controller
{
    public function __construct(private ExamService $exams, private MarkSheet $sheet) {}

    public function edit(int $exam, int $paper): View
    {
        $exam = Exam::findOrFail($exam);
        $candidates = $this->exams->candidates($exam)[$paper] ?? abort(404);
        $paper = $exam->papers->find($paper);

        return view('examinations::exams.marks', [
            'exam' => $exam, 'paper' => $paper, 'course' => $this->exams->courseNames($exam)[$paper->course_id], 'candidates' => $candidates,
            'results' => $paper->results()->get()->keyBy('course_registration_id'), 'carried' => $this->exams->carriedMarks($exam, $paper, $candidates),
        ]);
    }

    public function update(Request $request, int $exam, int $paper): RedirectResponse
    {
        $marks = ['nullable', 'numeric', 'decimal:0,2', 'min:0'];
        $data = $request->validate([
            'count' => ['required', 'integer'], 'rows' => ['required', 'array'], 'rows.*' => ['array'], 'rows.*.sessional_marks' => $marks, 'rows.*.final_marks' => $marks, 'rows.*.is_absent' => ['nullable', 'boolean'],
        ], ['rows.*.*' => 'Enter marks of zero or more, with up to two decimals.']);
        // PHP drops form fields above its limit without an error.
        if (count($data['rows']) !== (int) $data['count']) return back()->withErrors(['rows' => 'This list is too long for the server to save here. No marks were saved. Import a mark sheet instead.']);
        $this->exams->saveMarks($exam, $paper, array_map(fn ($row) => [
            'sessional_marks' => isset($row['sessional_marks']) ? (float) $row['sessional_marks'] : null, 'final_marks' => isset($row['final_marks']) ? (float) $row['final_marks'] : null, 'is_absent' => (bool) ($row['is_absent'] ?? false),
        ], $data['rows']), $request->user()->id);

        return back()->with('success', 'Marks saved successfully.');
    }

    public function fill(Request $request, int $exam, int $paper): RedirectResponse
    {
        $count = $this->exams->fillSessional($exam, $paper, $request->user()->id);

        return $count ? back()->with('success', 'Sessional marks filled for '.$count.' '.Str::plural('student', $count).'.') : back()->with('error', 'There are no blank sessional marks with released coursework marks.');
    }

    public function download(int $exam): StreamedResponse
    {
        $exam = Exam::findOrFail($exam);
        $rows = $this->sheet->rows($exam);

        return response()->streamDownload(function () use ($rows) {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");
            foreach ($rows as $row) fputcsv($output, $row, ',', '"', '');
            fclose($output);
        }, Str::slug($exam->title ?: 'exam').'-marks.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function import(Request $request, int $exam): RedirectResponse
    {
        $file = $request->validate(['sheet' => ['required', 'file', 'extensions:csv', 'mimes:csv,txt', 'max:2048']])['sheet'];
        $count = $this->exams->importMarks($exam, fn (Exam $exam, $candidates) => $this->sheet->read($file, $exam, $candidates), $request->user()->id);

        return back()->with('success', 'Mark sheet imported: marks of '.$count.' '.Str::plural('paper entry', $count).' read.');
    }
}

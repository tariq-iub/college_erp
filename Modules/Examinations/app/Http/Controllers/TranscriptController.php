<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Models\ExamResult;
use Modules\Examinations\Services\ExamService;
use Modules\Examinations\Services\StudentResultsPage;
use Modules\Examinations\Services\TranscriptService;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Settings\Services\SettingsService;

class TranscriptController extends Controller
{
    public function __construct(private TranscriptService $transcripts, private SettingsService $settings) {}

    public function index(Request $request, RegistrationRoster $registrations, StudentDirectory $students, ProgramCatalog $programs): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'program_id' => ['nullable', 'integer']]);
        $published = Exam::whereNotNull('published_at')->distinct()->pluck('session_program_id');
        $search = mb_strtolower(trim($filters['search'] ?? ''));
        $matching = $search === '' ? [] : array_flip($students->matching($search));
        $withResults = ExamResult::published()->reorder()->select('exam_results.registration_id')->distinct()->pluck('registration_id')->flip();
        $found = $registrations->forPrograms($published->when($filters['program_id'] ?? null, fn ($ids, $id) => $ids->intersect([(int) $id]))->all())
            ->filter(fn ($registration) => isset($withResults[$registration->id]) && ($search === '' || isset($matching[$registration->student_id])
                || Str::contains(mb_strtolower($registration->college_roll_number.' '.$registration->roll_no.' '.$registration->registration_no), $search)))
            ->sortBy('college_roll_number');
        $size = (int) setting('rows_per_page', 15);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $rows = collect($this->transcripts->build($found->forPage($page, $size)));

        return view('examinations::transcripts.index', [
            'transcripts' => new LengthAwarePaginator($rows, $found->count(), $size, $page, ['path' => $request->url(), 'query' => $request->query()]),
            'programs' => $programs->offerings()->only($published->all()), 'filters' => $filters,
        ]);
    }

    public function show(int $registration): View
    {
        return view('examinations::transcripts.show', ['transcript' => $this->transcripts->find($registration)]);
    }

    public function print(int $registration): View
    {
        return view('examinations::transcripts.print', $this->document($this->transcripts->find($registration), false));
    }

    public function pdf(int $registration): Response
    {
        return $this->download($this->transcripts->find($registration));
    }

    public function own(Request $request, int $registration): Response
    {
        return $this->download($this->transcripts->forUser($request->user()->id)[$registration] ?? abort(404));
    }

    public function ownSlip(Request $request, StudentResultsPage $page, ExamService $exams, ProgramCatalog $programs, int $exam): Response
    {
        $slip = collect($page->slips($request->user()->id))->first(fn ($slip) => $slip->exam->id === $exam) ?? abort(404);
        abort_if($slip->held, 403, 'Your slip is held for unpaid fees. Contact the accounts office.');

        return Pdf::loadView('examinations::exams.slip-print', [
            'exam' => $slip->exam, 'slips' => collect([$slip]), 'courses' => $exams->courseNames($slip->exam), 'program' => $programs->offerings()->get($slip->exam->session_program_id),
            'institution' => $this->settings->institution(), 'logo' => $this->settings->logoDataUri(), 'isPdf' => true,
        ])->setPaper('a4')->download('roll-number-slip.pdf');
    }

    private function download(object $transcript): Response
    {
        abort_if($transcript->published_on === null, 404);

        return Pdf::loadView('examinations::transcripts.print', $this->document($transcript, true))->setPaper('a4')
            ->download('transcript-'.Str::slug($transcript->registration->college_roll_number ?: $transcript->registration->id).'.pdf');
    }

    private function document(object $transcript, bool $isPdf): array
    {
        return ['transcript' => $transcript, 'institution' => $this->settings->institution(), 'logo' => $this->settings->logoDataUri(), 'isPdf' => $isPdf];
    }
}

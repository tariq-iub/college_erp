<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Models\GradeScheme;
use Modules\Examinations\Services\ExamService;
use Modules\Examinations\Services\TranscriptService;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

class ExamController extends Controller
{
    public function __construct(private ExamService $exams, private ProgramCatalog $programs) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['program_id' => ['nullable', 'integer'], 'kind' => ['nullable', Rule::in(array_keys(Exam::KINDS))], 'status' => ['nullable', 'in:open,published']]);

        return view('examinations::exams.index', [
            'exams' => Exam::withCount('papers')->when($filters['program_id'] ?? null, fn ($query, $id) => $query->where('session_program_id', $id))->when($filters['kind'] ?? null, fn ($query, $kind) => $query->where('kind', $kind))
                ->when($filters['status'] ?? null, fn ($query, $status) => $status === 'published' ? $query->whereNotNull('published_at') : $query->whereNull('published_at'))
                ->latest('starts_on')->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString(),
            'programs' => $this->programs->offerings(), 'filters' => $filters,
        ]);
    }

    public function create(): View
    {
        return view('examinations::exams.create', ['programs' => $this->programs->offerings(), 'schemes' => GradeScheme::orderBy('name')->pluck('name', 'id')]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules() + [
            'session_program_id' => ['required', 'integer', Rule::in($this->programs->offerings()->keys())], 'semester_number' => ['required', 'integer', 'between:1,255'],
            'kind' => ['required', Rule::in(array_keys(Exam::KINDS))],
            'sessional_total' => ['required', 'numeric', 'decimal:0,2', 'between:0,1000'], 'final_total' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000'],
        ]);
        $exam = $this->exams->create(['session_program_id' => (int) $data['session_program_id'], 'semester_number' => (int) $data['semester_number']] + $data, $request->user()->id);

        return redirect()->route('examinations.exams.edit', $exam)->with('success', 'Exam created. Set the date sheet next.');
    }

    public function show(int $exam): View
    {
        $exam = Exam::with('scheme')->findOrFail($exam);
        $candidates = $this->exams->candidates($exam);
        $results = $exam->results()->get()->groupBy('paper_id');

        return view('examinations::exams.show', [
            'exam' => $exam, 'program' => $this->programs->offerings()->get($exam->session_program_id), 'courses' => $this->exams->courseNames($exam), 'candidates' => $candidates,
            'entered' => $exam->papers->mapWithKeys(fn ($paper) => [$paper->id => ($results[$paper->id] ?? collect())->filter(fn ($result) => $result->is_absent || ($result->final_marks !== null && ($result->sessional_marks !== null || $paper->sessional_total == 0)))->count()]),
        ]);
    }

    public function edit(int $exam): View|RedirectResponse
    {
        $exam = Exam::with('papers')->findOrFail($exam);
        if ($exam->published_at) return redirect()->route('examinations.exams.show', $exam)->with('error', 'Withdraw the results before changing this exam.');

        return view('examinations::exams.edit', [
            'exam' => $exam, 'program' => $this->programs->offerings()->get($exam->session_program_id), 'courses' => $this->exams->courseNames($exam),
            'missing' => $this->exams->missingCourses($exam), 'schemes' => GradeScheme::orderBy('name')->pluck('name', 'id'),
        ]);
    }

    public function update(Request $request, int $exam): RedirectResponse
    {
        $data = $request->validate($this->rules() + [
            'papers' => ['required', 'array'], 'papers.*.held_on' => ['nullable', 'date_format:Y-m-d'],
            'papers.*.starts_at' => ['nullable', 'required_with:papers.*.held_on', 'date_format:H:i'], 'papers.*.ends_at' => ['nullable', 'required_with:papers.*.held_on', 'date_format:H:i', 'after:papers.*.starts_at'],
            'papers.*.venue' => ['nullable', 'string', 'max:100'], 'papers.*.sessional_total' => ['required', 'numeric', 'decimal:0,2', 'between:0,1000'], 'papers.*.final_total' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000'],
        ], ['papers.*.starts_at.required_with' => 'Enter a start time for each dated paper.', 'papers.*.ends_at.required_with' => 'Enter an end time for each dated paper.', 'papers.*.ends_at.after' => 'Each paper must end after it starts.']);
        $this->exams->update($exam, collect($data)->except('papers')->all() + ['instructions' => null], $data['papers']);

        return redirect()->route('examinations.exams.show', $exam)->with('success', 'Exam saved successfully.');
    }

    public function destroy(int $exam): RedirectResponse
    {
        $this->exams->delete($exam);

        return redirect()->route('examinations.exams.index')->with('success', 'Exam deleted successfully.');
    }

    public function addPaper(Request $request, int $exam): RedirectResponse
    {
        $this->exams->addPaper($exam, (int) $request->validate(['course_id' => ['required', 'integer']])['course_id']);

        return back()->with('success', 'Paper added successfully.');
    }

    public function removePaper(int $exam, int $paper): RedirectResponse
    {
        $this->exams->removePaper($exam, $paper);

        return back()->with('success', 'Paper removed successfully.');
    }

    /** Published results of every student, with their semester GPA. */
    public function results(int $exam, TranscriptService $transcripts, RegistrationRoster $registrations): View
    {
        $exam = Exam::whereNotNull('published_at')->findOrFail($exam);
        $candidates = $this->exams->candidates($exam);
        $students = $candidates->flatten(1)->sortBy([['college_roll_number', 'asc'], ['name', 'asc']])->unique('registration_id')->keyBy('registration_id');
        $built = $transcripts->build($registrations->forPrograms([$exam->session_program_id])->only($students->keys()->all()));
        $results = $exam->results()->get();
        $ids = $results->pluck('course_registration_id');

        return view('examinations::exams.results', [
            'exam' => $exam, 'program' => $this->programs->offerings()->get($exam->session_program_id), 'courses' => $this->exams->courseNames($exam), 'students' => $students,
            'results' => $results->groupBy('registration_id')->map->keyBy('paper_id'),
            'semesters' => collect($built)->map(fn ($transcript) => collect($transcript->semesters)->last(fn ($semester) => $semester->courses->pluck('id')->intersect($ids)->isNotEmpty())),
        ]);
    }

    /** @return array<string, array<int, mixed>> */
    private function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:150'], 'grade_scheme_id' => ['required', 'integer', Rule::exists('grade_schemes', 'id')],
            'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'], 'instructions' => ['nullable', 'string', 'max:3000'],
        ];
    }
}

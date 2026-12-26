<?php

namespace Modules\ReportsAnalytics\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Csv;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\ReportsAnalytics\Services\AcademicReports;
use Modules\ReportsAnalytics\Services\FinancialReports;
use Modules\ReportsAnalytics\Support\Report;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    private const REPORTS = [
        'Academic Reports' => [
            'academic-reports.strength' => ['Enrollment and Strength', 'Seats filled, gender, and students in each semester.'],
            'academic-reports.registration-return' => ['University Registration Return', 'Student details of a program for the university.'],
            'academic-reports.attendance' => ['Attendance Shortage', 'Students below the attendance they need.'],
            'academic-reports.results' => ['Exam Results', 'Pass rates and averages of published exams.'],
        ],
        'Financial Reports' => [
            'financial-reports.defaulters' => ['Fee Defaulters', 'Students with overdue fees and their contacts.'],
            'financial-reports.collections' => ['Fee Collection', 'Challans paid between two dates.'],
            'financial-reports.income' => ['Income and Expenditure', 'Income, spending, and the surplus or deficit.'],
            'financial-reports.trial-balance' => ['Trial Balance', 'The balance of every ledger account.'],
        ],
    ];

    public function __construct(private ProgramCatalog $programs) {}

    public function index(Request $request): View
    {
        $groups = array_filter(array_map(fn ($reports) => array_filter($reports, fn ($route) => $request->user()->canAccessRoute($route), ARRAY_FILTER_USE_KEY), self::REPORTS));

        return view('reportsanalytics::index', ['groups' => $groups]);
    }

    public function strength(Request $request, AcademicReports $reports): View|StreamedResponse
    {
        return $this->respond($request, $reports->strength($this->program($request)), ['program']);
    }

    public function registrationReturn(Request $request, AcademicReports $reports): View|StreamedResponse
    {
        $program = $this->program($request);

        return $this->respond($request, $program ? $reports->registrationReturn($program) : $this->choose('University Registration Return'), ['program'], true);
    }

    public function attendance(Request $request, AcademicReports $reports): View|StreamedResponse
    {
        $below = (int) ($request->validate(['below' => ['nullable', 'integer', 'between:1,100']])['below'] ?? 75);
        $program = $this->program($request);

        return $this->respond($request, $program ? $reports->attendance($program, $below) : $this->choose('Attendance Shortage'), ['program', 'below'], true, ['below' => $below]);
    }

    public function results(Request $request, AcademicReports $reports): View|StreamedResponse
    {
        return $this->respond($request, $reports->results($this->program($request)), ['program']);
    }

    public function defaulters(Request $request, FinancialReports $reports): View|StreamedResponse
    {
        return $this->respond($request, $reports->defaulters($this->program($request)), ['program']);
    }

    public function collections(Request $request, FinancialReports $reports): View|StreamedResponse
    {
        $dates = $this->dates($request);

        return $this->respond($request, $reports->collections($dates['from'], $dates['to'], $this->program($request)), ['from', 'to', 'program'], false, $dates);
    }

    public function income(Request $request, FinancialReports $reports): View|StreamedResponse
    {
        $dates = $this->dates($request);

        return $this->respond($request, $reports->incomeAndExpenditure($dates['from'], $dates['to']), ['from', 'to'], false, $dates);
    }

    public function trialBalance(Request $request, FinancialReports $reports): View|StreamedResponse
    {
        $to = $request->validate(['to' => ['nullable', 'date_format:Y-m-d']])['to'] ?? today()->toDateString();

        return $this->respond($request, $reports->trialBalance($to), ['to'], false, ['to' => $to]);
    }

    private function respond(Request $request, Report $report, array $fields, bool $programRequired = false, array $values = []): View|StreamedResponse
    {
        if ($request->query('format') === 'csv') return Csv::download(Str::slug($report->title).'-'.today()->toDateString().'.csv', [$report->columns, ...$report->rows, ...($report->totals ? [$report->totals] : [])]);
        $size = (int) setting('rows_per_page', 15);
        $page = LengthAwarePaginator::resolveCurrentPage();

        return view('reportsanalytics::show', [
            'report' => $report, 'fields' => $fields, 'values' => $values + ['program_id' => $this->program($request)], 'programRequired' => $programRequired, 'programs' => in_array('program', $fields, true) ? $this->programs->offerings()->sortBy([['program', 'asc'], ['session', 'desc']]) : collect(),
            'rows' => new LengthAwarePaginator(array_slice($report->rows, ($page - 1) * $size, $size), count($report->rows), $size, $page, ['path' => $request->url(), 'query' => $request->query()]),
        ]);
    }

    private function choose(string $title): Report
    {
        return new Report($title, 'Select a program to see this report.', ['Result'], []);
    }

    private function program(Request $request): ?int
    {
        $id = $request->validate(['program_id' => ['nullable', 'integer']])['program_id'] ?? null;

        return $id ? (int) $id : null;
    }

    /** @return array{from: string, to: string} */
    private function dates(Request $request): array
    {
        $data = $request->validate(['from' => ['nullable', 'date_format:Y-m-d'], 'to' => ['nullable', 'date_format:Y-m-d', ...($request->filled('from') ? ['after_or_equal:from'] : [])]]);
        $to = $data['to'] ?? today()->toDateString();

        return ['from' => $data['from'] ?? substr($to, 0, 8).'01', 'to' => $to];
    }
}

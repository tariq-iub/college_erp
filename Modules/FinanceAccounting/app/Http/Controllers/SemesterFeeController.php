<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\DataLibrary\Contracts\FeeCatalog;
use Modules\FinanceAccounting\Models\LateFineRule;
use Modules\FinanceAccounting\Models\SemesterFee;
use Modules\FinanceAccounting\Services\LateFineService;
use Modules\FinanceAccounting\Services\SemesterBillingService;
use Modules\IdentityAccess\Services\AuditService;

class SemesterFeeController extends Controller
{
    private const FINE_ROWS = 5;

    public function __construct(private ProgramCatalog $catalog, private SemesterBillingService $billing) {}

    public function index(Request $request, LateFineService $fines): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'page' => ['nullable', 'integer', 'min:1']]);
        $search = Str::lower(trim($filters['search'] ?? ''));
        $programs = $this->catalog->offerings()->filter(fn ($program) => $search === '' || Str::contains(Str::lower($program->program.' '.$program->session.' '.$program->university), $search));
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) setting('rows_per_page', 15);
        $programs = new LengthAwarePaginator($programs->forPage($page, $perPage)->values(), $programs->count(), $perPage, $page, ['path' => $request->url(), 'query' => $request->query()]);
        $totals = SemesterFee::whereIn('session_program_id', $programs->pluck('id'))->groupBy('session_program_id')->selectRaw('session_program_id, SUM(amount) AS total, COUNT(DISTINCT semester_number) AS semesters')->get()->keyBy('session_program_id');

        return view('financeaccounting::semester-fees.index', ['programs' => $programs, 'totals' => $totals, 'rules' => $fines->rules(), 'fineRows' => self::FINE_ROWS]);
    }

    public function edit(int $program, FeeCatalog $fees): View
    {
        $offerings = $this->catalog->offerings();
        $offering = $offerings->get($program) ?? abort(404);
        $amounts = SemesterFee::where('session_program_id', $program)->get()->groupBy('fee_head_id')->map->pluck('amount', 'semester_number');
        $heads = array_filter($fees->heads(), fn ($head) => $head->is_active || isset($amounts[$head->id]));
        $planned = SemesterFee::whereNot('session_program_id', $program)->distinct()->pluck('session_program_id')->flip();

        return view('financeaccounting::semester-fees.edit', [
            'offering' => $offering, 'heads' => $heads, 'amounts' => $amounts,
            'semesters' => $this->catalog->semesterCount($program), 'sources' => $offerings->intersectByKeys($planned),
        ]);
    }

    public function update(Request $request, int $program): RedirectResponse
    {
        abort_unless($this->catalog->offerings()->has($program), 404);
        $data = $request->validate(['fees' => ['present', 'array'], 'fees.*' => ['array'], 'fees.*.*' => ['nullable', 'integer', 'min:0', 'max:9999999999']], ['fees.*.*' => 'Enter whole amounts of zero or more.']);
        $this->billing->savePlan($program, $data['fees']);

        return back()->with('success', 'Semester fees saved successfully.');
    }

    public function copy(Request $request, int $program): RedirectResponse
    {
        abort_unless($this->catalog->offerings()->has($program), 404);
        $data = $request->validate(['source_id' => ['required', 'integer', 'min:0']]);
        $this->billing->copyPlan($program, (int) $data['source_id'] ?: null);

        return back()->with('success', 'Semester fees copied. Review the amounts before billing.');
    }

    public function fines(Request $request, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'rules' => ['required', 'array', 'max:'.self::FINE_ROWS],
            'rules.*.days_late' => ['nullable', 'integer', 'min:1', 'max:365', 'distinct', 'required_with:rules.*.amount'],
            'rules.*.amount' => ['nullable', 'integer', 'min:1', 'max:9999999', 'required_with:rules.*.days_late'],
        ], ['rules.*.days_late.distinct' => 'Use each number of days only once.', 'rules.*.*' => 'Enter both the days late and a whole amount.']);
        $rules = collect($data['rules'])->filter(fn ($rule) => isset($rule['days_late'], $rule['amount']))->sortBy('days_late')->values();
        DB::transaction(function () use ($rules, $audit) {
            $old = LateFineRule::orderBy('days_late')->get(['days_late', 'amount'])->toArray();
            LateFineRule::query()->delete();
            $rules->each(fn ($rule) => LateFineRule::create($rule));
            $audit->log('late_fines.saved', 'Late fines saved.', null, ['old' => $old, 'new' => $rules->all()]);
        });

        return back()->with('success', 'Late fines saved successfully.');
    }
}

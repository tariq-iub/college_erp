<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\FinanceAccounting\Models\SemesterBill;
use Modules\FinanceAccounting\Services\SemesterBillingService;

class SemesterBillingController extends Controller
{
    /** Keeps one request within the usual server time limit. */
    private const MAX_STUDENTS = 300;

    public function __construct(
        private ProgramCatalog $catalog,
        private RegistrationRoster $roster,
        private StudentProgress $progress,
        private StudentDirectory $students,
        private SemesterBillingService $billing,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'page' => ['nullable', 'integer', 'min:1']]);
        $search = Str::lower(trim($filters['search'] ?? ''));
        $programs = $this->catalog->offerings()->filter(fn ($program) => $search === '' || Str::contains(Str::lower($program->program.' '.$program->session.' '.$program->university), $search));
        $page = (int) ($filters['page'] ?? 1);
        $perPage = (int) setting('rows_per_page', 15);
        $programs = new LengthAwarePaginator($programs->forPage($page, $perPage)->values(), $programs->count(), $perPage, $page, ['path' => $request->url(), 'query' => $request->query()]);

        $registrations = $this->roster->forPrograms($programs->pluck('id')->all())->where('status', 'active');
        $current = $this->progress->current($registrations->keys()->all());
        $billed = SemesterBill::active()->whereIn('student_semester_id', array_column($current, 'id'))->pluck('student_semester_id')->flip();
        $semesters = $registrations->filter(fn ($registration) => isset($current[$registration->id]))->groupBy('session_program_id')
            ->map(fn ($group) => $group->groupBy(fn ($registration) => $current[$registration->id]->number)->sortKeys()
                ->map(fn ($students) => (object) ['students' => $students->count(), 'billed' => $students->filter(fn ($registration) => isset($billed[$current[$registration->id]->id]))->count()]));

        return view('financeaccounting::semester-billing.index', compact('programs', 'semesters'));
    }

    public function show(int $program, int $semester, FeeClearance $clearance): View
    {
        $offering = $this->catalog->offerings()->get($program) ?? abort(404);
        $registrations = $this->roster->forPrograms([$program])->where('status', 'active');
        $current = array_filter($this->progress->current($registrations->keys()->all()), fn ($item) => $item->number === $semester);
        $registrations = $registrations->only(array_keys($current));
        $names = $this->students->names($registrations->pluck('student_id')->all());
        $bills = SemesterBill::active()->with('challan')->whereIn('student_semester_id', array_column($current, 'id'))->get()->keyBy('student_semester_id');
        // Charges posted by hand for this semester, or without a semester, less reversals. They may be the same fees.
        $charged = DB::table('journal_entries as e')->join('journal_lines as l', 'l.journal_entry_id', '=', 'e.id')->join('ledger_accounts as a', 'a.id', '=', 'l.ledger_account_id')
            ->whereIn('a.student_registration_id', $registrations->keys())->whereIn('e.entry_type', ['fee_charge', 'adjustment'])->whereNull('e.reference_id')
            ->where(fn ($query) => $query->where('e.semester_number', $semester)->orWhereNull('e.semester_number'))->whereNotNull('e.posted_at')
            ->groupBy('a.student_registration_id')->selectRaw('a.student_registration_id AS id, SUM(l.debit) - SUM(l.credit) AS amount')->pluck('amount', 'id');
        $fees = $clearance->check($registrations->keys()->all());
        $rows = $registrations->map(fn ($registration) => (object) [
            'id' => $registration->id, 'name' => $names[$registration->student_id]->name ?? '—', 'roll' => $registration->college_roll_number,
            'semester_id' => $current[$registration->id]->id, 'section' => $current[$registration->id]->section,
            'bill' => $bills->get($current[$registration->id]->id), 'charged' => (int) ($charged[$registration->id] ?? 0),
            'balance' => $fees[$registration->id]->balance, 'arrears' => $fees[$registration->id]->arrears,
        ])->sortBy('name')->values();
        $plan = $this->billing->plan($program, $semester);

        return view('financeaccounting::semester-billing.show', compact('offering', 'semester', 'rows', 'plan') + ['fingerprint' => $this->billing->fingerprint($plan)]);
    }

    public function store(Request $request, int $program, int $semester): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', 'in:bill,charge,challan'],
            'students' => ['required', 'array', 'max:'.self::MAX_STUDENTS],
            'students.*' => ['required', 'integer', 'min:1'],
            'fingerprint' => ['required', 'string', 'size:64'],
            'entry_date' => ['exclude_if:action,challan', 'required', 'date_format:Y-m-d'],
            'due_date' => ['exclude_if:action,charge', 'required', 'date_format:Y-m-d', 'after_or_equal:today'],
            'with_arrears' => ['nullable', 'boolean'],
        ], ['students.required' => 'Select at least one student.', 'students.max' => 'Select up to '.self::MAX_STUDENTS.' students at a time.']);
        $registrations = $this->roster->forPrograms([$program])->only(array_keys($data['students']));
        if ($registrations->count() !== count($data['students'])) throw ValidationException::withMessages(['students' => 'The selected students have changed. Reload the page and try again.']);

        set_time_limit(300);
        $billed = $challans = 0;
        $failed = [];
        // Each student is committed separately, so one problem does not undo the others.
        foreach ($data['students'] as $registrationId => $semesterId) {
            try {
                if ($data['action'] === 'challan') {
                    $challans += (int) $this->billing->challan($registrationId, (int) $semesterId, $data['due_date'], $request->boolean('with_arrears'));
                } else {
                    $result = $this->billing->bill($registrationId, (int) $semesterId, $semester, $data['fingerprint'], $data['entry_date'], $data['due_date'] ?? null, $request->boolean('with_arrears'), $request->user()->id);
                    $billed++;
                    $challans += (int) $result->challan;
                }
            } catch (ValidationException $exception) {
                $failed[$registrationId] = $exception->getMessage();
            }
        }

        $parts = [];
        if ($billed) $parts[] = $billed.' '.Str::plural('student', $billed).' billed.';
        if ($challans) $parts[] = $challans.' '.Str::plural('challan', $challans).' generated.';
        $response = back();
        if ($parts) $response->with('success', implode(' ', $parts));
        if ($failed) {
            $names = $this->students->names($registrations->only(array_keys($failed))->pluck('student_id')->all());
            $details = collect($failed)->take(5)->map(fn ($message, $id) => ($names[$registrations[$id]->student_id]->name ?? 'Student').': '.$message)->implode(' ');
            $response->with('error', count($failed).' '.Str::plural('student', count($failed)).' skipped. '.$details);
        } elseif (! $parts) {
            $response->with('error', 'No challans were generated, because the selected students have no balance outside their unpaid challans.');
        }

        return $response;
    }

    public function reversal(int $bill): View
    {
        $bill = SemesterBill::active()->with(['challan', 'registration'])->findOrFail($bill);
        $student = $this->students->names([$bill->registration->student_id])[$bill->registration->student_id] ?? null;

        return view('financeaccounting::semester-billing.reverse', compact('bill', 'student'));
    }

    public function reverse(Request $request, int $bill): RedirectResponse
    {
        $data = $request->validate(['reason' => ['required', 'string', 'max:255']]);
        $this->billing->reverse($bill, $data['reason'], $request->user()->id);
        $bill = SemesterBill::with('registration')->findOrFail($bill);

        return redirect()->route('finance.semester-billing.show', [$bill->registration->session_program_id, $bill->semester_number])->with('success', 'Semester bill reversed successfully.');
    }
}

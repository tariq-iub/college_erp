<?php
namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Http\Requests\ChallanPaymentRequest;
use Modules\FinanceAccounting\Http\Requests\LedgerChallanRequest;
use Modules\FinanceAccounting\Http\Requests\LedgerPostRequest;
use Modules\FinanceAccounting\Http\Requests\LedgerTemplateChargeRequest;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalLine;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\LateFineService;
use Modules\FinanceAccounting\Services\StudentLedgerService;

class StudentLedgerController extends Controller
{
    public function index(Request $request) {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'program_id' => ['nullable', 'integer', 'min:1'], 'session_id' => ['nullable', 'integer', 'min:1'], 'balance_status' => ['nullable', 'in:pending,cleared']]);
        $search = trim($filters['search'] ?? '');
        $query = ProgramEnrollment::with(['student.media', 'sessionProgram.program', 'sessionProgram.academicSession', 'ledgerAccount' => fn ($q) => $q->withSum(['lines as total_debit' => fn ($q) => $q->whereHas('entry', fn ($q) => $q->whereNotNull('posted_at'))], 'debit')->withSum(['lines as total_credit' => fn ($q) => $q->whereHas('entry', fn ($q) => $q->whereNotNull('posted_at'))], 'credit')])
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('college_roll_number', 'like', "%{$search}%")->orWhereHas('student', fn ($q) => $q->where(function ($q) use ($search) { $q->whereNameMatches($search)->orWhere('cnic', 'like', "%{$search}%"); \App\Support\MaskedNumberSearch::addAlternatives($q, $search, ['cnic']); }))->orWhereHas('sessionProgram.program', fn ($q) => $q->where('title', 'like', "%{$search}%"))))
            ->when(!empty($filters['program_id']), fn ($q) => $q->whereHas('sessionProgram', fn ($q) => $q->where('program_id', $filters['program_id'])))
            ->when(!empty($filters['session_id']), fn ($q) => $q->whereHas('sessionProgram', fn ($q) => $q->where('academic_session_id', $filters['session_id'])));

        if (!empty($filters['balance_status'])) {
            $debits = '(SELECT COALESCE(SUM(jl.debit), 0) FROM ledger_accounts la JOIN journal_lines jl ON jl.ledger_account_id = la.id JOIN journal_entries je ON je.id = jl.journal_entry_id WHERE la.student_registration_id = program_enrollments.id AND je.posted_at IS NOT NULL)';
            $credits = '(SELECT COALESCE(SUM(jl.credit), 0) FROM ledger_accounts la JOIN journal_lines jl ON jl.ledger_account_id = la.id JOIN journal_entries je ON je.id = jl.journal_entry_id WHERE la.student_registration_id = program_enrollments.id AND je.posted_at IS NOT NULL)';
            $operator = $filters['balance_status'] === 'pending' ? '>' : '=';
            $query->whereRaw("$debits $operator $credits");
        }

        $registrations = $query->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $programs = CatalogProgram::withTrashed()->orderBy('title')->get(['id', 'title']);
        $sessions = AcademicSession::withTrashed()->orderBy('name')->get(['id', 'name']);
        return view('financeaccounting::ledgers.index', compact('registrations', 'programs', 'sessions'));
    }
    public function show(Request $request, ProgramEnrollment $registration, StudentLedgerService $service, StudentProgress $progress, ProgramCatalog $catalog) {
        $registration->load(['student.media', 'sessionProgram.program.feeTemplate.heads.feeHead', 'sessionProgram.academicSession']);
        $feeTemplate = $registration->sessionProgram?->program?->feeTemplate;
        $templateCanPost = $service->templateCanPost($feeTemplate);
        $templateFingerprint = $service->templateFingerprint($feeTemplate);
        $postedTemplateCharges = $service->postedTemplateCharges($registration, $feeTemplate);
        $account = $service->ensureStudentAccount($registration);
        $totals = $account->lines()->whereHas('entry', fn ($q) => $q->whereNotNull('posted_at'))->selectRaw('COALESCE(SUM(debit), 0) as debit_total, COALESCE(SUM(credit), 0) as credit_total')->first();
        $debit = (int) $totals->debit_total; $credit = (int) $totals->credit_total; $balance = $debit - $credit;
        $statement = JournalLine::query()->select('journal_lines.*')->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')->where('journal_lines.ledger_account_id', $account->id)->whereNotNull('journal_entries.posted_at')->with('entry')->orderBy('journal_entries.entry_date')->orderBy('journal_entries.id')->orderBy('journal_lines.id')->paginate((int) setting('rows_per_page', 15), ['journal_lines.*'], 'statement_page')->withQueryString();
        $opening = 0;
        if ($statement->isNotEmpty()) {
            $first = $statement->first();
            $prior = JournalLine::query()->join('journal_entries', 'journal_entries.id', '=', 'journal_lines.journal_entry_id')->where('journal_lines.ledger_account_id', $account->id)->whereNotNull('journal_entries.posted_at')->where(fn ($q) => $q->whereDate('journal_entries.entry_date', '<', $first->entry->entry_date->toDateString())->orWhere(fn ($q) => $q->whereDate('journal_entries.entry_date', '=', $first->entry->entry_date->toDateString())->where('journal_entries.id', '<', $first->journal_entry_id))->orWhere(fn ($q) => $q->where('journal_entries.id', $first->journal_entry_id)->where('journal_lines.id', '<', $first->id)))->selectRaw('COALESCE(SUM(journal_lines.debit), 0) AS debit_total, COALESCE(SUM(journal_lines.credit), 0) AS credit_total')->first();
            $opening = (int) $prior->debit_total - (int) $prior->credit_total;
        }
        $challans = FeeChallan::where('program_enrollment_id', $registration->id)->whereNotNull('ledger_amount')->latest('id')->paginate((int) setting('rows_per_page', 15), ['*'], 'challans_page')->withQueryString();
        return view('financeaccounting::ledgers.show', compact('registration', 'debit', 'credit', 'balance', 'statement', 'opening', 'challans', 'feeTemplate', 'templateCanPost', 'templateFingerprint', 'postedTemplateCharges') + [
            'challanable' => $service->challanable($registration), 'semesterBalances' => $service->semesterBalances($account), 'currentSemester' => ($progress->current([$registration->id])[$registration->id] ?? null)?->number, 'semesterCount' => $catalog->semesterCount($registration->session_program_id),
        ]);
    }
    public function charge(LedgerPostRequest $request, ProgramEnrollment $registration, StudentLedgerService $service) { $d = $request->validated(); $service->postFeeCharge($registration, (int) $d['amount'], $d['entry_date'], $d['narration'], $request->user()->id, isset($d['semester_number']) ? (int) $d['semester_number'] : null); return back()->with('success', 'Fee charge posted successfully.'); }
    public function templateCharge(LedgerTemplateChargeRequest $request, ProgramEnrollment $registration, StudentLedgerService $service) { $d = $request->validated(); $service->postTemplateCharges($registration, $d['entry_date'], $request->user()->id, $d['template_fingerprint'], (int) ($d['confirm_repeat'] ?? 0), isset($d['semester_number']) ? (int) $d['semester_number'] : null); return back()->with('success', 'Program fee charges posted successfully.'); }
    public function discount(LedgerPostRequest $request, ProgramEnrollment $registration, StudentLedgerService $service) { $d = $request->validated(); $service->postDiscount($registration, (int) $d['amount'], $d['entry_date'], $d['narration'], $request->user()->id); return back()->with('success', 'Discount posted successfully.'); }
    public function challan(LedgerChallanRequest $request, ProgramEnrollment $registration, StudentLedgerService $service) { $d = $request->validated(); $service->generateChallan($registration, (int) $d['amount'], $d['due_date'], $d['narration']); return back()->with('success', 'Challan generated successfully.'); }
    public function payment(ProgramEnrollment $registration, FeeChallan $challan, LateFineService $fines, StudentDirectory $students) {
        abort_unless($challan->program_enrollment_id === $registration->id, 404);
        if ($challan->ledger_amount === null || $challan->status !== 'unpaid') return redirect()->route('finance.ledgers.show', $registration)->with('error', 'Only an unpaid ledger challan can be marked as paid.');
        return view('financeaccounting::ledgers.payment', ['registration' => $registration, 'challan' => $challan, 'rules' => $fines->rules(), 'banks' => Bank::where('is_active', true)->orderBy('bank_name')->get(), 'student' => $students->names([$registration->student_id])[$registration->student_id] ?? null]);
    }
    public function pay(ChallanPaymentRequest $request, ProgramEnrollment $registration, FeeChallan $challan, StudentLedgerService $service) {
        $fine = $service->markChallanPaid($registration, $challan, $request->user()->id, $request->validated());
        return redirect()->route('finance.ledgers.show', $registration)->with('success', 'Challan marked as paid.'.($fine ? ' A late fine of '.format_currency($fine).' was charged.' : ''));
    }
    public function cancel(ProgramEnrollment $registration, FeeChallan $challan, StudentLedgerService $service) { $service->cancelChallan($registration, $challan); return back()->with('success', 'Challan cancelled successfully.'); }
}

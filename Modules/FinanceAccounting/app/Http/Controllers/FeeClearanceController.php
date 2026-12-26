<?php

namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Models\FeeClearanceOverride;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\FeeClearanceService;
use Modules\IdentityAccess\Services\AuditService;

class FeeClearanceController extends Controller
{
    public function __construct(private FeeClearanceService $clearance, private StudentDirectory $students, private AuditService $audit) {}

    public function index(Request $request, ProgramCatalog $catalog, StudentProgress $progress): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255']]);
        $search = trim($filters['search'] ?? '');
        $balance = '(SELECT COALESCE(SUM(jl.debit), 0) - COALESCE(SUM(jl.credit), 0) FROM ledger_accounts la JOIN journal_lines jl ON jl.ledger_account_id = la.id JOIN journal_entries je ON je.id = jl.journal_entry_id WHERE la.student_registration_id = program_enrollments.id AND je.posted_at IS NOT NULL)';
        $notDue = "(SELECT COALESCE(SUM(fc.ledger_amount), 0) FROM fee_challans fc WHERE fc.program_enrollment_id = program_enrollments.id AND fc.status = 'unpaid' AND fc.ledger_amount IS NOT NULL AND fc.deleted_at IS NULL AND DATE(fc.due_date) >= ?)";
        $registrations = ProgramEnrollment::whereRaw("$balance > $notDue", [today()->toDateString()])
            ->when($search !== '', fn ($query) => $query->where(fn ($query) => $query->where('college_roll_number', 'like', "%{$search}%")->orWhereIn('student_id', $this->students->matching($search))))
            ->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $ids = $registrations->modelKeys();

        return view('financeaccounting::clearance.index', [
            'registrations' => $registrations, 'policy' => $this->clearance->policy(), 'checks' => $this->clearance->check($ids),
            'names' => $this->students->names($registrations->pluck('student_id')->all()), 'offerings' => $catalog->offerings(), 'semesters' => $progress->current($ids),
        ]);
    }

    public function show(int $registration): View
    {
        $registration = ProgramEnrollment::findOrFail($registration);

        return view('financeaccounting::clearance.show', [
            'registration' => $registration, 'check' => $this->clearance->check([$registration->id])[$registration->id], 'policy' => $this->clearance->policy(),
            'student' => $this->students->names([$registration->student_id])[$registration->student_id] ?? null,
            'overrides' => FeeClearanceOverride::with('creator')->where('registration_id', $registration->id)->latest('id')->get(),
        ]);
    }

    public function policy(Request $request): RedirectResponse
    {
        $data = $request->validate(['action' => ['required', Rule::in(array_keys(FeeClearanceService::ACTIONS))]]);
        DB::transaction(function () use ($data, $request) {
            $old = $this->clearance->policy();
            if ($old === $data['action']) return;
            DB::table('fee_clearance_policies')->insert(['action' => $data['action'], 'created_by' => $request->user()->id, 'created_at' => now(), 'updated_at' => now()]);
            $this->audit->log('fee_clearance.policy_changed', 'Fee clearance policy changed.', null, ['old' => $old, 'new' => $data['action']]);
        });

        return back()->with('success', 'Fee clearance policy saved successfully.');
    }

    public function grant(Request $request, int $registration): RedirectResponse
    {
        $registration = ProgramEnrollment::findOrFail($registration);
        $data = $request->validate(['valid_until' => ['required', 'date_format:Y-m-d', 'after_or_equal:today'], 'reason' => ['required', 'string', 'max:1000']]);
        DB::transaction(function () use ($registration, $data, $request) {
            $override = FeeClearanceOverride::create($data + ['registration_id' => $registration->id, 'created_by' => $request->user()->id]);
            $this->audit->log('fee_clearance.override_granted', 'Fee clearance override granted.', $override, $data + ['registration_id' => $registration->id]);
        });

        return back()->with('success', 'Fee clearance override granted.');
    }

    public function revoke(int $registration, int $override): RedirectResponse
    {
        DB::transaction(function () use ($registration, $override) {
            $override = FeeClearanceOverride::valid()->where('registration_id', $registration)->lockForUpdate()->findOrFail($override);
            $override->update(['revoked_at' => now()]);
            $this->audit->log('fee_clearance.override_revoked', 'Fee clearance override revoked.', $override, ['registration_id' => $registration]);
        });

        return back()->with('success', 'Fee clearance override revoked.');
    }
}

<?php

namespace Modules\Certificates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Certificates\Models\Certificate;
use Modules\Certificates\Models\ClearanceCheck;
use Modules\Certificates\Models\ClearanceDepartment;
use Modules\Certificates\Services\CertificateService;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Settings\Services\SettingsService;

/** Finds a student, and holds clearance and identity cards. */
class StudentClearanceController extends Controller
{
    public function __construct(private CertificateService $certificates, private RegistrationRoster $registrations) {}

    public function index(Request $request, ProgramCatalog $programs, StudentDirectory $students): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'program_id' => ['nullable', 'integer']]);
        $offerings = $programs->offerings();
        $search = mb_strtolower(trim($filters['search'] ?? ''));
        $matching = $search === '' ? [] : array_flip($students->matching($search));
        $ids = ($filters['program_id'] ?? null) ? [(int) $filters['program_id']] : $offerings->keys()->all();
        $found = $this->registrations->forPrograms($ids)->where('status', '!=', 'pending')
            ->filter(fn ($registration) => $search === '' || isset($matching[$registration->student_id]) || Str::contains(mb_strtolower($registration->college_roll_number.' '.$registration->roll_no.' '.$registration->registration_no), $search))
            ->sortBy('college_roll_number');
        $size = (int) setting('rows_per_page', 15);
        $page = LengthAwarePaginator::resolveCurrentPage();
        $people = $this->certificates->describe($found->forPage($page, $size));
        $departments = ClearanceDepartment::where('is_active', true)->pluck('id');

        return view('certificates::students.index', [
            'people' => new LengthAwarePaginator($people, $found->count(), $size, $page, ['path' => $request->url(), 'query' => $request->query()]), 'programs' => $offerings, 'filters' => $filters, 'departments' => $departments->count(),
            'cleared' => ClearanceCheck::whereIn('registration_id', $people->keys())->whereIn('department_id', $departments)->groupBy('registration_id')->selectRaw('registration_id, COUNT(*) AS total')->pluck('total', 'registration_id'),
        ]);
    }

    public function show(FeeClearance $fees, int $registration): View
    {
        return view('certificates::students.show', [
            'person' => $this->person($registration), 'clearance' => $this->certificates->clearance($registration), 'fee' => $fees->check([$registration])[$registration] ?? null,
            'certificates' => Certificate::with('type')->where('registration_id', $registration)->latest('id')->get(),
        ]);
    }

    public function clear(Request $request, int $registration, int $department): RedirectResponse
    {
        $data = $request->validate(['remarks' => ['nullable', 'string', 'max:255']]);
        $this->person($registration);
        ClearanceDepartment::where('is_active', true)->findOrFail($department);
        ClearanceCheck::updateOrCreate(['registration_id' => $registration, 'department_id' => $department], ['remarks' => $data['remarks'] ?? null, 'cleared_by' => $request->user()->id]);

        return back()->with('success', 'Clearance recorded.');
    }

    public function undo(int $registration, int $department): RedirectResponse
    {
        ClearanceCheck::where(['registration_id' => $registration, 'department_id' => $department])->delete();

        return back()->with('success', 'Clearance withdrawn.');
    }

    public function programCards(SettingsService $settings, int $program): View
    {
        return $this->cards($settings, $this->registrations->forPrograms([$program])->where('status', 'active')->sortBy('college_roll_number'));
    }

    public function card(SettingsService $settings, int $registration): View
    {
        $person = $this->person($registration);
        abort_if($person->registration->status !== 'active', 404);

        return $this->cards($settings, collect([$person->registration]));
    }

    private function cards(SettingsService $settings, Collection $registrations): View
    {
        return view('certificates::students.cards', ['people' => $this->certificates->describe($registrations), 'institution' => $settings->institution(), 'logo' => $settings->logoDataUri()]);
    }

    private function person(int $registration): object
    {
        $person = $this->certificates->people([$registration])->first() ?? abort(404);
        abort_if($person->registration->status === 'pending', 404);

        return $person;
    }
}

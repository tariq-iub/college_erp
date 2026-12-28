<?php

namespace Modules\Scholarships\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Scholarships\Models\ScholarshipAward;
use Modules\Scholarships\Models\ScholarshipType;
use Modules\Scholarships\Services\ScholarshipService;

/** Scholarship types, and the students who hold them. */
class AwardController extends Controller
{
    public function __construct(private ScholarshipService $scholarships, private ProgramCatalog $programs) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'status' => ['nullable', 'in:active,stopped']]);
        $search = mb_strtolower(trim($filters['search'] ?? ''));
        $found = $search === '' ? null : $this->scholarships->people(ScholarshipAward::distinct()->pluck('registration_id'))->filter(fn ($person) => Str::contains(mb_strtolower($person->name.' '.$person->roll), $search))->keys();
        $awards = ScholarshipAward::with('type')->withSum(['postings as posted' => fn ($query) => $query->whereNull('reversed_at')], 'amount')->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($found, fn ($query) => $query->whereIn('registration_id', $found))->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();

        return view('scholarships::awards.index', ['awards' => $awards, 'people' => $this->scholarships->people($awards->pluck('registration_id')), 'types' => ScholarshipType::orderBy('name')->get(), 'filters' => $filters]);
    }

    public function create(Request $request, RegistrationRoster $registrations, StudentDirectory $students): View
    {
        $program = (int) ($request->validate(['program_id' => ['nullable', 'integer']])['program_id'] ?? 0);
        $people = $program ? $registrations->forPrograms([$program])->where('status', 'active')->sortBy('college_roll_number') : collect();

        return view('scholarships::awards.create', ['programs' => $this->programs->offerings(), 'program' => $program, 'people' => $people, 'names' => $students->names($people->pluck('student_id')->all()), 'types' => ScholarshipType::where('is_active', true)->orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'type_id' => ['required', 'integer'], 'registration_id' => ['required', 'integer'], 'from_semester' => ['required', 'integer', 'between:1,20'],
            'to_semester' => ['nullable', 'integer', 'gte:from_semester', 'max:20'], 'note' => ['nullable', 'string', 'max:255'],
        ]);
        $award = $this->scholarships->award((int) $data['type_id'], (int) $data['registration_id'], (int) $data['from_semester'], isset($data['to_semester']) ? (int) $data['to_semester'] : null, $data['note'] ?? null, $request->user()->id);

        return redirect()->route('scholarships.awards.show', $award)->with('success', 'Scholarship awarded.');
    }

    public function show(int $award): View
    {
        $award = ScholarshipAward::with(['type', 'postings' => fn ($query) => $query->latest('id')])->findOrFail($award);

        return view('scholarships::awards.show', ['award' => $award, 'person' => $this->scholarships->people([$award->registration_id])->first()]);
    }

    public function stop(Request $request, int $award): RedirectResponse
    {
        $this->scholarships->stop($award, $request->validate(['reason' => ['required', 'string', 'max:255']])['reason']);

        return back()->with('success', 'Scholarship stopped.');
    }

    public function saveType(Request $request, ?int $type = null): RedirectResponse
    {
        $type = $type ? ScholarshipType::findOrFail($type) : new ScholarshipType;
        $data = $request->validateWithBag('type', [
            'name' => ['required', 'string', 'max:100', Rule::unique('scholarship_types')->ignore($type)], 'kind' => ['required', Rule::in(array_keys(ScholarshipType::KINDS))],
            'value' => ['required', 'integer', 'min:1', $request->input('kind') === 'percent' ? 'max:100' : 'max:9999999999'],
        ]);
        $type->fill($data + ['is_active' => $request->boolean('is_active')])->save();

        return back()->with('success', 'Scholarship type saved successfully.');
    }
}

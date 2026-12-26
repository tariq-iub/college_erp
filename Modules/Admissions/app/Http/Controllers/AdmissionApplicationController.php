<?php

namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Rules\UniqueNormalizedCnic;
use App\Support\MaskedNumberSearch;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Models\AdmissionApplication;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Services\AdmissionService;
use Modules\FinanceAccounting\Contracts\ProvisionalRegistrations;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;

class AdmissionApplicationController extends Controller
{
    public function __construct(private AdmissionService $admissions, private ProgramCatalog $catalog) {}

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'session_id' => ['nullable', 'integer', 'min:1'],
            'status' => ['nullable', Rule::in(array_keys(AdmissionApplication::STATUSES))],
        ]);
        $search = trim($filters['search'] ?? '');
        $offerings = $this->catalog->offerings();
        $applications = AdmissionApplication::with('student')
            ->when($search !== '', fn ($query) => $query->whereHas('student', fn ($query) => $query->withTrashed()->where(function ($query) use ($search) {
                $query->whereNameMatches($search)->orWhere('cnic', 'like', "%{$search}%")->orWhere('contact_no', 'like', "%{$search}%");
                MaskedNumberSearch::addAlternatives($query, $search, ['cnic', 'contact_no']);
            })))
            ->when($filters['session_id'] ?? null, fn ($query, $session) => $query->whereIn('session_program_id', $offerings->where('session_id', (int) $session)->pluck('id')))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $sessions = $offerings->pluck('session', 'session_id')->sort();

        return view('admissions::admission-applications.index', compact('applications', 'offerings', 'sessions', 'filters'));
    }

    public function create(Request $request): View
    {
        $inquiry = $request->filled('inquiry') ? AdmissionInquiry::with('programs')->findOrFail((int) $request->query('inquiry')) : null;
        $student = $inquiry ? $this->admissions->studentFor($inquiry) : null;
        $students = $inquiry ? collect() : Student::orderBy('first_name')->orderBy('last_name')->get(['id', 'first_name', 'last_name', 'cnic']);
        $offerings = $this->catalog->offerings()->where('is_open', true)->when($inquiry, fn ($offerings) => $offerings->where('session_id', $inquiry->session_id));
        $interests = $inquiry?->programs->modelKeys() ?? [];
        $preferred = $offerings->whereIn('program_id', $interests)->first()?->id;

        return view('admissions::admission-applications.create', compact('inquiry', 'student', 'students', 'offerings', 'interests', 'preferred'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'admission_inquiry_id' => ['nullable', 'integer', Rule::exists('admission_inquiries', 'id')->withoutTrashed()],
            'session_program_id' => ['required', 'integer', Rule::in($this->catalog->offerings()->where('is_open', true)->pluck('id'))],
            'remarks' => ['nullable', 'string', 'max:1000'],
        ], ['session_program_id.in' => 'Select a program that is open for admission.']);
        $inquiry = isset($data['admission_inquiry_id']) ? AdmissionInquiry::findOrFail($data['admission_inquiry_id']) : null;
        $student = $inquiry ? $this->admissions->studentFor($inquiry) : null;
        if ($student?->trashed()) {
            throw ValidationException::withMessages(['admission_inquiry_id' => 'A deleted student has this CNIC. Restore the student from the Student Directory first.']);
        }

        $applicant = $student?->id ?? ($inquiry
            ? $request->validate([
                'first_name' => ['required', 'string', 'max:255'],
                'last_name' => ['nullable', 'string', 'max:255'],
                'father_name' => ['required', 'string', 'max:255'],
                'cnic' => ['required', 'string', 'regex:/^\d{5}-\d{7}-\d$/', 'unique:students,cnic', new UniqueNormalizedCnic('students')],
                'dob' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
                'gender' => ['required', 'in:Male,Female,Other'],
                'contact_no' => ['required', 'string', 'max:20'],
                'email' => ['nullable', 'email', 'max:255'],
            ])
            : (int) $request->validate(['student_id' => ['required', 'integer', Rule::exists('students', 'id')->withoutTrashed()]])['student_id']);
        $application = $this->admissions->apply($applicant, (int) $data['session_program_id'], $inquiry?->id, $data['remarks'] ?? null, $request->user()->id);

        return redirect()->route('admission-applications.show', $application)->with('success', 'Admission application created successfully.');
    }

    public function show(AdmissionApplication $admissionApplication, ProvisionalRegistrations $registrations, RegistrationFinance $finance): View
    {
        $application = $admissionApplication->load(['student.academics', 'inquiry']);
        $tests = $application->student->admissionTests()->with('program')->get();
        $documents = $application->student->documents()->count();
        $offering = $this->catalog->offerings()->get($application->session_program_id);
        $filled = $finance->occupiedSeats([$application->session_program_id])[$application->session_program_id];
        $registration = $application->registration_id ? $registrations->summary($application->registration_id) : null;

        return view('admissions::admission-applications.show', compact('application', 'tests', 'documents', 'offering', 'filled', 'registration'));
    }

    public function offer(Request $request, int $application): RedirectResponse
    {
        $data = $request->validate(['offer_expires_on' => ['required', 'date', 'after_or_equal:today']]);
        $this->admissions->offer($application, $data['offer_expires_on']);

        return back()->with('success', 'Offer saved successfully.');
    }

    public function accept(int $application): RedirectResponse
    {
        $this->admissions->accept($application);

        return back()->with('success', 'Offer accepted. A seat is held and Finance can now bill the admission fee.');
    }

    public function confirm(Request $request, int $application): RedirectResponse
    {
        $data = $request->validate(['confirmation_reason' => ['required', 'string', 'max:1000']]);
        $this->admissions->confirmManually($application, $data['confirmation_reason']);

        return back()->with('success', 'Admission confirmed successfully.');
    }

    public function close(Request $request, int $application): RedirectResponse
    {
        $data = $request->validate(['outcome' => ['required', 'in:rejected,withdrawn'], 'reason' => ['required', 'string', 'max:1000']]);
        $balance = $this->admissions->close($application, $data['outcome'], $data['reason']);
        $message = 'Application '.$data['outcome'].'.';
        if ($balance > 0) $message .= ' '.format_currency($balance).' remains on the student ledger for Finance to clear.';

        return back()->with('success', $message);
    }
}

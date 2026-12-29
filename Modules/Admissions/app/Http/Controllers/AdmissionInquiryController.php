<?php

namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Services\AdmissionService;

class AdmissionInquiryController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $sessionId = filter_var($request->input('session_id'), FILTER_VALIDATE_INT) ?: null;
        $programId = filter_var($request->input('program_id'), FILTER_VALIDATE_INT) ?: null;

        $inquiries = AdmissionInquiry::query()
            ->with(['session', 'programs', 'student'])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->where('student_name', 'like', "%{$search}%")
                        ->orWhere('father_name', 'like', "%{$search}%")
                        ->orWhere('cnic', 'like', "%{$search}%")
                        ->orWhere('contact_number', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->when($sessionId, fn ($query) => $query->where('session_id', $sessionId))
            ->when($programId, fn ($query) => $query->whereHas('programs', fn ($programQuery) => $programQuery->where('programs.id', $programId)))
            ->latest()
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();

        $sessions = AcademicSession::withTrashed()->orderByDesc('id')->get();
        $programs = CatalogProgram::withTrashed()->orderBy('title')->get();

        return view('admissions::admission-inquiries.index', compact(
            'inquiries',
            'sessions',
            'programs',
            'search',
            'sessionId',
            'programId',
        ));
    }

    public function create(): View
    {
        $session = $this->currentSession();
        $programs = $session ? $this->programsForSession($session->id) : collect();
        $admissionInquiry = new AdmissionInquiry();
        $selectedProgramIds = [];

        return view('admissions::admission-inquiries.create', compact(
            'session',
            'programs',
            'admissionInquiry',
            'selectedProgramIds',
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $session = $this->currentSession();

        if (! $session) {
            throw ValidationException::withMessages([
                'session_id' => 'No active academic session is available. Set a current active session before creating an admission inquiry.',
            ]);
        }

        $data = $this->validated($request);
        $programIds = $this->validatedProgramIds($session->id, $data['programs']);

        $inquiry = DB::transaction(function () use ($data, $programIds, $session) {
            $inquiry = AdmissionInquiry::create([
                'session_id' => $session->id,
                'student_name' => $data['student_name'],
                'father_name' => $data['father_name'],
                'cnic' => $data['cnic'],
                'contact_number' => $data['contact_number'],
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            $inquiry->programs()->sync($programIds);

            return $inquiry;
        });

        return redirect()
            ->route('admission-inquiries.show', $inquiry)
            ->with('success', 'Admission inquiry created successfully.');
    }

    public function show(AdmissionInquiry $admissionInquiry): View
    {
        $admissionInquiry->load(['session', 'programs', 'student']);

        return view('admissions::admission-inquiries.show', compact('admissionInquiry'));
    }

    public function edit(AdmissionInquiry $admissionInquiry): View
    {
        $admissionInquiry->load(['session', 'programs']);

        $selectedProgramIds = $admissionInquiry->programs->pluck('id')->all();
        $programs = $this->programsForSession($admissionInquiry->session_id, $selectedProgramIds);
        $session = $admissionInquiry->session;

        return view('admissions::admission-inquiries.edit', compact(
            'admissionInquiry',
            'session',
            'programs',
            'selectedProgramIds',
        ));
    }

    public function update(Request $request, AdmissionInquiry $admissionInquiry): RedirectResponse
    {
        $data = $this->validated($request);
        $existingProgramIds = $admissionInquiry->programs()->pluck('programs.id')->all();
        $programIds = $this->validatedProgramIds($admissionInquiry->session_id, $data['programs'], $existingProgramIds);

        DB::transaction(function () use ($admissionInquiry, $data, $programIds) {
            $admissionInquiry->update([
                'student_name' => $data['student_name'],
                'father_name' => $data['father_name'],
                'cnic' => $data['cnic'],
                'contact_number' => $data['contact_number'],
                'email' => $data['email'] ?? null,
                'address' => $data['address'] ?? null,
            ]);

            $admissionInquiry->programs()->sync($programIds);
        });

        return redirect()
            ->route('admission-inquiries.show', $admissionInquiry)
            ->with('success', 'Admission inquiry updated successfully.');
    }

    /** Create the student in the Students Directory from the inquiry. */
    public function apply(Request $request, AdmissionInquiry $admissionInquiry, AdmissionService $admissions): RedirectResponse
    {
        try {
            $student = $admissions->apply($admissionInquiry->id);
        } catch (ValidationException $exception) {
            return back()->with('error', $exception->getMessage());
        }

        $redirect = $request->user()->canAccessRoute('students.index')
            ? redirect()->route('students.index', ['search' => $student->cnic])
            : redirect()->route('admission-inquiries.show', $admissionInquiry);

        return $redirect->with('success', "{$admissionInquiry->student_name} is now in the Students Directory. Edit the student to add the date of birth, gender, and other details.");
    }

    private function validated(Request $request): array
    {
        return $request->validate([
            'student_name' => ['required', 'string', 'max:255'],
            'father_name' => ['required', 'string', 'max:255'],
            'cnic' => ['required', 'string', 'regex:/^\d{5}-\d{7}-\d{1}$/'],
            'contact_number' => ['required', 'string', 'regex:/^(?:03\d{2}-\d{7}|03\d{9})$/'],
            'email' => ['nullable', 'email', 'max:255'],
            'address' => ['nullable', 'string', 'max:2000'],
            'programs' => ['required', 'array', 'min:1'],
            'programs.*' => ['integer', 'distinct', Rule::exists('programs', 'id')->withoutTrashed()],
        ], [
            'student_name.required' => 'Student name is required.',
            'father_name.required' => 'Father name is required.',
            'cnic.required' => 'CNIC is required.',
            'cnic.regex' => 'Enter the CNIC in the format 31303-1234567-1.',
            'contact_number.required' => 'Contact number is required.',
            'contact_number.regex' => 'Enter the contact number in the format 0300-1234567 or 03001234567.',
            'programs.required' => 'Select at least one interested program.',
            'programs.min' => 'Select at least one interested program.',
            'programs.*.exists' => 'One or more selected programs are no longer available.',
        ]);
    }

    /**
     * @param  array<int, int|string>  $programIds
     * @param  array<int, int|string>  $existingProgramIds
     * @return array<int, int>
     */
    private function validatedProgramIds(int $sessionId, array $programIds, array $existingProgramIds = []): array
    {
        $selectedIds = array_values(array_unique(array_map('intval', $programIds)));
        $availableIds = $this->programsForSession($sessionId, $existingProgramIds)
            ->pluck('id')
            ->map(fn ($id) => (int) $id)
            ->all();

        if (array_diff($selectedIds, $availableIds) !== []) {
            throw ValidationException::withMessages([
                'programs' => 'Selected programs must be registered under the academic session.',
            ]);
        }

        return $selectedIds;
    }

    private function currentSession(): ?AcademicSession
    {
        $activeSessions = AcademicSession::query()->where('is_active', true);

        return (clone $activeSessions)
            ->where('is_current', true)
            ->orderByDesc('id')
            ->first()
            ?? (clone $activeSessions)
                ->whereDate('start_date', '<=', today())
                ->whereDate('end_date', '>=', today())
                ->orderByDesc('id')
                ->first()
            ?? $activeSessions->orderByDesc('id')->first();
    }

    /**
     * @param  array<int, int|string>  $includeIds
     * @return Collection<int, CatalogProgram>
     */
    private function programsForSession(int $sessionId, array $includeIds = []): Collection
    {
        $programs = SessionProgram::query()
            ->with('program')
            ->where('academic_session_id', $sessionId)
            ->where('is_active', true)
            ->get()
            ->pluck('program')
            ->filter(fn ($program) => $program && ! $program->trashed() && $program->is_active);

        if ($includeIds !== []) {
            $included = CatalogProgram::withTrashed()
                ->whereIn('id', array_map('intval', $includeIds))
                ->get();

            $programs = $programs->merge($included);
        }

        return $programs
            ->unique('id')
            ->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)
            ->values();
    }
}

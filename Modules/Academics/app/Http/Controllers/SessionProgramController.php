<?php

namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\DataLibrary\Models\University;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SessionProgramController extends Controller
{
    public function index(Request $request, RegistrationFinance $registrations): View
    {
        $search = $request->input('search');
        $affiliation = $request->validate(['affiliation' => ['nullable', 'in:renewal_due,expired,none']])['affiliation'] ?? null;

        $sessionPrograms = SessionProgram::with(['academicSession', 'program', 'university', 'media', 'currentAffiliation'])
            ->when($affiliation === 'none', fn ($query) => $query->whereDoesntHave('affiliationRecords', fn ($q) => $q->where('status', 'approved')))
            ->when($affiliation === 'expired', fn ($query) => $query->whereHas('currentAffiliation', fn ($q) => $q->expired()))
            ->when($affiliation === 'renewal_due', fn ($query) => $query->whereHas('currentAffiliation', fn ($q) => $q->renewalDue()))
            ->when($request->boolean('show_deleted'), fn ($query) => $query->withTrashed())
            ->when($search, function ($query, $search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery->whereHas('academicSession', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })->orWhereHas('program', function ($q) use ($search) {
                        $q->where('title', 'like', "%{$search}%")
                            ->orWhere('code', 'like', "%{$search}%");
                    })->orWhereHas('university', function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    });
                });
            })
            ->latest()
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();
        $occupiedSeats = $registrations->occupiedSeats($sessionPrograms->modelKeys());

        return view('academics::session-programs.index', compact('sessionPrograms', 'search', 'affiliation', 'occupiedSeats'));
    }

    public function create(): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = CatalogProgram::orderBy('title')->get();
        $universities = University::orderBy('name')->get();

        return view('academics::session-programs.create', compact('sessions', 'programs', 'universities'));
    }

    /** Shared by create and update. */
    private function letterRules(): array
    {
        return ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'];
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_session_id' => ['required', Rule::exists('academic_sessions', 'id')->withoutTrashed()],
            'program_id' => [
                'required',
                'exists:programs,id',
                Rule::unique('session_programs')->where(function ($query) use ($request) {
                    return $query->where('academic_session_id', $request->academic_session_id)
                        ->where('university_id', $request->university_id);
                }),
            ],
            'university_id' => ['required', 'exists:universities,id'],
            'allowed_seats' => ['required', 'integer', 'min:1', 'max:100000'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'letter' => $this->letterRules(),
        ], [
            'program_id.unique' => 'This program from the selected university is already assigned to this academic session.',
        ]);

        $storedFile = null;
        try {
            DB::transaction(function () use ($validated, $request, &$storedFile) {
                $sessionProgram = SessionProgram::create([
                    'academic_session_id' => $validated['academic_session_id'],
                    'program_id' => $validated['program_id'],
                    'university_id' => $validated['university_id'],
                    'allowed_seats' => $validated['allowed_seats'],
                    'remarks' => $validated['remarks'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);
                if ($request->hasFile('letter')) {
                    $storedFile = $sessionProgram->addMedia($request->file('letter'));
                }
            });
        } catch (Throwable $exception) {
            if ($storedFile) {
                $storedFile->deleteFile();
            }
            throw $exception;
        }

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Program assigned to academic session successfully.');
    }

    public function show(Request $request, SessionProgram $sessionProgram, RegistrationFinance $registrations): View
    {
        $sessionProgram->load(['academicSession' => fn ($query) => $query->withTrashed(), 'program', 'university', 'media']);
        $affiliations = $sessionProgram->affiliationRecords()->when($request->boolean('show_deleted'), fn ($query) => $query->withTrashed())->with(['media', 'creator'])->get();
        $occupiedSeats = $registrations->occupiedSeats([$sessionProgram->id])[$sessionProgram->id];

        return view('academics::session-programs.show', compact('sessionProgram', 'affiliations', 'occupiedSeats'));
    }

    public function letter(int $id, int $media): StreamedResponse
    {
        return SessionProgram::withTrashed()->findOrFail($id)->media()->findOrFail($media)->inlineResponse();
    }

    public function edit(SessionProgram $sessionProgram): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = CatalogProgram::orderBy('title')->get();
        $universities = University::orderBy('name')->get();
        $sessionProgram->load('media');

        return view('academics::session-programs.edit', compact('sessionProgram', 'sessions', 'programs', 'universities'));
    }

    public function update(Request $request, SessionProgram $sessionProgram, RegistrationFinance $registrations): RedirectResponse
    {
        $validated = $request->validate([
            'academic_session_id' => ['required', Rule::exists('academic_sessions', 'id')->withoutTrashed()],
            'program_id' => [
                'required',
                'exists:programs,id',
                Rule::unique('session_programs')
                    ->where(function ($query) use ($request) {
                        return $query->where('academic_session_id', $request->academic_session_id)
                            ->where('university_id', $request->university_id);
                    })
                    ->ignore($sessionProgram->id),
            ],
            'university_id' => ['required', 'exists:universities,id'],
            'allowed_seats' => ['required', 'integer', 'min:1', 'max:100000'],
            'remarks' => ['nullable', 'string', 'max:1000'],
            'is_active' => ['nullable', 'boolean'],
            'letter' => $this->letterRules(),
        ], [
            'program_id.unique' => 'This program from the selected university is already assigned to this academic session.',
        ]);

        $storedFile = null;
        try {
            DB::transaction(function () use ($sessionProgram, $validated, $request, $registrations, &$storedFile) {
                $sessionProgram = SessionProgram::whereKey($sessionProgram->id)->lockForUpdate()->firstOrFail();
                $occupied = $registrations->occupiedSeats([$sessionProgram->id])[$sessionProgram->id];
                if ($validated['allowed_seats'] < $occupied && ($sessionProgram->allowed_seats === 0 || $validated['allowed_seats'] < $sessionProgram->allowed_seats)) {
                    throw ValidationException::withMessages(['allowed_seats' => "Allowed seats cannot be reduced below the {$occupied} seats already filled."]);
                }
                $sessionProgram->update([
                    'academic_session_id' => $validated['academic_session_id'],
                    'program_id' => $validated['program_id'],
                    'university_id' => $validated['university_id'],
                    'allowed_seats' => $validated['allowed_seats'],
                    'remarks' => $validated['remarks'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);
                if ($request->hasFile('letter')) {
                    $sessionProgram->media()->where('collection_name', 'default')->update(['collection_name' => SessionProgram::PREVIOUS_LETTERS]);
                    $storedFile = $sessionProgram->addMedia($request->file('letter'));
                }
            });
        } catch (Throwable $exception) {
            if ($storedFile) {
                $storedFile->deleteFile();
            }
            throw $exception;
        }

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Session program updated successfully.');
    }

    public function destroy(SessionProgram $sessionProgram): RedirectResponse
    {
        $sessionProgram->delete();

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Session program deleted successfully.');
    }

    public function restore(int $id): RedirectResponse
    {
        SessionProgram::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Session program restored successfully.');
    }
}

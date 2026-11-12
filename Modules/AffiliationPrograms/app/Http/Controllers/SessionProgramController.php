<?php

namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Modules\AffiliationPrograms\Models\AcademicSession;
use Modules\AffiliationPrograms\Models\Program;
use Modules\AffiliationPrograms\Models\SessionProgram;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SessionProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $sessionPrograms = SessionProgram::with(['academicSession', 'program'])
            ->when($search, function ($query, $search) {
                $query->whereHas('academicSession', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                })->orWhereHas('program', function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('affiliation-programs::session-programs.index', compact('sessionPrograms', 'search'));
    }

    public function create(): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = Program::orderBy('name')->get();

        return view('affiliation-programs::session-programs.create', compact('sessions', 'programs'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'program_id' => [
                'required',
                'exists:programs,id',
                Rule::unique('session_programs')->where(function ($query) use ($request) {
                    return $query->where('academic_session_id', $request->academic_session_id);
                }),
            ],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'program_id.unique' => 'This program is already assigned to the selected academic session.',
        ]);

        SessionProgram::create([
            'academic_session_id' => $validated['academic_session_id'],
            'program_id' => $validated['program_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Program assigned to academic session successfully.');
    }

    public function show(SessionProgram $sessionProgram): View
    {
        $sessionProgram->load(['academicSession', 'program']);

        return view('affiliation-programs::session-programs.show', compact('sessionProgram'));
    }

    public function edit(SessionProgram $sessionProgram): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = Program::orderBy('name')->get();

        return view('affiliation-programs::session-programs.edit', compact('sessionProgram', 'sessions', 'programs'));
    }

    public function update(Request $request, SessionProgram $sessionProgram): RedirectResponse
    {
        $validated = $request->validate([
            'academic_session_id' => ['required', 'exists:academic_sessions,id'],
            'program_id' => [
                'required',
                'exists:programs,id',
                Rule::unique('session_programs')
                    ->where(function ($query) use ($request) {
                        return $query->where('academic_session_id', $request->academic_session_id);
                    })
                    ->ignore($sessionProgram->id),
            ],
            'is_active' => ['nullable', 'boolean'],
        ], [
            'program_id.unique' => 'This program is already assigned to the selected academic session.',
        ]);

        $sessionProgram->update([
            'academic_session_id' => $validated['academic_session_id'],
            'program_id' => $validated['program_id'],
            'is_active' => $request->boolean('is_active'),
        ]);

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
}
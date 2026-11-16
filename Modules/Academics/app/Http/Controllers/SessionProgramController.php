<?php

namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\DataLibrary\Models\University;
use Throwable;

class SessionProgramController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->input('search');

        $sessionPrograms = SessionProgram::with(['academicSession', 'program', 'university', 'media'])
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
            ->paginate(10)
            ->withQueryString();

        return view('academics::session-programs.index', compact('sessionPrograms', 'search'));
    }

    public function create(): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = CatalogProgram::orderBy('title')->get();
        $universities = University::orderBy('name')->get();

        return view('academics::session-programs.create', compact('sessions', 'programs', 'universities'));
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
            'letter' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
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
                    $storedFile = $sessionProgram->addMedia($request->file('letter'))->file_name;
                }
            });
        } catch (Throwable $exception) {
            if ($storedFile) {
                Storage::disk('media')->delete($storedFile);
            }
            throw $exception;
        }

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Program assigned to academic session successfully.');
    }

    public function show(SessionProgram $sessionProgram): View
    {
        $sessionProgram->load(['academicSession', 'program', 'university', 'media']);

        return view('academics::session-programs.show', compact('sessionProgram'));
    }

    public function edit(SessionProgram $sessionProgram): View
    {
        $sessions = AcademicSession::orderByDesc('id')->get();
        $programs = CatalogProgram::orderBy('title')->get();
        $universities = University::orderBy('name')->get();
        $sessionProgram->load('media');

        return view('academics::session-programs.edit', compact('sessionProgram', 'sessions', 'programs', 'universities'));
    }

    public function update(Request $request, SessionProgram $sessionProgram): RedirectResponse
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
            'letter' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ], [
            'program_id.unique' => 'This program from the selected university is already assigned to this academic session.',
        ]);

        $storedFile = null;
        $oldFiles = [];
        try {
            DB::transaction(function () use ($sessionProgram, $validated, $request, &$storedFile, &$oldFiles) {
                $sessionProgram = SessionProgram::whereKey($sessionProgram->id)->lockForUpdate()->firstOrFail();
                $sessionProgram->update([
                    'academic_session_id' => $validated['academic_session_id'],
                    'program_id' => $validated['program_id'],
                    'university_id' => $validated['university_id'],
                    'allowed_seats' => $validated['allowed_seats'],
                    'remarks' => $validated['remarks'] ?? null,
                    'is_active' => $request->boolean('is_active'),
                ]);
                if ($request->hasFile('letter')) {
                    $oldMedia = $sessionProgram->media()->get();
                    $storedFile = $sessionProgram->addMedia($request->file('letter'))->file_name;
                    $oldFiles = $oldMedia->pluck('file_name')->all();
                    $sessionProgram->media()->whereIn('id', $oldMedia->modelKeys())->delete();
                }
            });
        } catch (Throwable $exception) {
            if ($storedFile) {
                Storage::disk('media')->delete($storedFile);
            }
            throw $exception;
        }
        foreach ($oldFiles as $oldFile) {
            Storage::disk('media')->delete($oldFile);
        }

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Session program updated successfully.');
    }

    public function destroy(SessionProgram $sessionProgram): RedirectResponse
    {
        $files = DB::transaction(function () use ($sessionProgram) {
            $sessionProgram = SessionProgram::whereKey($sessionProgram->id)->lockForUpdate()->firstOrFail();
            $files = $sessionProgram->media()->pluck('file_name')->all();
            $sessionProgram->media()->delete();
            $sessionProgram->delete();
            return $files;
        });
        foreach ($files as $file) {
            Storage::disk('media')->delete($file);
        }

        return redirect()
            ->route('session-programs.index')
            ->with('success', 'Session program deleted successfully.');
    }
}
<?php

namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\AcademicSession;

class AcademicSessionController extends Controller
{
    public function index(Request $request)
    {
        $sessions = AcademicSession::query()
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();

        $trashedSessions = AcademicSession::onlyTrashed()
            ->when($request->search, fn ($query, $search) => $query->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")))
            ->latest('deleted_at')
            ->paginate((int) setting('rows_per_page', 15), ['*'], 'trashed_page')->withQueryString();

        return view('academics::academic-sessions.index', compact(
            'sessions',
            'trashedSessions'
        ));
    }

    public function create()
    {
        return view('academics::academic-sessions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', 'unique:academic_sessions,name'],
            'code' => ['required', 'string', 'max:50', 'unique:academic_sessions,code'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_current'] = $request->boolean('is_current');
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_current'] && !$data['is_active']) {
            throw ValidationException::withMessages([
                'is_current' => 'An inactive session cannot be the current session.',
            ]);
        }

        DB::transaction(function () use ($data) {
            if ($data['is_current']) {
                AcademicSession::where('is_current', true)
                    ->update(['is_current' => false]);
            }

            AcademicSession::create($data);
        });

        return redirect()->route('sessions.index')
            ->with('success', 'Academic session created successfully.');
    }

    public function show(AcademicSession $academicSession)
    {
        return view('academics::academic-sessions.show', compact('academicSession'));
    }

    public function edit(AcademicSession $academicSession)
    {
        return view('academics::academic-sessions.edit', compact('academicSession'));
    }

    public function update(Request $request, AcademicSession $academicSession)
    {
        $data = $request->validate([
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('academic_sessions', 'name')->ignore($academicSession->id),
            ],
            'code' => [
                'required', 'string', 'max:50',
                Rule::unique('academic_sessions', 'code')->ignore($academicSession->id),
            ],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'is_current' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $data['is_current'] = $request->boolean('is_current');
        $data['is_active'] = $request->boolean('is_active');

        if ($data['is_current'] && !$data['is_active']) {
            throw ValidationException::withMessages([
                'is_current' => 'An inactive session cannot be the current session.',
            ]);
        }

        DB::transaction(function () use ($data, $academicSession) {
            if ($data['is_current']) {
                AcademicSession::where('is_current', true)
                    ->where('id', '!=', $academicSession->id)
                    ->update(['is_current' => false]);
            }

            $academicSession->update($data);
        });

        return redirect()->route('sessions.index')
            ->with('success', 'Academic session updated successfully.');
    }

    public function destroy(AcademicSession $academicSession)
    {
        DB::transaction(function () use ($academicSession) {
            $academicSession->update(['is_current' => false]);
            $academicSession->delete();
        });

        return redirect()->route('sessions.index')
            ->with('success', 'Academic session moved to trash.');
    }

    public function restore($id)
    {
        $session = AcademicSession::onlyTrashed()->findOrFail($id);

        $session->restore();

        return back()->with('success', 'Academic session restored successfully.');
    }

    public function forceDelete($id)
    {
        $session = AcademicSession::onlyTrashed()->findOrFail($id);

        [$files, $outlines] = DB::transaction(function () use ($session) {
            $session = AcademicSession::onlyTrashed()->whereKey($session->id)->lockForUpdate()->firstOrFail();
            $files = [];
            $outlines = DB::table('session_program_courses')->join('session_programs', 'session_programs.id', '=', 'session_program_courses.session_program_id')->where('session_programs.academic_session_id', $session->id)->whereNotNull('session_program_courses.outline_attachment')->pluck('session_program_courses.outline_attachment')->all();
            foreach ($session->sessionPrograms()->lockForUpdate()->get() as $program) {
                $files = array_merge($files, $program->media()->pluck('file_name')->all());
                $program->media()->delete();
            }
            $session->forceDelete();
            return [$files, $outlines];
        });
        foreach ($files as $file) {
            Storage::disk('media')->delete($file);
        }
        foreach ($outlines as $outline) Storage::disk('local')->delete($outline);

        return back()->with('success', 'Academic session permanently deleted.');
    }
}

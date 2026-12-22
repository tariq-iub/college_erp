<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;

class AnnouncementController extends Controller
{
    public function index(Request $request): View
    {
        $data = $request->validate([
            'search' => 'nullable|string|max:255',
            'type' => 'nullable|in:' . implode(',', array_keys(Announcement::TYPES)),
            'status' => 'nullable|in:active,inactive',
        ]);

        $search = isset($data['search']) ? trim($data['search']) : '';
        $type = $data['type'] ?? null;
        $status = $data['status'] ?? null;

        $announcements = Announcement::query()
            ->with(['session', 'program', 'media'])
            ->withCount('students')
            ->when($search !== '', function ($query) use ($search) {
                $query->where(fn ($subQuery) => $subQuery->where('title', 'like', "%{$search}%")
                    ->orWhere('message', 'like', "%{$search}%"));
            })
            ->when($type, fn ($query, $value) => $query->where('type', $value))
            ->when($status, fn ($query, $value) => $query->where('is_active', $value === 'active'))
            ->orderByDesc('published_at')
            ->orderByDesc('id')
            ->paginate((int) setting('rows_per_page', 15))
            ->withQueryString();

        return view('admin.announcements.index', compact('announcements', 'search', 'type', 'status'));
    }

    public function create(): View
    {
        $announcement = new Announcement([
            'type' => 'announcement',
            'target_type' => 'all',
            'is_active' => true,
        ]);

        $sessionId = old('session_id');
        $sessionId = $sessionId !== null && $sessionId !== '' ? (int) $sessionId : null;
        $programId = old('program_id');
        $programId = $programId !== null && $programId !== '' ? (int) $programId : null;
        $selectedStudentIds = array_map('intval', (array) old('student_ids', []));

        $programs = $sessionId ? $this->programsForSession($sessionId, $programId ? [$programId] : []) : collect();
        $students = $sessionId ? $this->studentsFor($sessionId, $programId, $selectedStudentIds) : collect();

        return view('admin.announcements.create', $this->formData($announcement, $programs, $students, $selectedStudentIds));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $data) {
            $announcement = Announcement::create([
                'title' => $data['title'],
                'type' => $data['type'],
                'message' => $data['message'],
                'target_type' => $data['target_type'],
                'session_id' => $data['session_id'],
                'program_id' => $data['program_id'],
                'published_at' => $data['published_at'],
                'expires_at' => $data['expires_at'],
                'is_active' => $data['is_active'],
                'created_by' => $request->user()->id,
            ]);

            $announcement->students()->sync($data['student_ids']);

            if ($request->hasFile('attachment')) {
                $announcement->addMedia($request->file('attachment'), 'attachments');
            }
        });

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement created successfully.');
    }

    public function show(Announcement $announcement): View
    {
        $announcement->load(['session', 'program', 'creator', 'students', 'media'])->loadCount('students');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement): View
    {
        $announcement->load(['students', 'media']);

        $sessionId = old('session_id', $announcement->session_id);
        $sessionId = $sessionId !== null && $sessionId !== '' ? (int) $sessionId : null;
        $programId = old('program_id', $announcement->program_id);
        $programId = $programId !== null && $programId !== '' ? (int) $programId : null;
        $selectedStudentIds = array_map('intval', (array) old('student_ids', $announcement->students->pluck('id')->all()));

        $programs = $sessionId ? $this->programsForSession($sessionId, $programId ? [$programId] : []) : collect();
        $students = $sessionId ? $this->studentsFor($sessionId, $programId, $selectedStudentIds) : collect();

        return view('admin.announcements.edit', $this->formData($announcement, $programs, $students, $selectedStudentIds));
    }

    public function update(Request $request, Announcement $announcement): RedirectResponse
    {
        $data = $this->validated($request);

        DB::transaction(function () use ($request, $announcement, $data) {
            $announcement->update([
                'title' => $data['title'],
                'type' => $data['type'],
                'message' => $data['message'],
                'target_type' => $data['target_type'],
                'session_id' => $data['session_id'],
                'program_id' => $data['program_id'],
                'published_at' => $data['published_at'],
                'expires_at' => $data['expires_at'],
                'is_active' => $data['is_active'],
            ]);

            $announcement->students()->sync($data['student_ids']);

            if ($request->hasFile('attachment')) {
                $announcement->addMedia($request->file('attachment'), 'attachments');
            } elseif ($request->boolean('remove_attachment')) {
                $existing = $announcement->getFirstMedia('attachments');
                if ($existing) {
                    $announcement->deleteMedia($existing->id);
                }
            }
        });

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement updated successfully.');
    }

    public function destroy(Announcement $announcement): RedirectResponse
    {
        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Announcement deleted successfully.');
    }

    public function programs(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['nullable', 'integer', Rule::exists('academic_sessions', 'id')->withoutTrashed()],
        ]);

        if (empty($data['session_id'])) {
            return response()->json(['programs' => []]);
        }

        $programs = $this->programsForSession((int) $data['session_id'])
            ->map(fn (CatalogProgram $program) => [
                'id' => (int) $program->id,
                'title' => $program->title,
                'code' => $program->code,
                'label' => $program->title . ($program->code ? " ({$program->code})" : ''),
            ])
            ->values();

        return response()->json(['programs' => $programs]);
    }

    public function students(Request $request): JsonResponse
    {
        $data = $request->validate([
            'session_id' => ['nullable', 'integer', Rule::exists('academic_sessions', 'id')->withoutTrashed()],
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')->withoutTrashed()],
        ]);

        if (empty($data['session_id'])) {
            return response()->json(['students' => []]);
        }

        $students = $this->studentsFor(
            (int) $data['session_id'],
            ! empty($data['program_id']) ? (int) $data['program_id'] : null,
        )->map(fn (Student $student) => [
            'id' => (int) $student->id,
            'name' => trim($student->first_name . ' ' . $student->last_name),
            'cnic' => $student->cnic,
            'roll' => $student->enrollment_roll ?? null,
            'label' => trim($student->first_name . ' ' . $student->last_name)
                . ($student->enrollment_roll ? " ({$student->enrollment_roll})" : '')
                . ($student->cnic ? " — {$student->cnic}" : ''),
        ])->values();

        return response()->json(['students' => $students]);
    }

    private function formData(Announcement $announcement, Collection $programs, Collection $students, array $selectedStudentIds): array
    {
        return [
            'announcement' => $announcement,
            'sessions' => AcademicSession::query()->orderByDesc('id')->get(),
            'programs' => $programs,
            'students' => $students,
            'selectedStudentIds' => array_map('intval', $selectedStudentIds),
        ];
    }

    private function validated(Request $request): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'type' => ['required', Rule::in(array_keys(Announcement::TYPES))],
            'message' => ['required', 'string', 'max:65535'],
            'session_id' => ['nullable', 'integer', Rule::exists('academic_sessions', 'id')->withoutTrashed()],
            'program_id' => ['nullable', 'integer', Rule::exists('programs', 'id')->withoutTrashed()],
            'student_ids' => ['nullable', 'array'],
            'student_ids.*' => ['integer', 'distinct', Rule::exists('students', 'id')->withoutTrashed()],
            'published_at' => ['nullable', 'date'],
            'expires_at' => ['nullable', 'date'],
            'is_active' => ['nullable', 'boolean'],
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:2048',
            'remove_attachment' => ['nullable', 'boolean'],
        ];

        if ($request->filled('published_at')) {
            $rules['expires_at'][] = 'after_or_equal:published_at';
        }

        $validator = Validator::make($request->all(), $rules, [
            'title.required' => 'Title is required.',
            'type.required' => 'Type is required.',
            'type.in' => 'Select a valid announcement type.',
            'message.required' => 'Message is required.',
            'session_id.exists' => 'The selected session is no longer available.',
            'program_id.exists' => 'The selected program is no longer available.',
            'student_ids.*.exists' => 'One or more selected students are no longer available.',
            'expires_at.after_or_equal' => 'Expiry date must be on or after the published date.',
            'attachment.mimes' => 'Only JPG, JPEG, PNG, and PDF files are allowed.',
            'attachment.max' => 'File size must not exceed 2 MB.',
            'attachment.file' => 'The attachment must be a valid file.',
            'attachment.uploaded' => 'The attachment could not be uploaded. Please try again.',
        ]);

        $validator->after(function ($validator) use ($request) {
            $sessionId = $request->input('session_id');
            $programId = $request->input('program_id');
            $studentIds = array_values(array_unique(array_map('intval', (array) $request->input('student_ids', []))));

            if ($programId && ! $sessionId) {
                $validator->errors()->add('program_id', 'Select an academic session before selecting a program.');

                return;
            }

            if ($studentIds !== [] && ! $sessionId) {
                $validator->errors()->add('student_ids', 'Select an academic session before targeting specific students.');

                return;
            }

            if ($programId && $sessionId && ! $this->programBelongsToSession((int) $sessionId, (int) $programId)) {
                $validator->errors()->add('program_id', 'The selected program is not registered under the selected session.');
            }

            if ($studentIds !== [] && $sessionId) {
                $allowedIds = $this->studentsFor((int) $sessionId, $programId ? (int) $programId : null, $studentIds)
                    ->pluck('id')
                    ->map(fn ($id) => (int) $id)
                    ->all();

                if (array_diff($studentIds, $allowedIds) !== []) {
                    $validator->errors()->add('student_ids', 'Selected students must be enrolled in the chosen session and program.');
                }
            }
        });

        $validator->validate();

        $data = $validator->validated();
        $attachment = $request->file('attachment');

        if ($attachment && $attachment->getSize() > 2 * 1024 * 1024) {
            throw ValidationException::withMessages(['attachment' => 'File size must not exceed 2 MB.']);
        }

        $sessionId = ! empty($data['session_id']) ? (int) $data['session_id'] : null;
        $programId = ! empty($data['program_id']) ? (int) $data['program_id'] : null;
        $studentIds = array_values(array_unique(array_map('intval', $data['student_ids'] ?? [])));

        if (! $sessionId) {
            $programId = null;
            $studentIds = [];
        }

        $data['session_id'] = $sessionId;
        $data['program_id'] = $programId;
        $data['student_ids'] = $studentIds;
        $data['is_active'] = $request->boolean('is_active');
        $data['published_at'] = $data['published_at'] ?? null;
        $data['expires_at'] = $data['expires_at'] ?? null;
        $data['target_type'] = $studentIds !== []
            ? 'students'
            : ($programId ? 'program' : ($sessionId ? 'session' : 'all'));

        return $data;
    }

    private function programBelongsToSession(int $sessionId, int $programId): bool
    {
        return SessionProgram::query()
            ->where('academic_session_id', $sessionId)
            ->where('program_id', $programId)
            ->exists();
    }

    /**
     * @param  array<int, int>  $includeIds
     * @return Collection<int, CatalogProgram>
     */
    private function programsForSession(?int $sessionId, array $includeIds = []): Collection
    {
        if (! $sessionId) {
            return collect();
        }

        $programs = SessionProgram::query()
            ->with('program')
            ->where('academic_session_id', $sessionId)
            ->where('is_active', true)
            ->get()
            ->pluck('program')
            ->filter(fn ($program) => $program && ! $program->trashed() && $program->is_active);

        if ($includeIds !== []) {
            $included = CatalogProgram::withTrashed()->whereIn('id', array_map('intval', $includeIds))->get();
            $programs = $programs->merge($included);
        }

        return $programs
            ->unique('id')
            ->sortBy(fn (CatalogProgram $program) => mb_strtolower($program->title), SORT_NATURAL)
            ->values();
    }

    /**
     * @param  array<int, int>  $includeStudentIds
     * @return Collection<int, Student>
     */
    private function studentsFor(?int $sessionId, ?int $programId = null, array $includeStudentIds = []): Collection
    {
        if (! $sessionId) {
            return collect();
        }

        $enrollmentQuery = fn () => DB::table('program_enrollments')
            ->join('session_programs', 'session_programs.id', '=', 'program_enrollments.session_program_id')
            ->whereNull('program_enrollments.deleted_at')
            ->whereNull('session_programs.deleted_at')
            ->where('session_programs.academic_session_id', $sessionId)
            ->when($programId, fn ($query) => $query->where('session_programs.program_id', $programId));

        $students = Student::query()
            ->whereIn('id', $enrollmentQuery()->select('program_enrollments.student_id'))
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        $rolls = $enrollmentQuery()
            ->selectRaw('program_enrollments.student_id, MAX(program_enrollments.college_roll_number) as roll')
            ->groupBy('program_enrollments.student_id')
            ->pluck('roll', 'student_id');

        foreach ($students as $student) {
            $student->setAttribute('enrollment_roll', $rolls[$student->id] ?? null);
        }

        if ($includeStudentIds !== []) {
            $missing = Student::query()
                ->whereIn('id', array_map('intval', $includeStudentIds))
                ->whereNotIn('id', $students->pluck('id'))
                ->get();

            $students = $students->merge($missing);
        }

        return $students->unique('id')->values();
    }
}

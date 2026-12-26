<?php

namespace Modules\Academics\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\Section;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Academics\Services\SemesterService;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;

class StudentSemesterController extends Controller
{
    public const ACTIONS = [
        'start' => 'Start Semester',
        'promote' => 'Promote to Next Semester',
        'repeat' => 'Repeat Semester',
        'section' => 'Assign Section',
        'courses' => 'Register Courses',
    ];

    public function __construct(
        private SemesterService $semesters,
        private RegistrationRoster $roster,
        private StudentDirectory $students,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'session_id' => ['nullable', 'integer', 'min:1']]);
        $search = trim($filters['search'] ?? '');
        $programs = SessionProgram::with(['program', 'university', 'academicSession' => fn ($query) => $query->withTrashed()])
            ->when($search !== '', fn ($query) => $query->whereHas('program', fn ($query) => $query->where(fn ($query) => $query->where('title', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%"))))
            ->when($filters['session_id'] ?? null, fn ($query, $session) => $query->where('academic_session_id', $session))
            ->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();

        $active = $this->roster->forPrograms($programs->modelKeys())->where('status', 'active');
        $numbers = StudentSemester::current()->whereIn('registration_id', $active->keys())->pluck('semester_number', 'registration_id');
        $finished = StudentSemester::where('status', 'completed')->whereIn('registration_id', $active->keys())->pluck('registration_id')->flip();
        $counts = $active->groupBy('session_program_id')->map(fn ($registrations) => (object) [
            'students' => $registrations->count(),
            'semesters' => $registrations->map(fn ($registration) => $numbers[$registration->id] ?? null)->filter()->countBy()->sortKeys(),
            'not_started' => $registrations->filter(fn ($registration) => ! isset($numbers[$registration->id]) && ! isset($finished[$registration->id]))->count(),
        ]);
        $sessions = AcademicSession::withTrashed()->orderBy('name')->pluck('name', 'id');

        return view('academics::student-semesters.index', compact('programs', 'counts', 'sessions', 'filters'));
    }

    public function show(Request $request, SessionProgram $sessionProgram, FeeClearance $clearance): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'semester' => ['nullable', 'integer', 'min:0', 'max:255'], 'section_id' => ['nullable', 'integer', 'min:0']]);
        $sessionProgram->load(['program', 'university', 'academicSession' => fn ($query) => $query->withTrashed()]);
        $registrations = $this->roster->forPrograms([$sessionProgram->id])->whereNotIn('status', ['pending', 'dropped']);
        $names = $this->students->names($registrations->pluck('student_id')->all());
        $latest = StudentSemester::whereIn('registration_id', $registrations->keys())->with('section')
            ->withCount(['courses' => fn ($query) => $query->registered()])->withSum(['courses' => fn ($query) => $query->registered()], 'credit_hours')
            ->orderBy('id')->get()->keyBy('registration_id');

        $search = Str::lower(trim($filters['search'] ?? ''));
        $students = $registrations->map(fn ($registration) => (object) [
            'registration' => $registration, 'student' => $names[$registration->student_id] ?? null, 'semester' => $latest[$registration->id] ?? null,
        ])->filter(fn ($row) => ($search === '' || Str::contains(Str::lower(($row->student?->name).' '.$row->registration->college_roll_number), $search))
            && (! isset($filters['semester']) || ($filters['semester'] == 0 ? ! $row->semester : $row->semester?->status === 'current' && $row->semester->semester_number === (int) $filters['semester']))
            && (! isset($filters['section_id']) || (int) $row->semester?->section_id === (int) $filters['section_id']))
            ->sortBy(fn ($row) => [$row->semester?->semester_number ?? 0, $row->student?->name])->values();

        return view('academics::student-semesters.show', [
            'sessionProgram' => $sessionProgram,
            'students' => $students,
            'filters' => $filters,
            'clearance' => $clearance->check($students->pluck('registration.id')->all()),
            'semesterLimit' => $this->semesters->semesterLimit($sessionProgram),
            'sections' => Section::where('session_program_id', $sessionProgram->id)->orderBy('name')->get(),
            'sectionCounts' => $this->semesters->sectionCounts($registrations),
            'planCourses' => $sessionProgram->sessionProgramCourses()->whereHas('course', fn ($query) => $query->withoutTrashed()->where('is_active', true))->with('course')->get(),
        ]);
    }

    /** Apply one action to the selected students. */
    public function apply(Request $request, SessionProgram $sessionProgram): RedirectResponse
    {
        $data = $request->validate([
            'action' => ['required', Rule::in(array_keys(self::ACTIONS))],
            'students' => ['required', 'array'],
            'students.*' => ['required', 'integer', 'min:0'],
            'semester_number' => ['exclude_unless:action,start', 'required', 'integer', 'min:1', 'max:255'],
            'section_id' => ['exclude_unless:action,start,section', 'nullable', 'integer'],
            'date' => ['exclude_unless:action,start,promote,repeat', 'required', 'date_format:Y-m-d'],
            'course_id' => ['exclude_unless:action,courses', 'nullable', 'integer'],
        ], ['students.required' => 'Select at least one student.']);
        $id = $sessionProgram->id;
        $selected = array_map('intval', $data['students']);
        $user = $request->user()->id;
        $section = isset($data['section_id']) ? (int) $data['section_id'] : null;
        $count = fn (int $number, string $noun = 'student') => $number.' '.Str::plural($noun, $number);

        $message = match ($data['action']) {
            'start' => $count($this->semesters->start($id, $selected, (int) $data['semester_number'], $section, $data['date'], $user)).' started in semester '.$data['semester_number'].'.',
            'repeat' => $count($this->semesters->repeat($id, $selected, $data['date'], $user)).' will repeat the semester.',
            'section' => 'Section updated for '.$count($this->semesters->assignSection($id, $selected, $section)).'.',
            'courses' => $count($this->semesters->registerCourses($id, $selected, isset($data['course_id']) ? (int) $data['course_id'] : null), 'course registration').' added.',
            'promote' => (function () use ($id, $selected, $data, $user, $count) {
                $result = $this->semesters->promote($id, $selected, $data['date'], $user);

                return trim(($result['promoted'] ? $count($result['promoted']).' promoted. ' : '').($result['completed'] ? $count($result['completed']).' completed the final semester. ' : '').($result['unpaid'] ? $count($result['unpaid']).' of them '.($result['unpaid'] === 1 ? 'has' : 'have').' unpaid fees.' : ''));
            })(),
        };

        return back()->with('success', $message);
    }

    public function student(int $registration): View
    {
        $registration = $this->roster->find($registration) ?? abort(404);
        $sessionProgram = SessionProgram::withTrashed()->with(['program', 'university', 'academicSession' => fn ($query) => $query->withTrashed()])->findOrFail($registration->session_program_id);
        $semesters = StudentSemester::where('registration_id', $registration->id)->with(['section', 'courses.course'])->latest('id')->get();
        $current = $semesters->firstWhere('status', 'current');
        $canChange = $current && $registration->status === 'active' && ! $sessionProgram->trashed();
        $planned = $sessionProgram->sessionProgramCourses()->pluck('semester_number', 'course_id');
        $courses = $canChange
            ? Course::where('is_active', true)->whereNotIn('id', $current->courses->where('status', 'registered')->pluck('course_id'))->orderBy('course_code')->get()->sortBy(fn ($course) => $planned[$course->id] ?? 999)->values()
            : collect();

        return view('academics::student-semesters.student', [
            'registration' => $registration, 'student' => $this->students->names([$registration->student_id])[$registration->student_id] ?? null,
            'sessionProgram' => $sessionProgram, 'semesters' => $semesters, 'current' => $current, 'canChange' => $canChange,
            'courses' => $courses, 'planned' => $planned,
        ]);
    }

    public function addCourse(Request $request, int $registration): RedirectResponse
    {
        $data = $request->validate(['semester_id' => ['required', 'integer', 'min:1'], 'course_id' => ['required', 'integer']]);
        $record = $this->roster->find($registration) ?? abort(404);
        $added = $this->semesters->registerCourses($record->session_program_id, [$registration => (int) $data['semester_id']], (int) $data['course_id']);

        return $added ? back()->with('success', 'Course registered successfully.') : back()->with('error', 'This course is already registered.');
    }

    public function dropCourse(int $registration, int $course): RedirectResponse
    {
        $this->semesters->dropCourse($registration, $course);

        return back()->with('success', 'Course dropped successfully.');
    }

    public function undo(int $registration, int $semester): RedirectResponse
    {
        $this->semesters->undo($registration, $semester);

        return back()->with('success', 'Last semester change undone.');
    }

    public function saveSection(Request $request, SessionProgram $sessionProgram, ?int $section = null): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:50', Rule::unique('sections')->where('session_program_id', $sessionProgram->id)->ignore($section)],
            'capacity' => ['nullable', 'integer', 'min:1', 'max:1000'],
        ], ['name.unique' => 'This program already has a section with this name.']);
        $this->semesters->saveSection($sessionProgram->id, $section, ['name' => $data['name'], 'capacity' => isset($data['capacity']) ? (int) $data['capacity'] : null]);

        return back()->with('success', 'Section saved successfully.');
    }

    public function deleteSection(SessionProgram $sessionProgram, int $section): RedirectResponse
    {
        $this->semesters->deleteSection($sessionProgram->id, $section);

        return back()->with('success', 'Section deleted successfully.');
    }
}

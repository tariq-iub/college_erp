<?php

namespace Modules\Teaching\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\Teaching\Models\ClassSlot;
use Modules\Teaching\Models\TeachingClass;
use Modules\Teaching\Services\ClassService;

/** Class allocation and timetable periods, managed by the academic office. */
class ClassController extends Controller
{
    public function __construct(
        private ClassService $classes,
        private ProgramCatalog $programs,
        private CourseRoster $courses,
        private TeacherDirectory $teachers,
    ) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['program_id' => ['nullable', 'integer'], 'teacher_id' => ['nullable', 'integer'], 'status' => ['nullable', 'in:open,closed']]);
        $classes = TeachingClass::with('slots')
            ->when($filters['program_id'] ?? null, fn ($query, $id) => $query->where('session_program_id', $id))
            ->when($filters['teacher_id'] ?? null, fn ($query, $id) => $query->where('teacher_id', $id))
            ->when($filters['status'] ?? null, fn ($query, $status) => $status === 'open' ? $query->whereNull('closed_at') : $query->whereNotNull('closed_at'))
            ->latest('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();

        return view('teaching::classes.index', [
            'classes' => $classes, 'details' => $this->classes->describe($classes->getCollection()), 'filters' => $filters,
            'programs' => $this->programs->offerings(), 'teachers' => $this->teachers->names(TeachingClass::distinct()->pluck('teacher_id')->all()),
        ]);
    }

    public function create(Request $request): View
    {
        $data = $request->validate(['program_id' => ['nullable', 'integer'], 'semester' => ['nullable', 'integer', 'min:1', 'max:255']]);
        $programs = $this->programs->offerings()->where('is_open', true);
        $program = $programs->get((int) ($data['program_id'] ?? 0));
        $semester = (int) ($data['semester'] ?? 1);
        $existing = $program ? TeachingClass::where('session_program_id', $program->id)->where('semester_number', $semester)->whereDate('ends_on', '>=', today())->get() : collect();

        return view('teaching::classes.create', [
            'programs' => $programs, 'program' => $program, 'semester' => $semester,
            'semesters' => $programs->map(fn ($program) => $this->programs->semesterCount($program->id)),
            'courses' => $program ? $this->courses->semesterCourses($program->id, $semester) : [],
            'sections' => $program ? $this->courses->sections($program->id) : [],
            'teachers' => $this->teachers->active(), 'existing' => $existing->groupBy('course_id'), 'details' => $this->classes->describe($existing),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'session_program_id' => ['required', 'integer', Rule::in($this->programs->offerings()->where('is_open', true)->keys())],
            'semester_number' => ['required', 'integer', 'min:1', 'max:255'], 'section_id' => ['nullable', 'integer'],
            'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after:starts_on'],
            'teachers' => ['required', 'array'], 'teachers.*' => ['nullable', 'integer'],
        ]);
        $teachers = array_map('intval', array_filter($data['teachers']));
        if ($teachers === []) return back()->withInput()->withErrors(['teachers' => 'Select a teacher for at least one course.']);
        $count = $this->classes->allocate((int) $data['session_program_id'], (int) $data['semester_number'], isset($data['section_id']) ? (int) $data['section_id'] : null, $teachers, $data['starts_on'], $data['ends_on'], $request->user()->id);

        return redirect()->route('teaching.classes.index', ['program_id' => $data['session_program_id']])->with('success', $count.' '.Str::plural('class', $count).' allocated.');
    }

    public function edit(int $class): View
    {
        $class = TeachingClass::with('slots')->findOrFail($class);
        $teachers = array_map(fn ($teacher) => $teacher->name.' ('.$teacher->code.')', $this->teachers->active()) + $this->teachers->names([$class->teacher_id]);

        return view('teaching::classes.edit', ['class' => $class, 'detail' => $this->classes->describe(collect([$class]))[$class->id], 'teachers' => $teachers, 'studentCount' => $this->classes->students($class)->count()]);
    }

    public function update(Request $request, int $class): RedirectResponse
    {
        $this->classes->update($class, $request->validate(['teacher_id' => ['required', 'integer'], 'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after:starts_on']]));

        return back()->with('success', 'Class updated successfully.');
    }

    public function destroy(int $class): RedirectResponse
    {
        $this->classes->delete($class);

        return redirect()->route('teaching.classes.index')->with('success', 'Class deleted successfully.');
    }

    public function status(Request $request, int $class): RedirectResponse
    {
        $closed = $request->validate(['closed' => ['required', 'boolean']])['closed'];
        $this->classes->setClosed($class, (bool) $closed);

        return back()->with('success', $closed ? 'Class closed.' : 'Class reopened.');
    }

    public function addSlot(Request $request, int $class): RedirectResponse
    {
        $data = $request->validate([
            'weekday' => ['required', 'integer', Rule::in(array_keys(ClassSlot::DAYS))], 'starts_at' => ['required', 'date_format:H:i'],
            'ends_at' => ['required', 'date_format:H:i', 'after:starts_at'], 'room' => ['nullable', 'string', 'max:50'],
        ]);
        $this->classes->addSlot($class, $data);

        return back()->with('success', 'Period added to the timetable.');
    }

    public function removeSlot(int $class, int $slot): RedirectResponse
    {
        $this->classes->removeSlot($class, $slot);

        return back()->with('success', 'Period removed from the timetable.');
    }

    public function timetable(Request $request): View
    {
        $filters = $request->validate(['program_id' => ['nullable', 'integer'], 'semester' => ['nullable', 'integer', 'min:1', 'max:255'], 'teacher_id' => ['nullable', 'integer'], 'room' => ['nullable', 'string', 'max:50'], 'date' => ['nullable', 'date_format:Y-m-d']]);
        $date = $filters['date'] ?? today()->toDateString();
        $running = TeachingClass::during($date, $date)->get();
        $classes = $running->when($filters['program_id'] ?? null, fn ($items, $id) => $items->where('session_program_id', (int) $id))
            ->when($filters['semester'] ?? null, fn ($items, $number) => $items->where('semester_number', (int) $number))
            ->when($filters['teacher_id'] ?? null, fn ($items, $id) => $items->where('teacher_id', (int) $id))->keyBy('id');
        $slots = ClassSlot::whereIn('class_id', $classes->keys())->when($filters['room'] ?? null, fn ($query, $room) => $query->where('room', $room))->orderBy('starts_at')->get();

        return view('teaching::classes.timetable', [
            'slots' => $slots, 'details' => $this->classes->describe($classes), 'filters' => $filters, 'date' => $date,
            'programs' => $this->programs->offerings()->only($running->pluck('session_program_id')->all()), 'teachers' => $this->teachers->names($running->pluck('teacher_id')->all()),
            'rooms' => ClassSlot::whereIn('class_id', $running->modelKeys())->whereNotNull('room')->distinct()->orderBy('room')->pluck('room'),
        ]);
    }
}

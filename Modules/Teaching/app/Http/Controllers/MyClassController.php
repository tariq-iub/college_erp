<?php

namespace Modules\Teaching\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\FacultyHR\Contracts\TeacherDirectory;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Teaching\Models\ClassAttendance;
use Modules\Teaching\Models\ClassSubmission;
use Modules\Teaching\Models\TeachingClass;
use Modules\Teaching\Services\AttendanceBook;
use Modules\Teaching\Services\ClassFiles;
use Modules\Teaching\Services\ClassService;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** A teacher's classes: attendance and materials. */
class MyClassController extends Controller
{
    public function __construct(private ClassService $classes, private AttendanceBook $attendance, private ClassFiles $files) {}

    public function index(Request $request, TeacherDirectory $teachers): View
    {
        $teacher = $teachers->idForUser($request->user()->id);
        $classes = $teacher
            ? TeachingClass::with('slots')->withCount('lectures')->where('teacher_id', $teacher)->orderByRaw('CASE WHEN closed_at IS NULL THEN 0 ELSE 1 END')->latest('starts_on')->latest('id')->get()
            : collect();

        return view('teaching::my.index', ['classes' => $classes, 'details' => $this->classes->describe($classes), 'isTeacher' => $teacher !== null]);
    }

    public function show(Request $request, int $class): View
    {
        $class = $this->classes->forStaff($class, $request->user())->load(['slots', 'materials', 'assessments']);
        $marks = ClassSubmission::whereIn('assessment_id', $class->assessments->modelKeys())->where(fn ($query) => $query->whereNotNull('marks')->orWhere('is_absent', true))->get();
        $marked = $class->assessments->whereIn('id', $marks->pluck('assessment_id'));

        return view('teaching::my.show', [
            'class' => $class, 'detail' => $this->classes->describe(collect([$class]))[$class->id], 'students' => $this->classes->students($class),
            'lectures' => $class->lectures()->withCount(['attendance', 'attendance as absent_count' => fn ($query) => $query->where('status', 'absent')])->paginate((int) setting('rows_per_page', 15))->withQueryString(),
            'attendance' => $this->attendance->summary([$class->id]), 'totalMarks' => $marked->sum('total_marks'),
            'marks' => $marks->groupBy('course_registration_id')->map(fn ($rows) => $rows->sum('marks')),
        ]);
    }

    public function lecture(Request $request, int $class, ?int $lecture = null): View
    {
        $class = $this->classes->forStaff($class, $request->user())->load('slots');
        $lecture = $lecture ? $class->lectures()->findOrFail($lecture) : null;

        return view('teaching::my.lecture', [
            'class' => $class, 'lecture' => $lecture, 'detail' => $this->classes->describe(collect([$class]))[$class->id], 'students' => $this->classes->students($class),
            'statuses' => $lecture?->attendance()->pluck('status', 'course_registration_id') ?? collect(),
            'defaultTime' => $class->slots->firstWhere('weekday', today()->isoWeekday())?->starts_at,
        ]);
    }

    public function saveLecture(Request $request, int $class, ?int $lecture = null): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $data = $request->validate([
            'held_on' => ['required', 'date_format:Y-m-d'], 'starts_at' => ['required', 'date_format:H:i'], 'topic' => ['nullable', 'string', 'max:255'],
            'attendance' => ['nullable', 'array'], 'attendance.*' => ['required', Rule::in(array_keys(ClassAttendance::STATUSES))],
        ]);
        $this->attendance->save($class, $lecture, collect($data)->only(['held_on', 'starts_at', 'topic'])->all(), $data['attendance'] ?? [], $request->user()->id);

        return redirect()->route('teaching.my.show', $class)->with('success', 'Attendance saved successfully.');
    }

    public function deleteLecture(Request $request, int $class, int $lecture): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $this->attendance->delete($class, $lecture);

        return redirect()->route('teaching.my.show', $class)->with('success', 'Lecture deleted successfully.');
    }

    public function addMaterial(Request $request, int $class): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:2000'],
            'link' => ['nullable', 'required_without:file', 'url:http,https', 'max:2000'], 'file' => ClassFiles::rules(),
        ], ['link.required_without' => 'Attach a file or enter a link.']);
        unset($data['file']);
        $this->files->store($request->file('file'), fn (array $stored) => DB::transaction(fn () => $this->classes->lockOpen($class)->materials()->create($data + $stored + ['created_by' => $request->user()->id])));

        return back()->with('success', 'Material added successfully.');
    }

    public function deleteMaterial(Request $request, AuditService $audit, int $class, int $material): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        DB::transaction(function () use ($class, $material, $audit) {
            $material = $this->classes->lockOpen($class)->materials()->findOrFail($material);
            $this->files->deleteLater($material->file_path);
            $material->delete();
            $audit->log('material.deleted', 'Class material deleted.', $material, ['title' => $material->title]);
        });

        return back()->with('success', 'Material deleted successfully.');
    }

    public function material(Request $request, int $class, int $material): StreamedResponse
    {
        $material = $this->classes->forStaff($class, $request->user())->materials()->findOrFail($material);

        return $this->files->download($material->file_path, $material->file_name);
    }
}

<?php

namespace Modules\Teaching\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Teaching\Models\ClassAssessment;
use Modules\Teaching\Models\ClassAttendance;
use Modules\Teaching\Models\ClassSubmission;
use Modules\Teaching\Models\TeachingClass;
use Modules\Teaching\Services\AssessmentService;
use Modules\Teaching\Services\AttendanceBook;
use Modules\Teaching\Services\ClassFiles;
use Modules\Teaching\Services\ClassService;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** A student's own classes in the student portal. */
class StudentClassController extends Controller
{
    public function __construct(private ClassService $classes, private AssessmentService $assessments, private ClassFiles $files) {}

    public function index(Request $request, AttendanceBook $attendance): View
    {
        $classes = $this->classes->forStudent($request->user()->id);

        return view('teaching::student.index', [
            'classes' => $classes, 'details' => $this->classes->describe($classes),
            'attendance' => $classes->mapWithKeys(fn ($class) => [$class->id => $attendance->summary([$class->id], $class->course_registration_id)[$class->course_registration_id] ?? null]),
        ]);
    }

    public function show(Request $request, AttendanceBook $attendance, int $class): View
    {
        $class = $this->own($request, $class)->load('materials');
        $student = $class->course_registration_id;
        $assessments = $class->assessments()->whereNotNull('published_at')->get();

        return view('teaching::student.show', [
            'class' => $class, 'detail' => $this->classes->describe(collect([$class]))[$class->id], 'assessments' => $assessments,
            'submissions' => ClassSubmission::whereIn('assessment_id', $assessments->modelKeys())->where('course_registration_id', $student)->get()->keyBy('assessment_id'),
            'summary' => $attendance->summary([$class->id], $student)[$student] ?? null,
            'lectures' => ClassAttendance::join('class_lectures as l', 'l.id', '=', 'class_attendance.lecture_id')->where('l.class_id', $class->id)->where('course_registration_id', $student)
                ->orderByDesc('l.held_on')->orderByDesc('l.starts_at')->select(['l.held_on', 'l.starts_at', 'l.topic', 'class_attendance.status'])->paginate((int) setting('rows_per_page', 15)),
        ]);
    }

    public function material(Request $request, int $class, int $material): StreamedResponse
    {
        $material = $this->own($request, $class)->materials()->findOrFail($material);

        return $this->files->download($material->file_path, $material->file_name);
    }

    public function assessment(Request $request, int $class, int $assessment): View
    {
        [$class, $assessment, $submission] = $this->work($request, $class, $assessment);
        $detail = $this->classes->describe(collect([$class]))[$class->id];
        $inProgress = $assessment->mode === 'online' && ! $class->closed_at && $submission?->started_at && ! $submission->submitted_at && $submission->endsAt($assessment)->isFuture();
        $questions = $inProgress || ($assessment->mode === 'online' && $assessment->marks_released_at) ? $assessment->questions()->get() : collect();

        return view('teaching::student.assessment', compact('class', 'assessment', 'submission', 'detail', 'inProgress', 'questions'));
    }

    public function file(Request $request, int $class, int $assessment): StreamedResponse
    {
        [, $assessment] = $this->work($request, $class, $assessment);
        abort_if($assessment->opens_at?->isFuture(), 403);

        return $this->files->download($assessment->file_path, $assessment->file_name);
    }

    public function submissionFile(Request $request, int $class, int $assessment): StreamedResponse
    {
        [, , $submission] = $this->work($request, $class, $assessment);

        return $this->files->download($submission?->file_path, $submission?->file_name);
    }

    public function start(Request $request, int $class, int $assessment): RedirectResponse
    {
        $own = $this->own($request, $class);
        $this->assessments->startQuiz($class, $assessment, $own->course_registration_id);

        return redirect()->route('student.classes.assessments.show', [$class, $assessment]);
    }

    public function submit(Request $request, int $class, int $assessment): RedirectResponse
    {
        [$own, $record] = $this->work($request, $class, $assessment);
        if ($record->mode === 'online') {
            $data = $request->validate(['answers' => ['nullable', 'array'], 'answers.*' => ['integer', 'min:0']]);
            $this->assessments->submitQuiz($class, $assessment, $own->course_registration_id, $data['answers'] ?? []);
        } else {
            $data = $request->validate(['response' => ['nullable', 'string', 'max:20000'], 'file' => ClassFiles::rules()]);
            $this->assessments->submitWork($class, $assessment, $own->course_registration_id, $data['response'] ?? null, $request->file('file'));
        }

        return redirect()->route('student.classes.assessments.show', [$class, $assessment])->with('success', 'Your work was submitted.');
    }

    private function own(Request $request, int $classId): TeachingClass
    {
        return $this->classes->forStudent($request->user()->id)->firstWhere('id', $classId) ?? abort(404);
    }

    /** @return array{0: TeachingClass, 1: ClassAssessment, 2: ?ClassSubmission} */
    private function work(Request $request, int $classId, int $assessmentId): array
    {
        $class = $this->own($request, $classId);
        $assessment = $class->assessments()->whereNotNull('published_at')->findOrFail($assessmentId);

        return [$class, $assessment, $assessment->submissions()->where('course_registration_id', $class->course_registration_id)->first()];
    }
}

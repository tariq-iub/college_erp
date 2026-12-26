<?php

namespace Modules\Teaching\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Teaching\Models\ClassAssessment;
use Modules\Teaching\Services\AssessmentService;
use Modules\Teaching\Services\ClassFiles;
use Modules\Teaching\Services\ClassService;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Setting and marking the assessments of a class. */
class AssessmentController extends Controller
{
    public function __construct(private ClassService $classes, private AssessmentService $assessments, private ClassFiles $files) {}

    public function form(Request $request, int $class, ?int $assessment = null): View
    {
        $class = $this->classes->forStaff($class, $request->user());

        return view('teaching::my.assessment-form', [
            'class' => $class, 'detail' => $this->classes->describe(collect([$class]))[$class->id],
            'assessment' => $assessment ? $class->assessments()->findOrFail($assessment) : null,
        ]);
    }

    public function save(Request $request, int $class, ?int $assessment = null): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $data = $request->validate([
            'type' => ['required', Rule::in(array_keys(ClassAssessment::TYPES))], 'mode' => ['required', Rule::in(array_keys(ClassAssessment::MODES))],
            'title' => ['required', 'string', 'max:255'], 'instructions' => ['nullable', 'string', 'max:5000'],
            'total_marks' => ['exclude_if:mode,online', 'required', 'numeric', 'decimal:0,2', 'gt:0', 'max:1000'],
            'opens_at' => ['exclude_if:mode,marks', 'nullable', 'date_format:Y-m-d\TH:i'],
            'due_at' => ['nullable', Rule::requiredIf(fn () => $request->input('mode') !== 'marks'), 'date_format:Y-m-d\TH:i', ...($request->filled('opens_at') && $request->input('mode') !== 'marks' ? ['after:opens_at'] : [])],
            'duration_minutes' => ['exclude_unless:mode,online', 'required', 'integer', 'min:1', 'max:600'],
            'allow_late' => ['exclude_unless:mode,upload', 'boolean'], 'file' => ClassFiles::rules(),
        ]);
        unset($data['file']);
        $data += ['opens_at' => null, 'duration_minutes' => null, 'allow_late' => false];
        $saved = $this->assessments->save($class, $assessment, $data, $request->file('file'), $request->user()->id);

        return redirect()->route('teaching.my.assessments.show', [$class, $saved->id])->with('success', 'Assessment saved successfully.');
    }

    public function show(Request $request, int $class, int $assessment): View
    {
        $class = $this->classes->forStaff($class, $request->user());
        $assessment = $class->assessments()->with('questions')->findOrFail($assessment);

        return view('teaching::my.assessment', [
            'class' => $class, 'assessment' => $assessment, 'detail' => $this->classes->describe(collect([$class]))[$class->id],
            'students' => $this->classes->students($class), 'submissions' => $assessment->submissions()->get()->keyBy('course_registration_id'),
        ]);
    }

    public function destroy(Request $request, int $class, int $assessment): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $this->assessments->delete($class, $assessment);

        return redirect()->route('teaching.my.show', $class)->with('success', 'Assessment deleted successfully.');
    }

    public function publish(Request $request, int $class, int $assessment): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $on = (bool) $request->validate(['on' => ['required', 'boolean']])['on'];
        $this->assessments->publish($class, $assessment, $on);

        return back()->with('success', $on ? 'Assessment published to students.' : 'Assessment hidden from students.');
    }

    public function release(Request $request, int $class, int $assessment): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $on = (bool) $request->validate(['on' => ['required', 'boolean']])['on'];
        $this->assessments->release($class, $assessment, $on);

        return back()->with('success', $on ? 'Marks released to students.' : 'Marks hidden from students.');
    }

    public function marks(Request $request, int $class, int $assessment): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $data = $request->validate([
            'rows' => ['required', 'array'], 'rows.*' => ['array'], 'rows.*.marks' => ['nullable', 'numeric', 'decimal:0,2', 'min:0'],
            'rows.*.is_absent' => ['nullable', 'boolean'], 'rows.*.remarks' => ['nullable', 'string', 'max:500'],
        ], ['rows.*.marks.*' => 'Enter marks of zero or more, with up to two decimals.']);
        $this->assessments->saveMarks($class, $assessment, $data['rows'], $request->user()->id);

        return back()->with('success', 'Marks saved successfully.');
    }

    public function addQuestion(Request $request, int $class, int $assessment): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $data = $request->validate([
            'question' => ['required', 'string', 'max:2000'], 'options' => ['required', 'array', 'size:4'], 'options.*' => ['nullable', 'string', 'max:500'],
            'answer' => ['required', 'integer', 'between:0,3'], 'marks' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:100'],
        ]);
        $answer = $data['options'][$data['answer']] ?? null;
        $options = array_values(array_filter($data['options'], fn ($option) => $option !== null));
        if (count($options) < 2 || $answer === null || count(array_unique($options)) !== count($options)) {
            return back()->withInput()->withErrors(['options' => 'Enter at least two different options, including the correct one.']);
        }
        $this->assessments->addQuestion($class, $assessment, ['question' => $data['question'], 'options' => $options, 'answer' => array_search($answer, $options, true), 'marks' => (float) $data['marks']]);

        return back()->with('success', 'Question added successfully.');
    }

    public function removeQuestion(Request $request, int $class, int $assessment, int $question): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $this->assessments->removeQuestion($class, $assessment, $question);

        return back()->with('success', 'Question removed successfully.');
    }

    public function resetAttempt(Request $request, int $class, int $assessment, int $submission): RedirectResponse
    {
        $this->classes->forStaff($class, $request->user());
        $this->assessments->resetAttempt($class, $assessment, $submission);

        return back()->with('success', 'Quiz attempt reset. The student can take the quiz again while it is open.');
    }

    public function file(Request $request, int $class, int $assessment): StreamedResponse
    {
        $assessment = $this->classes->forStaff($class, $request->user())->assessments()->findOrFail($assessment);

        return $this->files->download($assessment->file_path, $assessment->file_name);
    }

    public function submissionFile(Request $request, int $class, int $assessment, int $submission): StreamedResponse
    {
        $submission = $this->classes->forStaff($class, $request->user())->assessments()->findOrFail($assessment)->submissions()->findOrFail($submission);

        return $this->files->download($submission->file_path, $submission->file_name);
    }
}

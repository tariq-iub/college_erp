<?php

namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Academics\Models\AcademicSession;
use Modules\Admissions\Models\Student;

class StudentAdmissionTestController extends Controller
{
    public function index(Request $request, Student $student)
    {
        $student->load(['media', 'registrations' => fn ($q) => $q->latest('id'), 'registrations.sessionProgram.program', 'registrations.sessionProgram.academicSession']);
        $results = $student->admissionTests()->with(['media', 'program', 'academicSession'])->reorder()->orderByDesc('test_date')->orderByDesc('id')->get();
        $legacyMedia = Media::where('model_type', 'Modules\\Students\\Models\\StudentAdmissionTest')->whereIn('model_id', $results->modelKeys())->get()->groupBy('model_id');
        foreach ($results as $result) {
            $result->setRelation('media', $result->media->concat($legacyMedia->get($result->id, collect())));
        }
        $resultData = $results->mapWithKeys(fn ($r) => [$r->id => [
            'id' => $r->id, 'academic_session_id' => $r->academic_session_id, 'session_program_id' => $r->session_program_id,
            'test_title' => $r->test_title, 'roll_no' => $r->roll_no, 'test_date' => $r->test_date?->format('Y-m-d'),
            'status' => $r->status, 'obtained_marks' => $r->obtained_marks, 'total_marks' => $r->total_marks, 'remarks' => $r->remarks,
            'update_url' => route('students.test-marks.result.update', [$student, $r]),
            'attachments' => $r->media->map(fn ($m) => ['url' => $m->url, 'name' => $m->file_name]),
        ]]);
        $testRecord = $request->filled('edit') ? $results->firstWhere('id', (int) $request->query('edit')) : null;
        if ($request->filled('edit') && ! $testRecord) abort(404);
        $sessions = AcademicSession::orderByDesc('id')->get();
        $selectedSessionId = old('academic_session_id', $testRecord?->academic_session_id);
        $selectedProgramId = old('session_program_id', $testRecord?->session_program_id);
        $sessionPrograms = $selectedSessionId ? $this->programs((int) $selectedSessionId) : collect();
        $registration = $student->registrations->first();
        return view('admissions::test-marks.edit', compact('student', 'registration', 'results', 'resultData', 'testRecord', 'sessions', 'selectedSessionId', 'selectedProgramId', 'sessionPrograms'));
    }

    public function store(Request $request, Student $student)
    {
        $data = $this->validated($request);
        $data['recorded_by'] = $request->user()->id;
        $test = $student->admissionTests()->create($data);
        if ($request->hasFile('result_card')) $test->addMedia($request->file('result_card'));
        return redirect()->route('students.test-marks', $student)->with('success', 'Test result saved successfully.');
    }

    public function update(Request $request, Student $student, int $test)
    {
        $record = $student->admissionTests()->findOrFail($test);
        $data = $this->validated($request);
        $data['recorded_by'] = $request->user()->id;
        $record->update($data);
        if ($request->hasFile('result_card')) $record->addMedia($request->file('result_card'));
        return redirect()->route('students.test-marks', $student)->with('success', 'Test result updated successfully.');
    }

    public function destroy(Student $student, int $test)
    {
        $student->admissionTests()->findOrFail($test)->delete();
        return redirect()->route('students.test-marks', $student)->with('success', 'Test result deleted successfully.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'academic_session_id' => ['required', 'integer'], 'session_program_id' => ['nullable', 'integer'],
            'test_title' => ['required', 'string', 'max:150'], 'roll_no' => ['nullable', 'string', 'max:100'],
            'test_date' => ['nullable', 'date'], 'obtained_marks' => ['required', 'numeric', 'min:0'],
            'total_marks' => ['required', 'numeric', 'gt:0', 'gte:obtained_marks'],
            'status' => ['nullable', 'in:pending,passed,failed'], 'remarks' => ['nullable', 'string', 'max:1000'],
            'result_card' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);
        unset($data['result_card']);
        $data['status'] = $data['status'] ?? 'pending';
        return $data;
    }

    private function programs(int $sessionId)
    {
        return DB::table('academic_sessions as s')->join('session_programs as sp', 's.id', '=', 'sp.academic_session_id')
            ->join('programs as p', 'p.id', '=', 'sp.program_id')->where('s.id', $sessionId)
            ->where('s.is_active', 1)->where('p.is_active', 1)->select('p.id', 'p.code', 'p.title')->orderBy('p.id')->get();
    }
}

<?php
namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class StudentRegistrationController extends Controller
{
    public function index(Request $request) {
        $search = $request->query('search'); $search = is_string($search) ? trim($search) : '';
        $registrations = ProgramEnrollment::with(['student', 'sessionProgram.program', 'sessionProgram.academicSession'])
            ->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('college_roll_number', 'like', "%{$search}%")->orWhere('registration_no', 'like', "%{$search}%")->orWhere('roll_no', 'like', "%{$search}%")->orWhereHas('student', fn ($q) => $q->whereNameMatches($search))))
            ->latest()->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('admissions::registrations.index', compact('registrations'));
    }
    private function form(?ProgramEnrollment $registration = null) {
        $registration ??= new ProgramEnrollment;
        $students = Student::with('media')->orderBy('first_name')->orderBy('last_name')->get();
        $programs = SessionProgram::with(['program', 'academicSession', 'university'])->where(fn ($q) => $q->where('is_active', true)->when($registration->exists, fn ($q) => $q->orWhere('id', $registration->session_program_id)))->get();
        return view('admissions::registrations.form', compact('registration', 'students', 'programs'));
    }
    public function create() { return $this->form(); }
    public function edit(ProgramEnrollment $registration) { return $this->form($registration); }
    public function show(ProgramEnrollment $registration) {
        $registration->load(['student.media', 'sessionProgram.program', 'sessionProgram.academicSession']);
        $student = $registration->student;
        if ($student) {
            $student->religion_title = DB::table('religions')->where('id', $student->religion_id)->value('title');
            $student->domicile_title = DB::table('mis_cities')->where('id', $student->domicile)->value('title');
        }
        return view('admissions::registrations.show', compact('registration', 'student'));
    }
    private function validated(Request $request, ?ProgramEnrollment $registration = null): array {
        $sessionId = $request->input('session_program_id');
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id', Rule::unique('program_enrollments')->where(fn ($q) => $q->where('session_program_id', $sessionId))->ignore($registration?->id)],
            'session_program_id' => ['required', 'exists:session_programs,id'],
            'registration_no' => ['nullable', 'string', 'max:100', Rule::unique('program_enrollments', 'registration_no')->ignore($registration?->id)],
            'roll_no' => ['nullable', 'string', 'max:100', Rule::unique('program_enrollments', 'roll_no')->where(fn ($q) => $q->where('session_program_id', $sessionId))->ignore($registration?->id)],
            'college_roll_number' => ['required', 'string', 'max:100'],
            'registration_date' => ['required', 'date'], 'status' => ['required', Rule::in(['active', 'completed', 'dropped', 'frozen'])], 'remarks' => ['nullable', 'string', 'max:1000'],
        ], ['student_id.unique' => 'This student is already enrolled in the selected session program.', 'roll_no.unique' => 'This roll number is already assigned in the selected session program.']);
        $data['enrollment_date'] = $data['registration_date']; unset($data['registration_date']);
        $data['registration_no'] ??= null; $data['roll_no'] ??= null;
        return $data;
    }
    public function store(Request $request) { $registration = DB::transaction(fn () => ProgramEnrollment::create($this->validated($request))); return redirect()->route('registrations.show', $registration)->with('success', 'Student registered successfully.'); }
    public function update(Request $request, ProgramEnrollment $registration, RegistrationFinance $finance) {
        $data = $this->validated($request, $registration);
        $updated = DB::transaction(function () use ($registration, $data, $finance) {
            $moves = $registration->student_id != $data['student_id'] || $registration->session_program_id != $data['session_program_id'];
            if ($moves && $finance->hasFinancialActivity($registration->id)) return false;
            return $registration->update($data);
        });
        if (! $updated) return back()->withInput()->with('error', 'Student and program cannot be changed after fees, challans, or a fee package have been recorded for this registration.');
        return redirect()->route('registrations.show', $registration)->with('success', 'Student registration updated successfully.');
    }
    public function destroy(ProgramEnrollment $registration) {
        if ($registration->hasRecordedPayments()) return back()->with('error', 'Cannot delete a registration that already has recorded fee payments.');
        $registration->delete(); return redirect()->route('registrations.index')->with('success', 'Student registration deleted successfully.');
    }
    public function restore(int $id) { ProgramEnrollment::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Student registration restored successfully.'); }
}

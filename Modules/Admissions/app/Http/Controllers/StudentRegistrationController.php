<?php
namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\AdmissionApplication;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Services\SeatService;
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
    public function __construct(private ProgramCatalog $catalog, private RegistrationFinance $finance, private SeatService $seats, private StudentProgress $progress) {}
    private function form(?ProgramEnrollment $registration = null) {
        $registration ??= new ProgramEnrollment;
        $students = Student::with('media')->orderBy('first_name')->orderBy('last_name')->get();
        $programs = SessionProgram::with(['program', 'academicSession', 'university'])->where(fn ($q) => $q->where('is_active', true)->when($registration->exists, fn ($q) => $q->orWhere('id', $registration->session_program_id)))->get();
        return view('admissions::registrations.form', compact('registration', 'students', 'programs') + ['occupiedSeats' => $this->finance->occupiedSeats($programs->modelKeys())]);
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
        $application = AdmissionApplication::where('registration_id', $registration->id)->latest('id')->first();
        return view('admissions::registrations.show', compact('registration', 'student', 'application') + ['semester' => $this->progress->current([$registration->id])[$registration->id] ?? null]);
    }
    private function validated(Request $request, ?ProgramEnrollment $registration = null): array {
        $sessionId = $request->input('session_program_id');
        // The admission application controls the student, program, and status until the admission is confirmed.
        $pending = $registration?->status === 'pending';
        $fixed = fn (string $field) => $pending ? [Rule::in([$registration->$field])] : [];
        $data = $request->validate([
            'student_id' => [...$fixed('student_id'), 'required', 'exists:students,id', Rule::unique('program_enrollments')->where(fn ($q) => $q->where('session_program_id', $sessionId))->ignore($registration?->id)],
            'session_program_id' => [...$fixed('session_program_id'), 'required', 'exists:session_programs,id'],
            'registration_no' => ['nullable', 'string', 'max:100', Rule::unique('program_enrollments', 'registration_no')->ignore($registration?->id)],
            'roll_no' => ['nullable', 'string', 'max:100', Rule::unique('program_enrollments', 'roll_no')->where(fn ($q) => $q->where('session_program_id', $sessionId))->ignore($registration?->id)],
            'college_roll_number' => [$pending ? 'nullable' : 'required', 'string', 'max:100'],
            'registration_date' => ['required', 'date'], 'status' => ['required', Rule::in($pending ? ['pending'] : ['active', 'completed', 'dropped', 'frozen'])], 'remarks' => ['nullable', 'string', 'max:1000'],
        ], ['student_id.in' => 'The student cannot be changed while the admission is pending.', 'session_program_id.in' => 'The program cannot be changed while the admission is pending.', 'status.in' => $pending ? 'Confirm or withdraw the admission from its application.' : 'Select a valid status.', 'student_id.unique' => 'This student is already enrolled in the selected session program.', 'roll_no.unique' => 'This roll number is already assigned in the selected session program.']);
        $data['enrollment_date'] = $data['registration_date']; unset($data['registration_date']);
        $data['registration_no'] ??= null; $data['roll_no'] ??= null;
        return $data;
    }
    public function store(Request $request) {
        $data = $this->validated($request);
        $registration = DB::transaction(function () use ($data) {
            if ($data['status'] !== 'dropped') $this->seats->take((int) $data['session_program_id']);
            return ProgramEnrollment::create($data);
        });
        return redirect()->route('registrations.show', $registration)->with('success', 'Student registered successfully.');
    }
    public function update(Request $request, ProgramEnrollment $registration) {
        $data = $this->validated($request, $registration);
        $updated = DB::transaction(function () use ($registration, $data) {
            $changesProgram = $registration->session_program_id != $data['session_program_id'];
            $needsSeat = $data['status'] !== 'dropped' && ($changesProgram || $registration->status === 'dropped');
            // Lock before the first plain read: MySQL would otherwise count seats from an older snapshot.
            if ($needsSeat) $this->catalog->lockSeatLimit((int) $data['session_program_id']);
            $moves = $changesProgram || $registration->student_id != $data['student_id'];
            if ($moves && $this->finance->hasFinancialActivity($registration->id)) return false;
            if ($moves && $this->progress->hasSemesters($registration->id)) throw ValidationException::withMessages(['session_program_id' => 'Student and program cannot be changed after a semester has been started for this registration.']);
            if ($needsSeat) $this->seats->take((int) $data['session_program_id']);
            return $registration->update($data);
        });
        if (! $updated) return back()->withInput()->with('error', 'Student and program cannot be changed after fees, challans, or a fee package have been recorded for this registration.');
        return redirect()->route('registrations.show', $registration)->with('success', 'Student registration updated successfully.');
    }
    public function destroy(ProgramEnrollment $registration) {
        if ($registration->status === 'pending') return back()->with('error', 'Withdraw the admission application instead of deleting its registration.');
        if ($registration->hasRecordedPayments()) return back()->with('error', 'Cannot delete a registration that already has recorded fee payments.');
        $registration->delete(); return redirect()->route('registrations.index')->with('success', 'Student registration deleted successfully.');
    }
    public function restore(int $id) {
        $registration = ProgramEnrollment::onlyTrashed()->findOrFail($id);
        try {
            DB::transaction(function () use ($registration) {
                if ($registration->status !== 'dropped') $this->seats->take($registration->session_program_id);
                $registration->restore();
            });
        } catch (ValidationException $exception) { return back()->with('error', $exception->getMessage()); }
        return back()->with('success', 'Student registration restored successfully.');
    }
}

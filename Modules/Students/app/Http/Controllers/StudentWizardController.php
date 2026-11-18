<?php

namespace Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Students\Models\Student;

class StudentWizardController extends Controller
{
    public function index()
    {
        return view('students::wizard.index', [
            'cities' => DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']),
        ]);
    }

    public function storeStep1(Request $request)
    {
        $student = $this->wizardStudent($request, required: false);
        $cnicRule = Rule::unique('students', 'cnic');
        if ($student) {
            $cnicRule->ignore($student);
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'required|string|max:255',
            'cnic' => ['required', 'string', 'max:255', $cnicRule],
            'dob' => 'required|date_format:Y-m-d|before_or_equal:today',
            'gender' => 'required|in:Male,Female,Other',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
        ]);

<<<<<<< Updated upstream
        $data['contact_no'] = $data['phone'];
        unset($data['phone']);
=======
        DB::beginTransaction();
        try {
            if ($request->filled('student_id')) {
                $student = Student::findOrFail($request->student_id);
                $student->update($validated);
            } else {
                $validated['status'] = 'draft';
                $validated['registration_step'] = 1;
                $student = Student::create($validated);
            }

            DB::commit();
>>>>>>> Stashed changes

        if ($student) {
            DB::transaction(function () use ($student, $data) {
                $draft = $this->lockDraft($student);
                $draft->update($data);
            });
        } else {
            $student = Student::create($data);
            $request->session()->put("student_registration.{$student->id}", $request->user()->getAuthIdentifier());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personal information saved.',
            'student_id' => $student->id,
        ]);
    }

    public function storeStep2(Request $request)
    {
        $student = $this->wizardStudent($request);
        $data = $request->validate([
            'academics' => 'required|array|min:1|max:25',
            'academics.*' => 'required|array:degree_level,board_university,passing_year,roll_no,total_marks,obtained_marks,percentage',
            'academics.*.degree_level' => 'required|in:Matric,Intermediate',
            'academics.*.board_university' => 'required|string|max:255',
            'academics.*.passing_year' => 'required|digits:4|integer|between:1901,'.now()->year,
            'academics.*.roll_no' => 'required|string|max:255',
            'academics.*.total_marks' => 'required|numeric|decimal:0,2|between:0.01,999999.99',
            'academics.*.obtained_marks' => 'required|numeric|decimal:0,2|min:0|lte:academics.*.total_marks',
        ]);

        $records = array_map(function (array $academic) {
            return Arr::except($academic, 'percentage') + [
                'percentage' => round(100 * $academic['obtained_marks'] / $academic['total_marks'], 2),
            ];
        }, $data['academics']);

        DB::transaction(function () use ($student, $records) {
            $draft = $this->lockDraft($student);
            $draft->academics()->delete();
            $draft->academics()->createMany($records);
            $draft->update(['registration_step' => 2]);
        });

        return response()->json(['status' => 'success', 'message' => 'Academic records saved.']);
    }

    public function storeStep3(Request $request)
    {
        $student = $this->wizardStudent($request);
        $data = $request->validate([
            'present_address_line' => 'required|string|max:2000',
            'present_mis_city_id' => 'nullable|integer|exists:mis_cities,id',
            'permanent_address_line' => 'required|string|max:2000',
            'permanent_mis_city_id' => 'nullable|integer|exists:mis_cities,id',
            'emergency_contact_name' => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($student, $data) {
            $draft = Student::query()->lockForUpdate()->findOrFail($student->id);
            if ($draft->status === 'active' && $draft->registration_step === 3) {
                return;
            }

            if ($draft->status !== 'draft' || $draft->registration_step !== 2) {
                throw ValidationException::withMessages([
                    'student_id' => 'Save the academic records before completing registration.',
                ]);
            }

            foreach (['present', 'permanent'] as $type) {
                $draft->addresses()->updateOrCreate(['address_type' => $type], [
                    'address_line' => $data[$type.'_address_line'],
                    'mis_city_id' => $data[$type.'_mis_city_id'] ?? null,
                ]);
            }

            $draft->update(Arr::only($data, ['emergency_contact_name', 'emergency_contact_phone']) + [
                'registration_step' => 3,
                'status' => 'active',
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Student registration completed.',
            'redirect' => route('students.wizard.create'),
        ]);
    }

    private function wizardStudent(Request $request, bool $required = true): ?Student
    {
        $data = $request->validate(['student_id' => [$required ? 'required' : 'nullable', 'integer']]);
        $id = $data['student_id'] ?? null;
        if ($id === null) {
            return null;
        }

        abort_unless($request->session()->get("student_registration.$id") === $request->user()->getAuthIdentifier(), 403);

        return Student::findOrFail($id);
    }

    private function lockDraft(Student $student): Student
    {
        $draft = Student::query()->lockForUpdate()->findOrFail($student->id);
        if ($draft->status !== 'draft') {
            throw ValidationException::withMessages(['student_id' => 'This registration is already closed.']);
        }

        return $draft;
    }
}

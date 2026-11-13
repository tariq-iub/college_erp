<?php
namespace Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\Students\Models\Student;
use Modules\Students\Models\StudentAcademic;
use Modules\Students\Models\Address;

class StudentWizardController extends Controller
{
    // 1. Show Wizard View
    public function index()
    {
        return view('students::wizard.index');
    }

    // 2. Step 1: Personal Info Store / Update (AJAX)
    public function storeStep1(Request $request)
    {
        $validated = $request->validate([
            'student_id'  => 'nullable|exists:students,id',
            'first_name'  => 'required|string|max:255',
            'last_name'   => 'nullable|string|max:255',
            'father_name' => 'required|string|max:255',
            'cnic'        => 'required|string|unique:students,cnic,' . $request->student_id,
            'dob'         => 'required|date',
            'gender'      => 'required|in:Male,Female,Other',
            'blood_group' => 'nullable|string|max:10',
            'phone'       => 'required|string|max:20',
            'email'       => 'nullable|email|max:255',
        ]);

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
echo '<pre>';
print_r($validated);
echo '</pre>';
die();
            DB::commit();

            return response()->json([
                'status'     => 'success',
                'message'    => 'Personal info saved successfully!',
                'student_id' => $student->id,
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    // 3. Step 2: Academic Record Store (AJAX)
    public function storeStep2(Request $request)
    {
        $request->validate([
            'student_id'                   => 'required|exists:students,id',
            'academics'                    => 'required|array|min:1',
            'academics.*.degree_level'     => 'required|string',
            'academics.*.board_university' => 'required|string',
            'academics.*.passing_year'     => 'required|digits:4',
            'academics.*.roll_no'          => 'required|string',
            'academics.*.total_marks'      => 'required|numeric',
            'academics.*.obtained_marks'   => 'required|numeric',
            'academics.*.percentage'       => 'required|numeric',
        ]);

        DB::beginTransaction();
        try {
            $student = Student::findOrFail($request->student_id);

            StudentAcademic::where('student_id', $student->id)->delete();

            foreach ($request->academics as $academic) {
                $academic['student_id'] = $student->id;
                StudentAcademic::create($academic);
            }

            $student->update(['registration_step' => 2]);

            DB::commit();

            return response()->json([
                'status'  => 'success',
                'message' => 'Academic records saved successfully!',
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }

    // 4. Step 3: Address & Finalize Store (AJAX)
    public function storeStep3(Request $request)
    {
        $request->validate([
            'student_id'              => 'required|exists:students,id',
            'present_address_line'    => 'required|string',
            'present_mis_city_id'     => 'nullable|exists:mis_cities,id',
            'permanent_address_line'  => 'required|string',
            'permanent_mis_city_id'   => 'nullable|exists:mis_cities,id',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
        ]);

        DB::beginTransaction();
        try {
            $student = Student::findOrFail($request->student_id);

            Address::updateOrCreate(
                ['student_id' => $student->id, 'address_type' => 'present'],
                [
                    'address_line' => $request->present_address_line,
                    'mis_city_id'  => $request->present_mis_city_id,
                ]
            );

            Address::updateOrCreate(
                ['student_id' => $student->id, 'address_type' => 'permanent'],
                [
                    'address_line' => $request->permanent_address_line,
                    'mis_city_id'  => $request->permanent_mis_city_id,
                ]
            );

            $student->update([
                'registration_step' => 3,
                'status'            => 'active',
            ]);

            DB::commit();

            return response()->json([
                'status'   => 'success',
                'message'  => 'Student registration completed successfully!',
                'redirect' => route('students.wizard.create'),
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status'  => 'error',
                'message' => 'Something went wrong: ' . $e->getMessage(),
            ], 500);
        }
    }
}

<?php

namespace Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\Students\Models\Student;

class StudentDirectoryController extends Controller
{
    public function index()
    {
        return view('students::students.index', [
            'students' => Student::query()->orderBy('first_name')->orderBy('last_name')->orderBy('id')->paginate(20),
        ]);
    }

    public function create()
    {
        return view('students::students.create', [
            'cities' => DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']),
            'religions' => DB::table('religions')->orderBy('title')->orderBy('id')->get(['id', 'title']),
        ]);
    }

    public function edit($id)
    {
        $student = Student::with(['academics', 'addresses'])->findOrFail($id);
        request()->session()->put("student_registration.{$student->id}", request()->user()->getAuthIdentifier());

//'students::students.create'
// return view('students::wizard.index', [

        return view('students::students.create', [
            'student' => $student,
            'cities' => DB::table('mis_cities')->orderBy('title')->get(['id', 'title']),
            'religions' => $this->getReligions(),
        ]);
    }
    
    public function create_old()
    {
        $religions = DB::table('religions')->orderBy('title')->orderBy('id')->get(['id', 'title']);

        return view('students::students.create', [
            'cities' => DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']),
            'religions' => $religions,
        ]);
    }

    public function show($id)
    {
        $student = Student::with(['academics', 'addresses'])->findOrFail($id);
        $cities = DB::table('mis_cities')->pluck('title', 'id');
        return view('students::students.show', compact('student', 'cities'));
        //return view('students::show', compact('student', 'cities'));
    }

    public function edit_old2($id)
    {
        $student = Student::with(['academics', 'addresses'])->findOrFail($id);
        
        // Zaroori: Edit ke waqt session mein ID set karein taake wizardStudent() block na kare
        request()->session()->put("student_registration.{$student->id}", request()->user()->getAuthIdentifier());

        $cities = DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']);

        $religions = DB::table('religions')->orderBy('title')->orderBy('id')->get(['id', 'title']);

        return view('students::students.create', compact('student', 'cities', 'religions'));
        
        //return view('students::wizard.index', compact('student', 'cities'));
    }

    public function edit_old($id)
    {
        $student = Student::with(['academics', 'addresses'])->findOrFail($id);
        $cities = DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']);

        return view('students::students.create', compact('student', 'cities'));
    }

   public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function storeStep1(Request $request)
    {
        $student = $this->wizardStudent($request, required: false);
        $cnicRule = Rule::unique('students', 'cnic')->whereNull('deleted_at');
        if ($student) {
            $cnicRule->ignore($student->id);
        }

        $data = $request->validate([
            'first_name'   => 'required|string|max:255',
            'last_name'    => 'nullable|string|max:255',
            'father_name'  => 'required|string|max:255',
            'cnic'         => ['required', 'string', 'max:255', $cnicRule],
            'dob'          => 'required|date_format:Y-m-d|before_or_equal:today',
            'gender'       => 'required|in:Male,Female,Other',
            'domicile'     => 'nullable|string|max:100',
            'religion_id'  => 'nullable|integer',
            'blood_group'  => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'phone'        => 'required|string|max:20',
            'email'        => 'nullable|email|max:255',
            'document'     => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        $data['contact_no'] = $data['phone'];
        unset($data['phone']);

        $profilePicture = $request->file('document');
        unset($data['document']);

        if ($student) {
            DB::transaction(function () use ($student, $data) {
                $draft = $this->lockDraft($student);
                $draft->update($data);
            });
        } else {
            $data['status'] = 'draft';
            $data['registration_step'] = 1;

            $student = DB::transaction(function () use ($data) {
                return Student::create($data);
            });

            $request->session()->put("student_registration.{$student->id}", $request->user()->getAuthIdentifier());
        }

        // Agar picture di gayi hai, toh Spatie mein bhi save ho gi aur 'photo_path' mein bhi
        if ($profilePicture) {
            if (method_exists($student, 'clearMediaCollection')) {
                $student->clearMediaCollection();
            }
            
            // 1. Spatie media library ke zariye media save karein
            $media = $student->addMedia($profilePicture)->toMediaCollection();

            // 2. Database ke 'photo_path' column mein path save karne ke liye
            if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'photo_path')) {
                // $media->getUrl() ya relative path save karein
                $student->update([
                    'photo_path' => $media->getPath() // Ya relative path agar zaroori ho
                ]);
            }
        }

        return response()->json([
            'status'     => 'success',
            'message'    => 'Personal information saved.',
            'student_id' => $student->id,
        ]);
    }

    public function storeStep1_old2(Request $request)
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
            'domicile' => 'nullable|string|max:100',
            'religion_id' => 'nullable|integer',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'], // Nullable kar diya taake update par zaroori na ho
        ]);

        $data['contact_no'] = $data['phone'];
        unset($data['phone']);

        $document = $data['document'] ?? null;
        unset($data['document']);

        if ($student) {
            DB::transaction(function () use ($student, $data) {
                $student->update($data);
            });
        } else {
            $data['status'] = 'draft';
            $data['registration_step'] = 1;
            
            $student = DB::transaction(function () use ($data) {
                return Student::create($data);
            });

            $request->session()->put("student_registration.{$student->id}", $request->user()->getAuthIdentifier());
        }

        // Agar nayi picture di gayi hai toh media update/add karein
        if ($document) {
            $student->addMedia($document);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Personal information saved.',
            'student_id' => $student->id,
        ]);
    }
    public function storeStep1_old(Request $request)
    {
        $student = $this->wizardStudent($request, required: false);
        dd('sddsdsd');
        $cnicRule = Rule::unique('students', 'cnic');
        if ($student) {
            $cnicRule->ignore($student);
        }

        $request->merge([
            'blood_group' => $request->input('blood_group') ?: null,
            'email' => $request->input('email') ?: null,
        ]);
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
            'document' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);

        $data['contact_no'] = $data['phone'];
        unset($data['phone']);

        $document = $data['document'] ?? null;
        unset($data['document']);

        if ($student) {
            DB::transaction(function () use ($student, $data) {
                $draft = $this->lockDraft($student);
                $draft->update($data);
            });
        } else {
            $data['status'] = 'draft';
            $data['registration_step'] = 1;

            $student = DB::transaction(function () use ($data) {
                return Student::create($data);
            });

            $request->session()->put("student_registration.{$student->id}", $request->user()->getAuthIdentifier());
        }

        if ($document) {
            $student->addMedia($document);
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
            'academics'                    => 'required|array|min:1|max:25',
            'academics.*.id'               => 'nullable|integer',
            'academics.*.degree_level'     => 'required|in:Matric,Intermediate,Bachelor,Master',
            'academics.*.board_university' => 'required|string|max:255',
            'academics.*.passing_year'     => 'required|digits:4|integer|between:1901,' . now()->year,
            'academics.*.roll_no'          => 'required|string|max:255',
            'academics.*.total_marks'      => 'required|numeric|between:0.01,999999.99',
            'academics.*.obtained_marks'   => 'required|numeric|min:0|lte:academics.*.total_marks',
            'academics.*.document'         => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::transaction(function () use ($student, $data, $request) {
            $draft = $this->lockDraft($student);
            $keptIds = [];

            foreach ($data['academics'] as $index => $row) {
                $payload = [
                    'degree_level'     => $row['degree_level'],
                    'board_university' => $row['board_university'],
                    'passing_year'     => $row['passing_year'],
                    'roll_no'          => $row['roll_no'],
                    'total_marks'      => $row['total_marks'],
                    'obtained_marks'   => $row['obtained_marks'],
                    'percentage'       => round(100 * $row['obtained_marks'] / $row['total_marks'], 2),
                ];

                if (!empty($row['id'])) {
                    $academic = $draft->academics()->where('id', $row['id'])->first();
                    if ($academic) {
                        $academic->update($payload);
                    } else {
                        $academic = $draft->academics()->create($payload);
                    }
                } else {
                    $academic = $draft->academics()->create($payload);
                }

                $keptIds[] = $academic->id;

                // Attach or replace document for this specific qualification
                if ($request->hasFile("academics.{$index}.document")) {
                    if (method_exists($academic, 'clearMediaCollection')) {
                        $academic->clearMediaCollection();
                    }
                    $academic->addMedia($request->file("academics.{$index}.document"));
                }
            }

            // Delete removed qualifications from DB
            $draft->academics()->whereNotIn('id', $keptIds)->get()->each->delete();

            if ($draft->registration_step < 2) {
                $draft->update(['registration_step' => 2]);
            }
        });

        return response()->json([
            'status'  => 'success',
            'message' => 'Academic records and documents saved.',
        ]);
    }

    public function storeStep2_old2(Request $request)
    {
        $student = $this->wizardStudent($request);
        $data = $request->validate([
            'academics' => 'required|array|min:1|max:25',
            'academics.*' => 'required|array:degree_level,board_university,passing_year,roll_no,total_marks,obtained_marks,percentage',
            'academics.*.degree_level' => 'required|in:Matric,Intermediate',
            'academics.*.board_university' => 'required|string|max:255',
            'academics.*.passing_year' => 'required|digits:4|integer|between:1901,' . now()->year,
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

    public function storeStep3_old2(Request $request)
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

            // Check karein ke kam az kam 1 academic record mojood ho (strict step check ki bajaye)
            if ($draft->academics()->count() === 0) {
                throw ValidationException::withMessages([
                    'student_id' => 'Save the academic records before completing registration.',
                ]);
            }

            foreach (['present', 'permanent'] as $type) {
                $draft->addresses()->updateOrCreate(['address_type' => $type], [
                    'address_line' => $data[$type . '_address_line'],
                    'mis_city_id' => $data[$type . '_mis_city_id'] ?? null,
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
            'redirect' => route('students.index'), // Aap chahein toh index par redirect kar sakte hain
        ]);
    }

    public function storeStep3(Request $request)
    {
        $student = $this->wizardStudent($request);

        $data = $request->validate([
            'present_address_line'    => 'required|string|max:2000',
            'present_mis_city_id'     => 'nullable|integer|exists:mis_cities,id',
            'permanent_address_line'  => 'required|string|max:2000',
            'permanent_mis_city_id'   => 'nullable|integer|exists:mis_cities,id',
            'emergency_contact_name'  => 'required|string|max:255',
            'emergency_contact_phone' => 'required|string|max:20',
        ]);

        DB::transaction(function () use ($student, $data) {
            $draft = $this->lockDraft($student);

            if ($draft->academics()->count() === 0) {
                throw ValidationException::withMessages([
                    'student_id' => 'Save the academic records before completing registration.',
                ]);
            }

            foreach (['present', 'permanent'] as $type) {
                $draft->addresses()->updateOrCreate(
                    ['address_type' => $type],
                    [
                        'address_line' => $data[$type . '_address_line'],
                        'mis_city_id'  => $data[$type . '_mis_city_id'] ?? null,
                    ]
                );
            }

            $draft->update([
                'emergency_contact_name'  => $data['emergency_contact_name'],
                'emergency_contact_phone' => $data['emergency_contact_phone'],
                'registration_step'       => 3,
                'status'                  => 'active',
            ]);
        });

        return response()->json([
            'status'   => 'success',
            'message'  => 'Student registration completed.',
            'redirect' => route('students.index'),
        ]);
    }
    public function storeStep3_old(Request $request)
    {
        $student = $this->wizardStudent($request);
        $request->merge([
            'present_mis_city_id' => $request->input('present_mis_city_id') ?: null,
            'permanent_mis_city_id' => $request->input('permanent_mis_city_id') ?: null,
        ]);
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
                    'address_line' => $data[$type . '_address_line'],
                    'mis_city_id' => $data[$type . '_mis_city_id'] ?? null,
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
            'redirect' => route('students.create'),
        ]);
    }

    private function wizardStudent(Request $request, bool $required = true): ?Student
    {
        $data = $request->validate([
            'student_id' => [$required ? 'required' : 'nullable', 'integer'],
        ]);

        $id = $data['student_id'] ?? null;
        if ($id === null) {
            return null;
        }

        abort_unless(
            $request->session()->get("student_registration.$id") === $request->user()->getAuthIdentifier(),
            403
        );

        return Student::findOrFail($id);
    }
    private function wizardStudent_old2(Request $request, bool $required = true): ?Student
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
        return Student::query()->lockForUpdate()->findOrFail($student->id);
    }

    private function lockDraft_old2(Student $student): Student
    {
        $draft = Student::query()->lockForUpdate()->findOrFail($student->id);
        
        // Agar student active bhi hai tab bhi edit/update karne dein
        return $draft;
    }

    private function lockDraft_old(Student $student): Student
    {
        $draft = Student::query()->lockForUpdate()->findOrFail($student->id);
        if ($draft->status !== 'draft') {
            throw ValidationException::withMessages(['student_id' => 'This registration is already closed.']);
        }

        return $draft;
    }

    private function getReligions()
    {
        if (Schema::hasTable('religions')) {
            return DB::table('religions')->orderBy('id')->get(['id', 'title']);
        }

        return collect([
            (object)['id' => 1, 'title' => 'Islam'],
            (object)['id' => 2, 'title' => 'Christianity'],
            (object)['id' => 3, 'title' => 'Hinduism'],
            (object)['id' => 4, 'title' => 'Sikhism'],
            (object)['id' => 5, 'title' => 'Other'],
        ]);
    }
<<<<<<< HEAD
}
=======
}
>>>>>>> 21c8f95254a834db1438a25dc3f919b60eed3dda

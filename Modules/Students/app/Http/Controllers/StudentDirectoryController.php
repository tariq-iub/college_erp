<?php

namespace Modules\Students\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\SessionProgram;
use Modules\Students\Models\Student;
use Modules\Students\Models\StudentAdmissionTest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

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

        return view('students::students.create', [
            'student' => $student,
            'cities' => DB::table('mis_cities')->orderBy('title')->get(['id', 'title']),
            'religions' => $this->getReligions(),
        ]);
    }

    public function show($id)
    {
        $student = Student::with(['academics', 'addresses'])->findOrFail($id);
        $cities = DB::table('mis_cities')->pluck('title', 'id');
        return view('students::students.show', compact('student', 'cities'));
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

        if ($profilePicture) {
            if (method_exists($student, 'clearMediaCollection')) {
                $student->clearMediaCollection();
            }
            
            $media = $student->addMedia($profilePicture)->toMediaCollection();

            if (\Illuminate\Support\Facades\Schema::hasColumn('students', 'photo_path')) {
            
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

    private function lockDraft(Student $student): Student
    {
        return Student::query()->lockForUpdate()->findOrFail($student->id);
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

    public function editTestMarks(Request $request, Student $student)
    {
        $academicSessionId = $request->query('academic_session_id');
        $sessionProgramId  = $request->query('session_program_id');

        $testRecord = StudentAdmissionTest::query()
            ->where('student_id', $student->id)
            ->when($academicSessionId, fn ($q) => $q->where('academic_session_id', $academicSessionId))
            ->when($sessionProgramId, fn ($q) => $q->where('session_program_id', $sessionProgramId))
            ->latest('id')
            ->first();

        $selectedSessionId = old('academic_session_id', $testRecord->academic_session_id ?? $academicSessionId);
        $selectedProgramId = old('session_program_id', $testRecord->session_program_id ?? $sessionProgramId);

        $sessionsQuery = AcademicSession::query();
        $sessionTable = (new AcademicSession())->getTable();

        if (Schema::hasColumn($sessionTable, 'is_active')) {
            $sessionsQuery->where('is_active', 1);
        } elseif (Schema::hasColumn($sessionTable, 'status')) {
            $sessionsQuery->where('status', 'active');
        }

        $sessions = $sessionsQuery->orderByDesc('id')->get();
       
        $sessionPrograms = collect();
        if ($selectedSessionId) {
            $sessionPrograms = $this->querySessionPrograms((int) $selectedSessionId);
        }
 
        $attachments = collect();
        if ($testRecord && Schema::hasTable('media')) {
            $attachments = DB::table('media')
                ->where('model_id', $testRecord->id)
                ->whereIn('model_type', [
                    StudentAdmissionTest::class,
                    'Modules\\Students\\Models\\StudentAdmissionTest',
                ])->latest('id')->get();
        }

        return view('students::test-marks.edit', compact(
            'student',
            'testRecord',
            'sessions',
            'sessionPrograms',
            'selectedSessionId',
            'selectedProgramId',
            'attachments'
        ));
    }
    public function getSessionProgramsBySession(Request $request)
    {
        $sessionId = (int) $request->query('academic_session_id');

        if (!$sessionId) {
            return response()->json([]);
        }

        $programs = $this->querySessionPrograms($sessionId)->map(function ($program) {
            $title = $program->name
                ?? $program->title
                ?? ($program->program->name ?? null)
                ?? ('Session Program #' . $program->id);

            return [
                'id'   => $program->id,
                'name' => $title,
            ];
        })->values();

        return response()->json($programs);
    }
    public function updateTestMarks(Request $request, Student $student)
    {
        $validated = $request->validate([
            'academic_session_id' => ['required', 'integer'],
            'session_program_id'  => ['nullable', 'integer'],
            'test_title'          => ['required', 'string', 'max:150'],
            'roll_no'             => ['nullable', 'string', 'max:100'],
            'test_date'           => ['nullable', 'date'],
            'obtained_marks'      => ['required', 'numeric', 'min:0'],
            'total_marks'         => ['required', 'numeric', 'gt:0', 'gte:obtained_marks'],
            'status'              => ['nullable', 'in:pending,passed,failed'],
            'remarks'             => ['nullable', 'string', 'max:1000'],
            'result_card'         => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $testRecord = StudentAdmissionTest::updateOrCreate(
            [
                'student_id'          => $student->id,
                'academic_session_id' => $validated['academic_session_id'],
                'session_program_id'  => $validated['session_program_id'] ?? null,
            ],
            ['test_title'     => $validated['test_title'],
                'roll_no'        => $validated['roll_no'] ?? null,
                'test_date'      => $validated['test_date'] ?? null,
                'obtained_marks' => $validated['obtained_marks'],
                'total_marks'    => $validated['total_marks'],
                'status'         => $validated['status'] ?? 'pending',
                'remarks'        => $validated['remarks'] ?? null,
                'recorded_by'    => auth()->id(),
            ]
        );

        if ($request->hasFile('result_card') && Schema::hasTable('media')) {
            $this->storeResultCardInMedia($request->file('result_card'), $testRecord);
        }

        return redirect()
            ->route('students.test-marks', [
                'student'             => $student->id,
                'academic_session_id' => $testRecord->academic_session_id,
                'session_program_id'  => $testRecord->session_program_id,
            ])
            ->with('success', 'Admission test marks and result card saved successfully.');
    }

    protected function querySessionPrograms(int $sessionId)
{
    return DB::table('academic_sessions as s')
        ->join('session_programs as sp', 's.id', '=', 'sp.academic_session_id')
        ->join('programs as p', 'p.id', '=', 'sp.program_id')
        ->where('s.id', $sessionId)
        ->where('s.is_active', 1)
        ->where('p.is_active', 1)
        ->select(
            'p.id',
            'p.code',
            'p.title'
        )->orderBy('p.id')->get();
}
    protected function querySessionPrograms_old(int $sessionId)
    {
    
        $query = SessionProgram::query();
        $table = (new SessionProgram())->getTable();

        if (Schema::hasColumn($table, 'academic_session_id')) {
            $query->where('academic_session_id', $sessionId);
        } elseif (Schema::hasColumn($table, 'session_id')) {
            $query->where('session_id', $sessionId);
        }

        return $query->orderBy('id')->get();
    }
    protected function storeResultCardInMedia($file, StudentAdmissionTest $testRecord): void
    {
        $storedName = Str::random(40) . '.' . $file->getClientOriginalExtension();
        $file->storeAs('media', $storedName, 'public');

        $url  = asset('storage/media/' . $storedName);
        $size = $file->getSize() ?: 0;
        $mime = $file->getMimeType() ?: 'application/octet-stream';
        $now  = now();

        $payload = [
            'model_type' => StudentAdmissionTest::class,
            'model_id'   => $testRecord->id,
            'file_name'  => $storedName,
            'url'        => $url,
            'size'       => $size,
            'created_at' => $now,
            'updated_at' => $now,
        ];

        if (Schema::hasColumn('media', 'name')) {
            $payload['name'] = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);
        }
        if (Schema::hasColumn('media', 'disk')) {
            $payload['disk'] = 'public';
        }
        if (Schema::hasColumn('media', 'conversions_disk')) {
            $payload['conversions_disk'] = 'public';
        }
        if (Schema::hasColumn('media', 'collection_name')) {
            $payload['collection_name'] = 'result_cards';
        }
        if (Schema::hasColumn('media', 'mime_type')) {
            $payload['mime_type'] = $mime;
        }
        if (Schema::hasColumn('media', 'manipulations')) {
            $payload['manipulations'] = '[]';
        }
        if (Schema::hasColumn('media', 'custom_properties')) {
            $payload['custom_properties'] = '[]';
        }
        if (Schema::hasColumn('media', 'generated_conversions')) {
            $payload['generated_conversions'] = '[]';
        }
        if (Schema::hasColumn('media', 'responsive_images')) {
            $payload['responsive_images'] = '[]';
        }
        if (Schema::hasColumn('media', 'uuid')) {
            $payload['uuid'] = (string) Str::uuid();
        }
        if (Schema::hasColumn('media', 'order_column')) {
            $payload['order_column'] = 1;
        }

        $filteredPayload = array_filter(
            $payload,
            fn ($key) => Schema::hasColumn('media', $key),
            ARRAY_FILTER_USE_KEY
        );

        DB::table('media')->insert($filteredPayload);
    }
}


<?php

namespace Modules\Admissions\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Models\StudentAcademic;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StudentDirectoryController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        return view('admissions::students.index', [
            'students' => Student::with(['media', 'documents.documentType', 'directoryLatestTest.program', 'latestRegistration.sessionProgram.program'])->when($request->boolean('show_deleted'), fn ($query) => $query->withTrashed())->when($search !== '', fn ($query) => $query->where(function ($q) use ($search) { $q->where(fn ($name) => $name->whereNameMatches($search))->orWhere('father_name', 'like', "%{$search}%")->orWhere('cnic', 'like', "%{$search}%")->orWhere('contact_no', 'like', "%{$search}%"); \App\Support\MaskedNumberSearch::addAlternatives($q, $search, ['cnic', 'contact_no']); }))->orderBy('first_name')->orderBy('last_name')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString(),
            'requiredDocumentCount' => \Modules\DataLibrary\Models\StudentDocumentType::where('is_active', true)->count(),
        ]);
    }

    public function create()
    {
        return view('admissions::students.create', [
            'cities' => DB::table('mis_cities')->orderBy('title')->orderBy('id')->get(['id', 'title']),
            'religions' => DB::table('religions')->orderBy('title')->orderBy('id')->get(['id', 'title']),
        ]);
    }

    public function edit($id)
    {
        $student = Student::with(['media', 'academics.media', 'addresses'])->findOrFail($id);
        request()->session()->put("student_registration.{$student->id}", request()->user()->getAuthIdentifier());

        return view('admissions::students.create', [
            'student' => $student,
            'cities' => DB::table('mis_cities')->orderBy('title')->get(['id', 'title']),
            'religions' => DB::table('religions')->orderBy('title')->orderBy('id')->get(['id', 'title']),
        ]);
    }

    public function show($id, ProgramCatalog $catalog)
    {
        $student = Student::with(['media', 'academics.media', 'addresses'])->findOrFail($id);
        $cities = DB::table('mis_cities')->pluck('title', 'id');
        $student->religion_title = DB::table('religions')->where('id', $student->religion_id)->value('title');
        $student->domicile_title = DB::table('mis_cities')->where('id', $student->domicile)->value('title');
        // get admission test records for the student
        $tests_history = $student->admissionTests()->reorder()->orderByDesc('id')->get();
        $sessionNames = $catalog->sessionNames($tests_history->pluck('academic_session_id')->filter()->unique()->all());
        $programLabels = $catalog->programLabels($tests_history->pluck('session_program_id')->filter()->unique()->all());
        $testCount = $tests_history->count();
        return view('admissions::students.show', compact('student', 'cities', 'tests_history', 'testCount', 'sessionNames', 'programLabels'));
    }


    public function destroy($id)
    {
        $student = Student::findOrFail($id);
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student deleted successfully.');
    }

    public function restore($id)
    {
        Student::onlyTrashed()->findOrFail($id)->restore();

        return back()->with('success', 'Student restored successfully.');
    }

    public function storeStep1(Request $request)
    {
        $student = $this->wizardStudent($request, required: false);
        $cnicRule = Rule::unique('students', 'cnic');
        if ($student) {
            $cnicRule->ignore($student->id);
        }

        $data = $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'nullable|string|max:255',
            'father_name' => 'required|string|max:255',
            'cnic' => ['required', 'string', 'max:255', $cnicRule, new \App\Rules\UniqueNormalizedCnic('students', $student?->id)],
            'dob' => 'required|date_format:Y-m-d|before_or_equal:today',
            'gender' => 'required|in:Male,Female,Other',
            'domicile' => 'nullable|string|max:100',
            'religion_id' => 'nullable|integer',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'document' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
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
            $newFile = null;
            try {
                $oldFiles = DB::transaction(function () use ($student, $profilePicture, &$newFile) {
                    $student = Student::whereKey($student->id)->lockForUpdate()->firstOrFail();
                    $oldMedia = $student->media()->get();
                    $media = $student->addMedia($profilePicture);
                    $newFile = $media->file_name;
                    $student->update(['photo_path' => $media->file_name]);
                    $student->media()->whereIn('id', $oldMedia->modelKeys())->delete();

                    return $oldMedia->pluck('file_name')->all();
                });
            } catch (\Throwable $exception) {
                if ($newFile)
                    Storage::disk('media')->delete($newFile);
                throw $exception;
            }
            foreach ($oldFiles as $oldFile) {
                Storage::disk('media')->delete($oldFile);
            }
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
            'academics.*.id' => 'nullable|integer',
            'academics.*.degree_level' => 'required|in:Matric,Intermediate,Bachelor,Master',
            'academics.*.board_university' => 'required|string|max:255',
            'academics.*.passing_year' => 'required|digits:4|integer|between:1901,' . now()->year,
            'academics.*.roll_no' => 'required|string|max:255',
            'academics.*.total_marks' => 'required|numeric|between:0.01,999999.99',
            'academics.*.obtained_marks' => 'required|numeric|min:0|lte:academics.*.total_marks',
            'academics.*.document' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        DB::transaction(function () use ($student, $data, $request) {
            $draft = $this->lockDraft($student);
            $keptIds = [];

            foreach ($data['academics'] as $index => $row) {
                $payload = [
                    'degree_level' => $row['degree_level'],
                    'board_university' => $row['board_university'],
                    'passing_year' => $row['passing_year'],
                    'roll_no' => $row['roll_no'],
                    'total_marks' => $row['total_marks'],
                    'obtained_marks' => $row['obtained_marks'],
                    'percentage' => round(100 * $row['obtained_marks'] / $row['total_marks'], 2),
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
                    foreach ($academic->media as $existingMedia) {
                        $academic->deleteMedia($existingMedia->id);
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
            'status' => 'success',
            'message' => 'Academic records and documents saved.',
        ]);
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
                        'mis_city_id' => $data[$type . '_mis_city_id'] ?? null,
                    ]
                );
            }

            $draft->update([
                'emergency_contact_name' => $data['emergency_contact_name'],
                'emergency_contact_phone' => $data['emergency_contact_phone'],
                'registration_step' => 3,
                'status' => 'active',
            ]);
        });

        return response()->json([
            'status' => 'success',
            'message' => 'Student registration completed.',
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
            (object) ['id' => 1, 'title' => 'Islam'],
            (object) ['id' => 2, 'title' => 'Christianity'],
            (object) ['id' => 3, 'title' => 'Hinduism'],
            (object) ['id' => 4, 'title' => 'Sikhism'],
            (object) ['id' => 5, 'title' => 'Other'],
        ]);
    }
    public function getSessionProgramsBySession(Request $request, ProgramCatalog $catalog)
    {
        $sessionId = (int) $request->query('academic_session_id');

        if (!$sessionId) {
            return response()->json([]);
        }

        $programs = $catalog->programsForSession($sessionId)
            ->map(fn ($program) => ['id' => $program->id, 'name' => $program->title])
            ->values();

        return response()->json($programs);
    }

    public function academicDocument(int $academic, int $media): StreamedResponse
    {
        return StudentAcademic::findOrFail($academic)->media()->findOrFail($media)->inlineResponse();
    }
}

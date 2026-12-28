<?php

namespace Modules\Admissions\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Admissions\Models\AdmissionApplication;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Models\StudentAdmissionTest;
use Modules\Admissions\Models\StudentDocument;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'active') {
            return ['activeStudents' => Student::where('status', 'active')->where('is_active', '1')->count()];
        }
        $types = $context['types'];
        $required = count($types);
        $documents = StudentDocument::whereIn('student_document_type_id', $types)->where('path', '!=', '');
        $tests = StudentAdmissionTest::latest('test_date')->latest('id');
        if ($panel === 'personal') {
            $id = Student::where('user_id', $userId)->value('id');

            return [
                'uploaded' => $documents->where('student_id', $id)->distinct()->count('student_document_type_id'),
                'required' => $required,
                'test' => $tests->where('student_id', $id)->first()?->only(['test_title', 'obtained_marks', 'total_marks']),
            ];
        }

        $counts = $documents->selectRaw('student_id, count(distinct student_document_type_id) as uploaded')->groupBy('student_id');
        $missing = Student::leftJoinSub($counts, 'docs', 'students.id', '=', 'docs.student_id')
            ->whereRaw('coalesce(uploaded, 0) < ?', [$required]);
        $data = [
            'pendingDocs' => $missing->count(),
            'pendingApps' => AdmissionApplication::whereIn('status', AdmissionApplication::OPEN)->count(),
        ];
        if ($panel === 'summary') {
            return $data;
        }

        $latest = $tests->whereIn('student_id', Student::select('id'))->limit(6)->get();
        $names = app(StudentDirectory::class)->names($latest->pluck('student_id')->all());
        $offers = app(ProgramCatalog::class)->offerings();

        return $data + [
            'students' => Student::count(), 'tests' => StudentAdmissionTest::count(),
            'confirmed' => AdmissionApplication::where('status', 'confirmed')->count(),
            'missing' => $missing->latest('students.id')->limit(8)->get(['students.id', 'first_name', 'last_name', 'uploaded'])->toArray(),
            'required' => $required,
            'results' => $latest->map(fn ($test) => [
                $test->student_id, $names[$test->student_id]->name ?? '—',
                $test->obtained_marks.'/'.$test->total_marks, $offers[$test->session_program_id]->program ?? '—',
            ])->all(),
        ];
    }
}

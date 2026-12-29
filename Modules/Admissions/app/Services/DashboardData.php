<?php

namespace Modules\Admissions\Services;

use App\Contracts\DashboardSource;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Admissions\Models\AdmissionInquiry;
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
        if ($panel === 'demographics') {
            return $this->demographics((string) ($context['address'] ?? ''));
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
        $data = ['pendingDocs' => $missing->count()];
        if (AdmissionInquiry::tracksStudents()) {
            $data['openInquiries'] = AdmissionInquiry::whereNull('student_id')->count();
            $data['appliedInquiries'] = AdmissionInquiry::whereNotNull('student_id')->count();
        }
        if ($panel === 'summary') {
            return $data;
        }

        $latest = $tests->whereIn('student_id', Student::select('id'))->limit(6)->get();
        $names = app(StudentDirectory::class)->names($latest->pluck('student_id')->all());
        $offers = app(ProgramCatalog::class)->offerings();

        return $data + [
            'students' => Student::count(), 'tests' => StudentAdmissionTest::count(),
            'missing' => $missing->latest('students.id')->limit(8)->get(['students.id', 'first_name', 'last_name', 'uploaded'])->toArray(),
            'required' => $required,
            'results' => $latest->map(fn ($test) => [
                $test->student_id, $names[$test->student_id]->name ?? '—',
                $test->obtained_marks.'/'.$test->total_marks, $offers[$test->session_program_id]->program ?? '—',
            ])->all(),
        ];
    }

    /** Active students by gender and home city. The permanent address counts first, then the present one, then the domicile. */
    private function demographics(string $address): array
    {
        $active = Student::where('students.status', 'active')->where('is_active', '1');
        $homes = DB::table('addresses')->groupBy('student_id')->selectRaw("student_id,
            coalesce(max(case when address_type = 'permanent' then mis_city_id end), max(case when address_type = 'present' then mis_city_id end)) as city_id");
        $city = "coalesce(c.title, nullif(trim(students.domicile), ''))";
        $origins = (clone $active)->leftJoinSub($homes, 'h', 'h.student_id', '=', 'students.id')->leftJoin('mis_cities as c', 'c.id', '=', 'h.city_id')
            ->selectRaw("$city as city, count(*) as total")->groupBy('city')->orderByDesc('total')->toBase()->pluck('total', 'city')->map(fn ($total) => (int) $total);
        $unknown = (int) $origins->pull('', 0);
        // The city list mixes cases, such as BAHAWALPUR and Multan.
        $origins = $origins->groupBy(fn ($total, $name) => Str::title($name))->map->sum()->sortDesc();
        $localCity = $this->cityIn($address);
        [$local, $others] = $origins->partition(fn ($total, $name) => $localCity !== null && mb_strtolower($name) === mb_strtolower($localCity));

        return [
            'gender' => $active->selectRaw('gender, count(*) as total')->groupBy('gender')->toBase()->pluck('total', 'gender')->map(fn ($total) => (int) $total)->all(),
            'localCity' => $localCity === null ? null : Str::title($localCity), 'local' => $local->sum(), 'others' => $others->sum(), 'unknown' => $unknown,
            'origins' => $others->take(5)->all(),
        ];
    }

    /** The city an address names. When it names several, the last one counts. */
    private function cityIn(string $address): ?string
    {
        if (trim($address) === '') {
            return null;
        }
        $found = [];
        foreach (DB::table('mis_cities')->whereRaw('instr(lower(?), lower(title)) > 0', [$address])->distinct()->pluck('title') as $title) {
            if (preg_match_all('/(?<![\\pL])'.preg_quote($title, '/').'(?![\\pL])/iu', $address, $matches, PREG_OFFSET_CAPTURE)) {
                $found[$title] = [end($matches[0])[1] + strlen($title), strlen($title)];
            }
        }
        arsort($found);

        return array_key_first($found);
    }
}

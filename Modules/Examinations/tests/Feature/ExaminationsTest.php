<?php

namespace Modules\Examinations\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\Examinations\Models\Exam;
use Modules\Examinations\Models\ExamResult;
use Modules\Examinations\Models\GradeScheme;
use Modules\Examinations\Services\ExamService;
use Modules\Examinations\Services\TranscriptService;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Teaching\Contracts\CourseworkMarks;
use Tests\TestCase;

class ExaminationsTest extends TestCase
{
    use RefreshDatabase;

    private User $officer;

    private User $publisher;

    private SessionProgram $program;

    private GradeScheme $scheme;

    /** @var array<int, Course> The first has 3 credits and the second has 1. */
    private array $courses;

    /** @var array<int, ProgramEnrollment> */
    private array $students;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-20 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        $this->officer = $this->staff('officer', ['exams', 'transcripts', 'grade-schemes', 'student-semesters']);
        $this->publisher = $this->staff('publisher', ['exams', 'exam-publication']);

        $this->program = SessionProgram::orderBy('id')->firstOrFail();
        $this->program->program->update(['duration' => 3, 'duration_unit' => 'semester']);
        $this->program->sessionProgramCourses()->delete();
        $this->courses = array_map(function (array $data) {
            $course = Course::create(['course_code' => $data[0], 'title' => "Course $data[0]", 'theory_credits' => $data[1]]);
            $this->program->sessionProgramCourses()->create(['course_id' => $course->id, 'semester_number' => 1, 'course_category' => 'core', 'is_mandatory' => true, 'sort_order' => 1]);

            return $course;
        }, [['EXM-1', 3], ['EXM-2', 1]]);
        $this->students = Student::orderBy('id')->take(2)->get()->map(function (Student $student, int $index) {
            $student->user_id = User::factory()->create(['is_active' => true])->id;
            $student->save();
            User::findOrFail($student->user_id)->roles()->attach(Role::where('slug', 'student')->firstOrFail());
            $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $this->program->id, 'college_roll_number' => 'EXM-R'.$index, 'roll_no' => 'UNI-'.$index, 'enrollment_date' => '2026-09-01', 'status' => 'active']);
            $this->startSemester($registration, 1, '2026-09-01', $this->courses);

            return $registration;
        })->all();
        $this->scheme = $this->scheme('Main');
    }

    private function staff(string $slug, array $menus): User
    {
        $role = Role::create(['name' => ucfirst($slug), 'slug' => $slug, 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', $menus)->pluck('id'));
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);

        return $user;
    }

    private function scheme(string $name, array $rules = []): GradeScheme
    {
        $scheme = GradeScheme::create($rules + ['name' => $name, 'repeat_rule' => 'best', 'max_supply_courses' => 1]);
        $scheme->bands()->createMany([['grade' => 'A', 'min_percentage' => 80, 'grade_points' => 4, 'is_passing' => true], ['grade' => 'C', 'min_percentage' => 50, 'grade_points' => 2, 'is_passing' => true], ['grade' => 'F', 'min_percentage' => 0, 'grade_points' => 0, 'is_passing' => false]]);

        return $scheme;
    }

    /** @param  array<int, Course>  $courses */
    private function startSemester(ProgramEnrollment $registration, int $number, string $date, array $courses): StudentSemester
    {
        $semester = StudentSemester::create(['registration_id' => $registration->id, 'semester_number' => $number, 'started_on' => $date]);
        foreach ($courses as $course) $semester->courses()->create(['course_id' => $course->id, 'credit_hours' => $course->credit_hours, 'course_category' => 'core']);

        return $semester;
    }

    private function exam(array $data = []): Exam
    {
        $this->actingAs($this->officer)->post(route('examinations.exams.store'), $data + [
            'session_program_id' => $this->program->id, 'semester_number' => 1, 'kind' => 'regular', 'title' => 'Final Exam', 'grade_scheme_id' => $this->scheme->id,
            'starts_on' => '2027-01-10', 'ends_on' => '2027-01-30', 'sessional_total' => 40, 'final_total' => 60,
        ])->assertSessionHasNoErrors();

        return Exam::latest('id')->with('papers')->firstOrFail();
    }

    /** @param  array<int, array<int, array{0: ?float, 1: ?float}|null>>  $marks  By course and then student. Null marks the student absent. */
    private function enter(Exam $exam, array $marks): void
    {
        $candidates = app(ExamService::class)->candidates($exam);
        foreach ($marks as $course => $rows) {
            $paper = $exam->papers->firstWhere('course_id', $this->courses[$course]->id);
            $data = [];
            foreach ($rows as $student => $row) {
                $id = $candidates[$paper->id]->firstWhere('registration_id', $this->students[$student]->id)->id;
                $data[$id] = ['sessional_marks' => $row[0] ?? null, 'final_marks' => $row[1] ?? null, 'is_absent' => $row === null ? 1 : 0];
            }
            $this->actingAs($this->officer)->put(route('examinations.exams.marks.update', [$exam, $paper]), ['count' => count($data), 'rows' => $data])->assertSessionHasNoErrors();
        }
    }

    private function publish(Exam $exam)
    {
        return $this->actingAs($this->publisher)->post(route('examinations.publication.store', $exam), ['result_date' => '2027-01-20']);
    }

    private function transcript(int $student): object
    {
        return app(TranscriptService::class)->find($this->students[$student]->id);
    }

    private function studentUser(int $index): User
    {
        return User::findOrFail(Student::findOrFail($this->students[$index]->student_id)->user_id);
    }

    public function test_grade_schemes_are_validated_and_locked_once_used(): void
    {
        $this->actingAs($this->officer);
        $this->get(route('examinations.schemes.create'))->assertOk();
        $band = fn ($grade, $from, $points, $passing) => ['grade' => $grade, 'min_percentage' => $from, 'grade_points' => $points] + ($passing ? ['is_passing' => 1] : []);
        $data = ['name' => 'University', 'repeat_rule' => 'latest', 'max_supply_courses' => '', 'final_pass_percentage' => 33, 'bands' => [$band('P', 50, 2, true), $band('F', 0, 0, false), ['grade' => '', 'min_percentage' => '', 'grade_points' => '']]];
        $store = route('examinations.schemes.store');
        $this->post($store, ['bands' => [$band('P', 50, 2, true), $band('F', 10, 0, false)]] + $data)->assertSessionHasErrors('bands');
        $this->post($store, ['bands' => [$band('P', 0, 2, true)]] + $data)->assertSessionHasErrors('bands');
        $this->post($store, ['bands' => [$band('A', 80, 4, true), $band('X', 60, 0, false), $band('P', 50, 0, true), $band('F', 0, 0, false)]] + $data)->assertSessionHasErrors('bands');
        $this->post($store, ['bands' => [$band('A', 80, 1, true), $band('P', 50, 2, true), $band('F', 0, 0, false)]] + $data)->assertSessionHasErrors('bands');
        $this->post($store, ['bands' => [$band('P', 50, 2, true), $band('Q', '50.0', 2, true), $band('F', 0, 0, false)]] + $data)->assertSessionHasErrors('bands');
        $this->post($store, $data)->assertSessionHasNoErrors();
        $scheme = GradeScheme::where('name', 'University')->firstOrFail();
        $this->assertSame([2, null, 33.0], [$scheme->bands()->count(), $scheme->max_supply_courses, $scheme->final_pass_percentage]);
        // A high total does not help a student below the final exam minimum.
        $this->assertSame(['F', 'P', 'F'], [$scheme->grade(60, 30, false)->grade, $scheme->grade(60, 33, false)->grade, $scheme->grade(60, 90, true)->grade]);
        $this->delete(route('examinations.schemes.destroy', $scheme))->assertSessionHasNoErrors();
        $this->assertModelMissing($scheme);

        $exam = $this->exam();
        $this->delete(route('examinations.schemes.destroy', $this->scheme))->assertSessionHasErrors('scheme');
        $update = route('examinations.schemes.update', $this->scheme);
        $this->put($update, ['name' => 'Main'] + $data)->assertSessionHasNoErrors();
        $exam->update(['published_at' => now()]);
        $this->put($update, ['name' => 'Main'] + $data)->assertSessionHasErrors('scheme');
        $this->get(route('examinations.schemes.edit', $this->scheme))->assertOk()->assertSee('Copy it');
        $this->get(route('examinations.schemes.create', ['copy' => $this->scheme->id]))->assertOk()->assertSee('value="P"', false);
        $this->get(route('examinations.schemes.index'))->assertOk()->assertSee('Main');
    }

    public function test_the_date_sheet_and_slips(): void
    {
        $blocked = [];
        $this->mock(FeeClearance::class)->shouldReceive('check')->andReturnUsing(function (array $ids) use (&$blocked) {
            return array_fill_keys(array_intersect($ids, $blocked), (object) ['balance' => 100, 'arrears' => 100, 'overridden' => false, 'blocked' => true]);
        });
        $exam = $this->exam();
        $this->assertSame(2, $exam->papers->count());
        [$one, $two] = $exam->papers->all();
        $row = ['held_on' => '2027-01-22', 'starts_at' => '09:00', 'ends_at' => '12:00', 'venue' => 'Hall 1', 'sessional_total' => 40, 'final_total' => 60];
        $save = fn (array $first, array $second) => $this->put(route('examinations.exams.update', $exam), ['title' => 'Final Exam', 'grade_scheme_id' => $this->scheme->id, 'starts_on' => '2027-01-10', 'ends_on' => '2027-01-30', 'instructions' => 'Bring your card', 'papers' => [$one->id => $first + $row, $two->id => $second + $row]]);
        $release = fn (int $on) => $this->put(route('examinations.exams.slips.release', $exam), ['on' => $on]);
        $release(1)->assertSessionHasErrors('exam');
        $save([], [])->assertSessionHasErrors("papers.{$two->id}.starts_at");
        $save([], ['held_on' => '2027-02-22'])->assertSessionHasErrors("papers.{$two->id}.held_on");
        $save([], ['ends_at' => '08:00'])->assertSessionHasErrors("papers.{$two->id}.ends_at");
        $save([], ['held_on' => '2027-01-23'])->assertSessionHasNoErrors();
        $slip = route('student.exams.slip', $exam);
        $this->actingAs($this->studentUser(0))->get($slip)->assertNotFound();
        $dashboard = fn () => count(app('dashboard.Examinations')->read('events', $this->studentUser(0)->id, ['from' => '2027-01-20', 'to' => '2027-02-28', 'own' => true])['events']);
        $this->assertSame(0, $dashboard());
        $this->get(route('student.results'))->assertOk()->assertDontSee('Hall 1');

        $this->actingAs($this->officer);
        $release(1)->assertSessionHasNoErrors();
        $this->get(route('examinations.exams.slips.index', $exam))->assertOk()->assertSee('Released');
        $this->get(route('examinations.exams.slips.print', $exam))->assertOk()->assertSee('EXM-R0')->assertSee('EXM-R1')->assertSee('Bring your card');
        $this->actingAs($this->studentUser(0))->get(route('student.results'))->assertOk()->assertSee('Hall 1')->assertSee('Download Roll Number Slip');
        $this->get($slip)->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->assertGreaterThan(0, $dashboard());
        $this->get(route('examinations.exams.show', $exam))->assertForbidden();

        // Finance blocks the first student.
        $blocked = [$this->students[0]->id];
        $this->get($slip)->assertForbidden();
        $this->assertSame(0, $dashboard());
        $this->get(route('student.results'))->assertOk()->assertSee('held for unpaid fees');
        $this->actingAs($this->officer)->get(route('examinations.exams.slips.print', $exam))->assertOk()->assertDontSee('EXM-R0')->assertSee('EXM-R1');
        $this->get(route('examinations.exams.slips.print', [$exam, $this->students[0]->id]))->assertForbidden();
    }

    public function test_results_are_graded_published_and_locked(): void
    {
        $exam = $this->exam();
        $paper = $exam->papers->first();
        $id = app(ExamService::class)->candidates($exam)[$paper->id]->keys()->first();
        $url = route('examinations.exams.marks.update', [$exam, $paper]);
        $this->get(route('examinations.exams.marks.edit', [$exam, $paper]))->assertOk()->assertSee('EXM-R0');
        $this->put($url, ['count' => 1, 'rows' => [$id => ['final_marks' => 61]]])->assertSessionHasErrors("rows.$id.final_marks");
        $this->put($url, ['count' => 1, 'rows' => [999999 => ['final_marks' => 1]]])->assertSessionHasErrors('rows');
        $this->put($url, ['count' => 2, 'rows' => [$id => ['final_marks' => 1]]])->assertSessionHasErrors('rows');
        $this->assertSame(0, ExamResult::count());

        $this->enter($exam, [[[36, 50], [20, 30]], [[30, 30]]]);
        $this->publish($exam)->assertSessionHasErrors('exam');
        $this->enter($exam, [1 => [1 => null]]);
        $this->actingAs($this->officer)->post(route('examinations.publication.store', $exam), ['result_date' => '2027-01-20'])->assertForbidden();
        $page = $this->actingAs($this->studentUser(0))->get(route('student.results'));
        $page->assertOk()->assertSee('Results Awaited')->assertDontSee('86 / 100');
        $this->get(route('student.exams.transcript', $this->students[0]->id))->assertNotFound();

        $this->publish($exam)->assertSessionHasNoErrors();
        $transcript = $this->transcript(0);
        // Three credits of A and one of C.
        $this->assertSame([3.5, 3.5, 4, 'pass'], [$transcript->cgpa, $transcript->semesters[0]->gpa, $transcript->credits, $transcript->semesters[0]->status]);
        $second = $this->transcript(1);
        $this->assertSame([1.5, 3, 'supply', 'EXM-2'], [$second->cgpa, $second->credits, $second->semesters[0]->status, $second->outstanding[0]->code]);

        $this->actingAs($this->studentUser(0))->get(route('student.results'))->assertOk()->assertSee('86 / 100')->assertSee('3.50');
        $this->get(route('student.exams.transcript', $this->students[0]->id))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('student.exams.transcript', $this->students[1]->id))->assertNotFound();
        $this->actingAs($this->officer)->get(route('examinations.exams.results', $exam))->assertOk()->assertSee('Absent')->assertSee('Supply');
        $this->get(route('examinations.transcripts.index', ['search' => 'EXM-R1']))->assertOk()->assertSee('EXM-R1')->assertDontSee('EXM-R0');
        $this->get(route('examinations.transcripts.show', $this->students[0]->id))->assertOk()->assertSee('3.50');
        $this->get(route('examinations.transcripts.print', $this->students[0]->id))->assertOk()->assertSee('Academic Transcript');
        $this->get(route('examinations.transcripts.pdf', $this->students[0]->id))->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->put($url, ['count' => 1, 'rows' => [$id => ['final_marks' => 10]]])->assertSessionHasErrors('exam');
        $this->delete(route('examinations.exams.destroy', $exam))->assertSessionHasErrors('exam');
        $this->delete(route('examinations.publication.destroy', $exam), ['reason' => 'x'])->assertForbidden();
        $withdraw = fn (array $data) => $this->actingAs($this->publisher)->delete(route('examinations.publication.destroy', $exam), $data);
        $withdraw([])->assertSessionHasErrors('reason');
        $withdraw(['reason' => 'Wrong marks'])->assertSessionHasNoErrors();
        $this->assertNull($this->transcript(0)->cgpa);
        $this->assertDatabaseHas('activity_log', ['event' => 'exam.withdrawn']);
    }

    public function test_a_supply_exam_takes_only_failed_courses_and_carries_sessional_marks(): void
    {
        $regular = $this->exam();
        $this->post(route('examinations.exams.store'), ['session_program_id' => $this->program->id, 'semester_number' => 1, 'kind' => 'supply', 'title' => 'Too Early', 'grade_scheme_id' => $this->scheme->id, 'starts_on' => '2027-01-10', 'ends_on' => '2027-01-30', 'sessional_total' => 40, 'final_total' => 60])->assertSessionHasErrors('semester_number');
        $this->enter($regular, [[[36, 50], [20, 30]], [[30, 30], [25, 10]]]);
        $this->publish($regular)->assertSessionHasNoErrors();

        $supply = $this->exam(['kind' => 'supply', 'title' => 'Supply Exam', 'starts_on' => '2027-02-10', 'ends_on' => '2027-02-20', 'sessional_total' => 10]);
        $this->assertSame([$this->courses[1]->id], $supply->papers->pluck('course_id')->all());
        $paper = $supply->papers->first();
        $this->assertSame(40.0, $paper->sessional_total);
        $candidates = app(ExamService::class)->candidates($supply)[$paper->id];
        $this->assertSame([$this->students[1]->id], $candidates->pluck('registration_id')->all());
        $this->get(route('examinations.exams.marks.edit', [$supply, $paper]))->assertOk()->assertSee('value="25"', false)->assertSee('earlier exam');
        $this->enter($supply, [1 => [1 => [25, 40]]]);
        $this->actingAs($this->publisher)->delete(route('examinations.publication.destroy', $regular), ['reason' => 'x'])->assertSessionHasErrors('exam');
        $this->travelTo('2027-02-25 09:00:00');
        $this->assertSame('supply', $this->transcript(1)->semesters[0]->status);
        $this->post(route('examinations.publication.store', $supply), ['result_date' => '2027-02-25'])->assertSessionHasNoErrors();

        $transcript = $this->transcript(1);
        $this->assertSame(['pass', 2.0, 4, []], [$transcript->semesters[0]->status, $transcript->cgpa, $transcript->credits, $transcript->outstanding]);
        $this->assertSame(2, $transcript->semesters[0]->courses->firstWhere('code', 'EXM-2')->results->count());
    }

    public function test_repeated_courses_count_once_in_the_cgpa(): void
    {
        $first = $this->exam();
        $this->enter($first, [[[36, 50], [10, 10]], [[30, 30], [10, 10]]]);
        $this->publish($first)->assertSessionHasNoErrors();
        $this->assertSame('fail', $this->transcript(1)->semesters[0]->status);

        StudentSemester::where('registration_id', $this->students[1]->id)->update(['status' => 'repeated', 'ended_on' => '2027-02-01']);
        $this->startSemester($this->students[1], 1, '2027-02-01', $this->courses);
        $second = $this->exam(['title' => 'Repeat Exam', 'starts_on' => '2027-06-01', 'ends_on' => '2027-06-30']);
        // The student who passed is not in it, and neither is the first attempt.
        $this->assertSame([$this->students[1]->id], app(ExamService::class)->candidates($second)->flatten(1)->pluck('registration_id')->unique()->values()->all());
        $this->enter($second, [[1 => [20, 30]], [1 => [36, 50]]]);
        $this->travelTo('2027-07-10 09:00:00');
        $this->actingAs($this->publisher)->post(route('examinations.publication.store', $second), ['result_date' => '2027-07-10'])->assertSessionHasNoErrors();
        $transcript = $this->transcript(1);
        // The first attempt keeps its own GPA, but only the repeat counts in the CGPA: 3 credits of C and 1 of A.
        $this->assertSame([0.0, 2.5, 2.5, 4], [$transcript->semesters[0]->gpa, $transcript->semesters[1]->gpa, $transcript->cgpa, $transcript->credits]);
        $this->assertSame([], $transcript->outstanding);
    }

    public function test_marks_are_imported_from_a_sheet_or_not_at_all(): void
    {
        $exam = $this->exam();
        $sheet = $this->get(route('examinations.exams.sheet.download', $exam))->assertOk()->streamedContent();
        $this->assertStringContainsString('"College Roll Number","Roll Number","Registration Number",Student,"EXM-1 Sessional","EXM-1 Final","EXM-2 Sessional","EXM-2 Final"', $sheet);
        $import = fn (string $csv) => $this->post(route('examinations.exams.sheet.import', $exam), ['sheet' => UploadedFile::fake()->createWithContent('marks.csv', $csv)]);
        $import("College Roll Number,EXM-9 Final\nEXM-R0,5\n")->assertSessionHasErrors('sheet');
        $import("College Roll Number,EXM-1 Final\nEXM-R0,50\nNOBODY,40\n")->assertSessionHasErrors('sheet');
        $import("College Roll Number,EXM-1 Final\nEXM-R0,50\nEXM-R1,61\n")->assertSessionHasErrors('sheet');
        $import("College Roll Number,EXM-1 Final\nEXM-R0,50\nEXM-R0,40\n")->assertSessionHasErrors('sheet');
        $import("Student,EXM-1 Final\nX,50\n")->assertSessionHasErrors('sheet');
        $this->assertSame(0, ExamResult::count());

        $import("\xEF\xBB\xBFRoll Number;EXM-1 Sessional;EXM-1 Final;EXM-2 Final\nUNI-0;36;50.5;\nuni-1;20;30;A\n")->assertSessionHasNoErrors();
        $this->assertSame(3, ExamResult::count());
        $import("College Roll Number,EXM-1 Final\nEXM-R0,40\n")->assertSessionHasNoErrors();
        $this->assertDatabaseHas('exam_results', ['registration_id' => $this->students[0]->id, 'sessional_marks' => 36, 'final_marks' => 40]);
        $this->assertDatabaseHas('exam_results', ['registration_id' => $this->students[1]->id, 'is_absent' => true]);
        // A downloaded sheet can be imported again without changes.
        $import($this->get(route('examinations.exams.sheet.download', $exam))->streamedContent())->assertSessionHasNoErrors();
        $this->assertSame(3, ExamResult::count());
    }

    public function test_sessional_marks_are_filled_from_coursework(): void
    {
        $exam = $this->exam();
        $paper = $exam->papers->firstWhere('course_id', $this->courses[0]->id);
        $ids = app(ExamService::class)->candidates($exam)[$paper->id]->keys()->all();
        $this->enter($exam, [[1 => [12, null]]]);
        $this->mock(CourseworkMarks::class)->shouldReceive('percentages')->with($this->program->id, 1, $this->courses[0]->id)->andReturn([$ids[0] => 82.5, $ids[1] => 90.0, 999999 => 50.0]);
        $this->post(route('examinations.exams.marks.fill', [$exam, $paper]))->assertSessionHas('success');
        $this->assertSame([33.0, 12.0], ExamResult::orderBy('course_registration_id')->pluck('sessional_marks')->map(fn ($marks) => (float) $marks)->all());
    }

    public function test_courses_and_semesters_with_marks_are_kept(): void
    {
        $exam = $this->exam();
        $this->enter($exam, [[[30, 30]]]);
        $registration = $this->students[0]->id;
        $semester = StudentSemester::where('registration_id', $registration)->firstOrFail();
        $drop = fn (int $course) => $this->delete(route('student-semesters.courses.destroy', [$registration, $semester->courses()->where('course_id', $this->courses[$course]->id)->firstOrFail()->id]));
        $drop(0)->assertSessionHasErrors('course_id');
        $drop(1)->assertSessionHasNoErrors();
        $this->delete(route('student-semesters.undo', [$registration, $semester->id]))->assertSessionHasErrors('students');
        $this->delete(route('examinations.exams.papers.destroy', [$exam, $exam->papers->firstWhere('course_id', $this->courses[0]->id)]))->assertSessionHasErrors('papers');
        $this->delete(route('examinations.exams.destroy', $exam))->assertSessionHasErrors('exam');
        $this->assertModelExists($semester);
    }
}

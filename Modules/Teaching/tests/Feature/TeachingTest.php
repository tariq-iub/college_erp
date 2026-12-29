<?php

namespace Modules\Teaching\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\Section;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\FacultyHR\Models\Employee;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Teaching\Models\ClassAssessment;
use Modules\Teaching\Models\ClassAttendance;
use Modules\Teaching\Models\ClassLecture;
use Modules\Teaching\Models\ClassSubmission;
use Modules\Teaching\Models\TeachingClass;
use Modules\Teaching\Services\ClassService;
use Tests\TestCase;

class TeachingTest extends TestCase
{
    use RefreshDatabase;

    private User $office;

    private User $teacher;

    private Employee $employee;

    private Employee $other;

    private SessionProgram $program;

    private Course $course;

    private Course $second;

    private Section $a;

    private Section $b;

    /** @var array<int, ProgramEnrollment> One in section A and one in section B. */
    private array $students;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-10-05 09:00:00');
        Storage::fake('local');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);

        $role = Role::create(['name' => 'Office', 'slug' => 'office', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['class-allocation', 'timetable', 'my-classes', 'student-semesters'])->pluck('id'));
        $this->office = $this->user('office');
        $this->teacher = $this->user('teacher');
        $this->employee = $this->employee('T-1', $this->teacher);
        $this->other = $this->employee('T-2');

        $this->program = SessionProgram::orderBy('id')->firstOrFail();
        $this->program->program->update(['duration' => 3, 'duration_unit' => 'semester']);
        $this->program->sessionProgramCourses()->delete();
        [$this->course, $this->second] = array_map(function ($code) {
            $course = Course::create(['course_code' => $code, 'title' => "Course $code"]);
            $this->program->sessionProgramCourses()->create(['course_id' => $course->id, 'semester_number' => 1, 'course_category' => 'core', 'is_mandatory' => true, 'sort_order' => 1]);

            return $course;
        }, ['TCH-1', 'TCH-2']);
        [$this->a, $this->b] = array_map(fn ($name) => Section::create(['session_program_id' => $this->program->id, 'name' => $name]), ['A', 'B']);
        $this->students = Student::orderBy('id')->take(2)->get()->map(function (Student $student, int $index) {
            $student->user_id = $this->user('student')->id;
            $student->save();
            $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $this->program->id, 'college_roll_number' => 'TCH-'.$index, 'enrollment_date' => '2026-09-01', 'status' => 'active']);
            $this->startSemester($registration, [$this->a, $this->b][$index], '2026-09-01');

            return $registration;
        })->all();
    }

    private function user(string $role): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('slug', $role)->firstOrFail());

        return $user;
    }

    private function employee(string $code, ?User $user = null): Employee
    {
        return Employee::create(['employee_code' => $code, 'name' => "Teacher $code", 'email' => "$code@example.test", 'user_id' => $user?->id, 'employment_type' => 'permanent', 'status' => 'active']);
    }

    private function startSemester(ProgramEnrollment $registration, ?Section $section, string $date): StudentSemester
    {
        $semester = StudentSemester::create(['registration_id' => $registration->id, 'semester_number' => 1, 'section_id' => $section?->id, 'started_on' => $date]);
        foreach ([$this->course, $this->second] as $course) $semester->courses()->create(['course_id' => $course->id, 'credit_hours' => 3, 'course_category' => 'core']);

        return $semester;
    }

    private function teachingClass(?Section $section = null, ?Course $course = null, ?Employee $teacher = null): TeachingClass
    {
        return TeachingClass::create([
            'session_program_id' => $this->program->id, 'semester_number' => 1, 'course_id' => ($course ?? $this->course)->id, 'section_id' => $section?->id,
            'teacher_id' => ($teacher ?? $this->employee)->id, 'starts_on' => '2026-09-01', 'ends_on' => '2027-01-31',
        ]);
    }

    private function studentUser(int $index): User
    {
        return User::findOrFail(Student::findOrFail($this->students[$index]->student_id)->user_id);
    }

    /** The student's course registration in a class. */
    private function place(TeachingClass $class, int $index): int
    {
        return app(ClassService::class)->students($class)->firstWhere('registration_id', $this->students[$index]->id)->id;
    }

    private function assessment(TeachingClass $class, array $data): ClassAssessment
    {
        $this->actingAs($this->teacher)->post(route('teaching.my.assessments.store', $class), $data + ['type' => 'assignment', 'mode' => 'marks', 'title' => 'Work'])->assertSessionHasNoErrors();

        return ClassAssessment::latest('id')->firstOrFail();
    }

    public function test_the_office_allocates_courses_once_per_student_group(): void
    {
        $this->actingAs($this->office);
        $this->get(route('teaching.classes.create', ['program_id' => $this->program->id, 'semester' => 1]))->assertOk()->assertSee('TCH-1')->assertSee('No Login');
        $data = ['session_program_id' => $this->program->id, 'semester_number' => 1, 'section_id' => $this->a->id, 'starts_on' => '2026-09-01', 'ends_on' => '2027-01-31', 'teachers' => [$this->course->id => $this->employee->id, $this->second->id => '']];
        $this->post(route('teaching.classes.store'), $data)->assertSessionHas('success', '1 class allocated.');
        $this->post(route('teaching.classes.store'), $data)->assertSessionHasErrors('teachers');
        $this->post(route('teaching.classes.store'), ['section_id' => ''] + $data)->assertSessionHasErrors('teachers');
        $this->post(route('teaching.classes.store'), ['section_id' => $this->b->id] + $data)->assertSessionHasNoErrors();
        $this->post(route('teaching.classes.store'), ['teachers' => ['']] + $data)->assertSessionHasErrors('teachers');
        $this->post(route('teaching.classes.store'), ['semester_number' => 9] + $data)->assertSessionHasErrors('semester_number');
        $this->assertSame(2, TeachingClass::count());

        $class = TeachingClass::firstOrFail();
        $this->get(route('teaching.classes.index', ['teacher_id' => $this->employee->id]))->assertOk()->assertSee('Section A');
        $this->get(route('teaching.classes.edit', $class))->assertOk()->assertSee('1 student');
        $this->employee->update(['status' => 'inactive']);
        $update = ['teacher_id' => $this->other->id, 'starts_on' => '2026-09-01', 'ends_on' => '2027-01-31'];
        $this->put(route('teaching.classes.update', $class), $update)->assertSessionHasNoErrors();
        $this->put(route('teaching.classes.update', $class), ['teacher_id' => $this->employee->id] + $update)->assertSessionHasErrors('teacher_id');
        $this->put(route('teaching.classes.status', $class), ['closed' => 1]);
        $this->put(route('teaching.classes.update', $class), $update)->assertSessionHasErrors('class');
        $this->put(route('teaching.classes.status', $class), ['closed' => 0]);
        $this->delete(route('teaching.classes.destroy', $class))->assertSessionHasNoErrors();
        $this->assertModelMissing($class);
    }

    public function test_the_timetable_refuses_clashes(): void
    {
        $this->actingAs($this->office);
        $class = $this->teachingClass($this->a);
        $period = ['weekday' => 1, 'starts_at' => '09:00', 'ends_at' => '10:00', 'room' => 'R1'];
        $add = fn (TeachingClass $class, array $data = []) => $this->post(route('teaching.classes.slots.store', $class), $data + $period);
        $add($class)->assertSessionHasNoErrors();
        $add($class, ['starts_at' => '09:30', 'ends_at' => '10:30'])->assertSessionHasErrors('starts_at');
        $add($class, ['starts_at' => '10:00', 'ends_at' => '09:00'])->assertSessionHasErrors('ends_at');

        $sameTeacher = $this->teachingClass($this->b);
        $add($sameTeacher, ['room' => 'R2'])->assertSessionHasErrors('starts_at');
        $add($sameTeacher, ['starts_at' => '10:00', 'ends_at' => '11:00'])->assertSessionHasNoErrors();
        $otherTeacher = $this->teachingClass($this->b, $this->second, $this->other);
        $add($otherTeacher, ['room' => 'r1'])->assertSessionHasErrors('starts_at');
        $add($otherTeacher, ['room' => 'R2'])->assertSessionHasNoErrors();
        $sameStudents = $this->teachingClass($this->a, $this->second, $this->other);
        $add($sameStudents, ['room' => 'R3'])->assertSessionHasErrors('starts_at');

        $this->put(route('teaching.classes.update', $otherTeacher), ['teacher_id' => $this->employee->id, 'starts_on' => '2026-09-01', 'ends_on' => '2027-01-31'])->assertSessionHasErrors('starts_at');
        $this->get(route('teaching.timetable.index', ['room' => 'R1']))->assertOk()->assertSee('Monday')->assertSee('Room R1')->assertDontSee('Room R2');
        $this->get(route('teaching.timetable.index', ['date' => '2028-01-01']))->assertOk()->assertSee('No Periods Scheduled');
        $this->delete(route('teaching.classes.slots.destroy', [$class, $class->slots()->firstOrFail()]))->assertSessionHasNoErrors();
        $this->assertSame(0, $class->slots()->count());
    }

    public function test_teachers_only_reach_their_own_classes(): void
    {
        $own = $this->teachingClass($this->a);
        $foreign = $this->teachingClass($this->b, null, $this->other);
        $lecture = ClassLecture::create(['class_id' => $foreign->id, 'held_on' => '2026-10-01', 'starts_at' => '09:00']);

        $this->post(route('login'), ['email' => $this->teacher->email, 'password' => 'password-For-Testing-123!'])->assertRedirect(route('teaching.my.index'));
        $this->get(route('teaching.my.index'))->assertOk()->assertSee('Section A')->assertDontSee('Section B');
        $this->get(route('teaching.my.show', $own))->assertOk()->assertSee('TCH-0')->assertDontSee('TCH-1</span>', false);
        $this->get(route('teaching.my.show', $foreign))->assertForbidden();
        $this->post(route('teaching.my.lectures.store', $foreign), [])->assertForbidden();
        $this->put(route('teaching.my.lectures.update', [$own, $lecture]), ['held_on' => '2026-10-01', 'starts_at' => '09:00'])->assertNotFound();
        $this->get(route('teaching.classes.index'))->assertForbidden();
        $this->get(route('teaching.timetable.index'))->assertForbidden();

        $this->actingAs($this->office)->get(route('teaching.my.show', $foreign))->assertOk();
        $this->actingAs($this->user('teacher'))->get(route('teaching.my.index'))->assertOk()->assertSee('not linked');
        $this->get(route('teaching.my.show', $own))->assertForbidden();
        $this->actingAs($this->studentUser(0))->get(route('teaching.my.show', $own))->assertForbidden();
    }

    public function test_attendance_is_recorded_corrected_and_summarized(): void
    {
        $class = $this->teachingClass();
        [$one, $two] = [$this->place($class, 0), $this->place($class, 1)];
        $this->actingAs($this->teacher);
        $url = route('teaching.my.lectures.store', $class);
        $data = ['held_on' => '2026-10-05', 'starts_at' => '08:00', 'topic' => 'Introduction', 'attendance' => [$one => 'present', $two => 'absent']];
        $this->get(route('teaching.my.lectures.create', $class))->assertOk();
        $this->post($url, ['held_on' => '2026-10-06'] + $data)->assertSessionHasErrors('held_on');
        $this->post($url, ['held_on' => '2026-08-31'] + $data)->assertSessionHasErrors('held_on');
        $this->post($url, ['attendance' => [$one => 'present']] + $data)->assertSessionHasErrors('attendance');
        $this->post($url, ['attendance' => [$one => 'present', $two => 'maybe']] + $data)->assertSessionHasErrors();
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->post($url, $data)->assertSessionHasErrors('starts_at');
        $this->post($url, ['held_on' => '2026-10-02', 'attendance' => [$one => 'leave', $two => 'late']] + $data)->assertSessionHasNoErrors();
        $this->assertSame([2, 4], [ClassLecture::count(), ClassAttendance::count()]);
        $this->get(route('teaching.my.show', $class))->assertOk()->assertSee('1 of 1')->assertSee('100%')->assertSee('50%');

        $lecture = ClassLecture::whereDate('held_on', '2026-10-05')->firstOrFail();
        $this->put(route('teaching.my.lectures.update', [$class, $lecture]), ['attendance' => [$one => 'present', $two => 'present']] + $data)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('activity_log', ['event' => 'lecture.corrected']);
        $this->actingAs($this->studentUser(1))->get(route('student.classes.index'))->assertOk()->assertSee('100%');
        $this->get(route('student.classes.show', $class))->assertOk()->assertSee('Introduction')->assertSee('2 of 2 lectures');

        $class->update(['closed_at' => now()]);
        $this->actingAs($this->teacher)->delete(route('teaching.my.lectures.destroy', [$class, $lecture]))->assertSessionHasErrors('class');
        $this->assertModelExists($lecture);
    }

    public function test_materials_are_private_to_the_class(): void
    {
        $class = $this->teachingClass($this->a);
        $this->actingAs($this->teacher);
        $this->post(route('teaching.my.materials.store', $class), ['title' => 'Notes'])->assertSessionHasErrors('link');
        $this->post(route('teaching.my.materials.store', $class), ['title' => 'Notes', 'link' => 'javascript:alert(1)'])->assertSessionHasErrors('link');
        $this->post(route('teaching.my.materials.store', $class), ['title' => 'Notes', 'file' => UploadedFile::fake()->create('page.html', 5, 'text/html')])->assertSessionHasErrors('file');
        $this->post(route('teaching.my.materials.store', $class), ['title' => 'Notes', 'file' => UploadedFile::fake()->create('notes.pdf', 5, 'application/pdf')])->assertSessionHasNoErrors();
        $material = $class->materials()->firstOrFail();
        Storage::disk('local')->assertExists($material->file_path);

        $this->actingAs($this->studentUser(0))->get(route('student.classes.show', $class))->assertOk()->assertSee('notes.pdf');
        $this->get(route('student.classes.materials.show', [$class, $material]))->assertOk()->assertDownload('notes.pdf');
        $this->get(route('teaching.my.materials.show', [$class, $material]))->assertForbidden();
        $this->actingAs($this->studentUser(1))->get(route('student.classes.materials.show', [$class, $material]))->assertNotFound();
        $this->actingAs($this->teacher)->delete(route('teaching.my.materials.destroy', [$class, $material]))->assertSessionHasNoErrors();
        $this->assertModelMissing($material);
    }

    public function test_marks_stay_hidden_until_they_are_released(): void
    {
        $class = $this->teachingClass();
        $midterm = $this->assessment($class, ['type' => 'midterm', 'title' => 'Midterm Exam', 'total_marks' => 30, 'due_at' => '2026-10-04T10:00']);
        [$one, $two] = [$this->place($class, 0), $this->place($class, 1)];
        $url = route('teaching.my.assessments.marks', [$class, $midterm]);
        $this->put($url, ['rows' => [$one => ['marks' => 31]]])->assertSessionHasErrors("rows.$one.marks");
        $this->put($url, ['rows' => [9999 => ['marks' => 1]]])->assertSessionHasErrors('marks');
        $this->put($url, ['rows' => [$one => ['marks' => '24.5', 'remarks' => 'Good work'], $two => ['marks' => '', 'is_absent' => 1]]])->assertSessionHasNoErrors();
        $this->put(route('teaching.my.assessments.update', [$class, $midterm]), ['type' => 'midterm', 'mode' => 'marks', 'title' => 'Midterm Exam', 'total_marks' => 20])->assertSessionHasErrors('total_marks');
        $this->delete(route('teaching.my.assessments.destroy', [$class, $midterm]))->assertSessionHasErrors('assessment');
        $this->get(route('teaching.my.show', $class))->assertSee('24.5 / 30')->assertSee('0 / 30');

        $page = route('student.classes.assessments.show', [$class, $midterm]);
        $this->actingAs($this->studentUser(0))->get($page)->assertNotFound();
        $this->actingAs($this->teacher)->put(route('teaching.my.assessments.publish', [$class, $midterm]), ['on' => 1]);
        $this->actingAs($this->studentUser(0))->get($page)->assertOk()->assertSee('Not Released')->assertDontSee('24.5')->assertDontSee('Good work');
        $this->actingAs($this->teacher)->put(route('teaching.my.assessments.release', [$class, $midterm]), ['on' => 1])->assertSessionHasNoErrors();
        $this->actingAs($this->studentUser(0))->get($page)->assertSee('24.5 / 30')->assertSee('Good work');
        $this->actingAs($this->studentUser(1))->get($page)->assertSee('Absent')->assertDontSee('24.5');
        $this->assertDatabaseHas('activity_log', ['event' => 'marks.saved']);
    }

    public function test_students_submit_assignments_until_the_deadline(): void
    {
        $class = $this->teachingClass($this->a);
        $assignment = $this->assessment($class, ['mode' => 'upload', 'total_marks' => 10, 'due_at' => '2026-10-10T12:00', 'allow_late' => 0]);
        $submit = route('student.classes.assessments.submit', [$class, $assignment]);
        $this->actingAs($this->studentUser(0))->post($submit, ['response' => 'Early'])->assertNotFound();
        $this->actingAs($this->teacher)->put(route('teaching.my.assessments.publish', [$class, $assignment]), ['on' => 1]);

        $this->actingAs($this->studentUser(0))->post($submit, [])->assertSessionHasErrors('file');
        $this->post($submit, ['file' => UploadedFile::fake()->create('one.pdf', 5, 'application/pdf')])->assertSessionHasNoErrors();
        $first = ClassSubmission::firstOrFail()->file_path;
        $this->post($submit, ['file' => UploadedFile::fake()->create('two.pdf', 5, 'application/pdf'), 'response' => 'Second try'])->assertSessionHasNoErrors();
        $work = ClassSubmission::firstOrFail();
        $this->assertSame(['two.pdf', 'Second try'], [$work->file_name, $work->response]);
        $this->assertNotSame($first, $work->file_path);
        $this->get(route('student.classes.assessments.submission', [$class, $assignment]))->assertDownload('two.pdf');
        $this->actingAs($this->studentUser(1))->post($submit, ['response' => 'Not mine'])->assertNotFound();

        $this->actingAs($this->teacher)->get(route('teaching.my.assessments.submissions.file', [$class, $assignment, $work]))->assertDownload('two.pdf');
        $this->travelTo('2026-10-10 12:01:00');
        $this->actingAs($this->studentUser(0))->post($submit, ['response' => 'Late'])->assertSessionHasErrors('file');
        $assignment->update(['allow_late' => true]);
        $this->post($submit, ['response' => 'Late'])->assertSessionHasNoErrors();
        $this->actingAs($this->teacher)->get(route('teaching.my.assessments.show', [$class, $assignment]))->assertOk()->assertSee('Late');
        $this->put(route('teaching.my.assessments.marks', [$class, $assignment]), ['rows' => [$this->place($class, 0) => ['marks' => 8]]])->assertSessionHasNoErrors();
        $this->actingAs($this->studentUser(0))->post($submit, ['response' => 'After marking'])->assertSessionHasErrors('file');
        $this->assertSame('Late', $work->fresh()->response);
    }

    public function test_online_quizzes_are_timed_and_marked_automatically(): void
    {
        $class = $this->teachingClass();
        $quiz = $this->assessment($class, ['type' => 'quiz', 'mode' => 'online', 'title' => 'Quiz One', 'opens_at' => '2026-10-05T10:00', 'due_at' => '2026-10-05T12:00', 'duration_minutes' => 20]);
        $publish = route('teaching.my.assessments.publish', [$class, $quiz]);
        $this->put($publish, ['on' => 1])->assertSessionHasErrors('assessment');
        $questions = route('teaching.my.assessments.questions.store', [$class, $quiz]);
        $this->post($questions, ['question' => 'Two plus two?', 'options' => ['4', '', '', ''], 'answer' => 0, 'marks' => 2])->assertSessionHasErrors('options');
        $this->post($questions, ['question' => 'Two plus two?', 'options' => ['3', '', '4', ''], 'answer' => 2, 'marks' => 2])->assertSessionHasNoErrors();
        $this->post($questions, ['question' => 'Sky color?', 'options' => ['Blue', 'Green', '', ''], 'answer' => 0, 'marks' => 1.5])->assertSessionHasNoErrors();
        $this->assertSame(3.5, $quiz->fresh()->total_marks);
        [$sum, $sky] = $quiz->questions()->get()->all();
        $this->assertSame([['3', '4'], 1], [$sum->options, $sum->answer]);
        $this->put($publish, ['on' => 1])->assertSessionHasNoErrors();

        [$page, $start, $submit] = [route('student.classes.assessments.show', [$class, $quiz]), route('student.classes.assessments.start', [$class, $quiz]), route('student.classes.assessments.submit', [$class, $quiz])];
        $this->actingAs($this->studentUser(0))->post($start)->assertSessionHasErrors('quiz');
        $this->travelTo('2026-10-05 10:05:00');
        $this->get($page)->assertOk()->assertSee('Start Quiz')->assertDontSee('Two plus two?');
        $this->post($submit, ['answers' => []])->assertSessionHasErrors('quiz');
        $this->post($start)->assertSessionHasNoErrors();
        $this->get($page)->assertSee('Two plus two?')->assertDontSee('Correct');
        $this->travelTo('2026-10-05 10:15:00');
        $this->post($start);
        $this->assertSame('10:05', ClassSubmission::firstOrFail()->started_at->format('H:i'));
        $this->post($submit, ['answers' => [$sum->id => 1, $sky->id => 1, 9999 => 0]])->assertSessionHasNoErrors();
        $this->assertSame(2.0, ClassSubmission::firstOrFail()->marks);
        $this->post($submit, ['answers' => [$sky->id => 0]])->assertSessionHasErrors('quiz');
        $this->get($page)->assertSee('You submitted this quiz')->assertDontSee('2 / 3.5');

        $this->actingAs($this->studentUser(1))->post($start);
        $this->travelTo('2026-10-05 10:37:00');
        $this->post($submit, ['answers' => [$sum->id => 1]])->assertSessionHasErrors('quiz');
        $this->get($page)->assertSee('time for this quiz is over');

        $this->actingAs($this->teacher);
        $this->post($questions, ['question' => 'More?', 'options' => ['a', 'b'] + ['', '', '', ''], 'answer' => 0, 'marks' => 1])->assertSessionHasErrors('assessment');
        $this->put(route('teaching.my.assessments.marks', [$class, $quiz]), ['rows' => [$this->place($class, 0) => ['marks' => 0]]]);
        $this->assertSame(2.0, ClassSubmission::orderBy('id')->firstOrFail()->marks);
        $missed = ClassSubmission::latest('id')->firstOrFail();
        $this->delete(route('teaching.my.assessments.submissions.reset', [$class, $quiz, $missed]))->assertSessionHasNoErrors();
        $this->actingAs($this->studentUser(1))->post($start)->assertSessionHasNoErrors();
        $release = route('teaching.my.assessments.release', [$class, $quiz]);
        $this->actingAs($this->teacher)->put($release, ['on' => 1])->assertSessionHasErrors('assessment');
        $this->travelTo('2026-10-05 12:02:00');
        $this->put($release, ['on' => 1])->assertSessionHasNoErrors();
        $this->actingAs($this->studentUser(0))->get($page)->assertSee('2 / 3.5')->assertSee('(Your Answer)');
        $this->actingAs($this->teacher)->get(route('teaching.my.assessments.show', [$class, $quiz]))->assertOk()->assertSee('Reset Attempt');
    }

    public function test_past_classes_keep_their_students_and_repeats_join_the_new_class(): void
    {
        $class = $this->teachingClass();
        $old = StudentSemester::where('registration_id', $this->students[0]->id)->firstOrFail();
        $old->update(['status' => 'repeated', 'ended_on' => '2027-02-01']);
        $this->startSemester($this->students[0], null, '2027-02-01');
        $repeat = TeachingClass::create(['starts_on' => '2027-02-01', 'ends_on' => '2027-06-30'] + $class->only(['session_program_id', 'semester_number', 'course_id', 'teacher_id']));
        StudentSemester::where('registration_id', $this->students[1]->id)->update(['status' => 'promoted', 'ended_on' => '2027-02-01']);

        $service = app(ClassService::class);
        $this->assertSame(2, $service->students($class)->count());
        $this->assertSame([$this->students[0]->id], $service->students($repeat)->pluck('registration_id')->all());
        $this->assertSame([$repeat->id, $class->id], $service->forStudent($this->studentUser(0)->id)->pluck('id')->all());
        $this->students[0]->update(['status' => 'frozen']);
        $this->assertSame(1, $service->students($class)->count());
    }

    public function test_academics_keeps_what_teaching_records_refer_to(): void
    {
        $class = $this->teachingClass($this->a);
        $this->a->studentSemesters()->update(['section_id' => null]);
        $this->actingAs($this->office)->delete(route('student-semesters.sections.destroy', [$this->program, $this->a]))->assertSessionHasErrors('section');
        $this->a->refresh();
        StudentSemester::where('registration_id', $this->students[0]->id)->update(['section_id' => $this->a->id]);
        $semester = StudentSemester::where('registration_id', $this->students[0]->id)->firstOrFail();
        $lecture = ClassLecture::create(['class_id' => $class->id, 'held_on' => '2026-10-01', 'starts_at' => '09:00']);
        ClassAttendance::create(['lecture_id' => $lecture->id, 'course_registration_id' => $this->place($class, 0), 'status' => 'present']);
        $undo = route('student-semesters.undo', [$this->students[0]->id, $semester->id]);
        $this->delete($undo)->assertSessionHasErrors('students');
        $lecture->delete();
        $this->delete($undo)->assertSessionHasNoErrors();
        $this->assertModelMissing($semester);
    }

    public function test_dashboard_attendance_stays_within_its_reader(): void
    {
        $own = $this->teachingClass($this->a);
        $foreign = $this->teachingClass($this->b, teacher: $this->other);
        foreach ([[$own, 0, 'present'], [$foreign, 1, 'absent']] as [$class, $index, $status]) {
            $lecture = ClassLecture::create(['class_id' => $class->id, 'held_on' => '2026-10-01', 'starts_at' => '09:00', 'topic' => 'Topic']);
            ClassAttendance::create(['lecture_id' => $lecture->id, 'course_registration_id' => $this->place($class, $index), 'status' => $status]);
        }
        $read = fn (User $user, string $scope) => app('dashboard.Teaching')->read('attendance', $user->id, ['from' => '2026-10-01', 'to' => '2026-10-31', 'scope' => $scope])['daily'];
        $present = ['2026-10-01' => ['present' => 1, 'late' => 0, 'absent' => 0, 'leave' => 0]];
        $absent = ['2026-10-01' => ['present' => 0, 'late' => 0, 'absent' => 1, 'leave' => 0]];
        $this->assertEquals($present, $read($this->teacher, 'teacher'));
        $this->assertEquals($present, $read($this->studentUser(0), 'student'));
        $this->assertEquals($absent, $read($this->studentUser(1), 'student'));
        $this->assertEquals([], $read(User::factory()->create(), 'student'));
        $this->assertEquals(['present' => 1, 'late' => 0, 'absent' => 1, 'leave' => 0], $read($this->office, 'all')['2026-10-01']);
    }
}

<?php

namespace Modules\Academics\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Contracts\StudentProgress;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\Section;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SemesterEnrollmentTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $program;

    private ProgramEnrollment $first;

    private ProgramEnrollment $second;

    /** @var array<string, Course> */
    private array $courses;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['student-semesters', 'student-registration'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        $this->program = SessionProgram::orderBy('id')->firstOrFail();
        $this->program->program->update(['duration' => 3, 'duration_unit' => 'semester']);
        $this->program->sessionProgramCourses()->delete();
        foreach (['one' => [1, true], 'optional' => [1, false], 'two' => [2, true]] as $key => [$semester, $mandatory]) {
            $this->courses[$key] = Course::create(['course_code' => "SEM-$key", 'title' => "Course $key"]);
            $this->program->sessionProgramCourses()->create(['course_id' => $this->courses[$key]->id, 'semester_number' => $semester, 'course_category' => 'core', 'is_mandatory' => $mandatory, 'sort_order' => 1]);
        }
        [$this->first, $this->second] = Student::orderBy('id')->take(2)->get()->map(fn ($student) => $this->register($student))->all();
    }

    private function register(Student $student, string $status = 'active'): ProgramEnrollment
    {
        return ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $this->program->id, 'college_roll_number' => 'SEM-'.$student->id, 'enrollment_date' => '2026-01-01', 'status' => $status]);
    }

    private function current(ProgramEnrollment $registration): ?StudentSemester
    {
        return StudentSemester::current()->where('registration_id', $registration->id)->first();
    }

    private function act(string $action, array $registrations, array $data = [], ?array $selected = null)
    {
        $selected ??= collect($registrations)->mapWithKeys(fn ($registration) => [$registration->id => $this->current($registration)?->id ?? 0])->all();

        return $this->post(route('student-semesters.apply', $this->program), $data + ['action' => $action, 'students' => $selected, 'date' => '2026-09-01']);
    }

    private function start(array $registrations, array $data = [])
    {
        return $this->act('start', $registrations, $data + ['semester_number' => 1, 'date' => '2026-02-01']);
    }

    private function codes(StudentSemester $semester): array
    {
        return $semester->courses()->registered()->with('course')->get()->pluck('course.course_code')->all();
    }

    public function test_students_start_and_are_promoted_with_history(): void
    {
        $this->get(route('student-semesters.index'))->assertOk()->assertSee('Not Started: 2');
        $this->start([$this->first, $this->second])->assertSessionHasNoErrors()->assertSessionHas('success', '2 students started in semester 1.');
        $semester = $this->current($this->first);
        $this->assertSame(['SEM-one'], $this->codes($semester));
        $this->start([$this->first])->assertSessionHasErrors('students');

        $before = [$this->first->id => $semester->id];
        $this->act('promote', [$this->first], ['date' => '2026-01-01'])->assertSessionHasErrors('date');
        $this->act('promote', [], [], $before)->assertSessionHas('success', '1 student promoted.');
        // Sending the same form again must not promote twice.
        $this->act('promote', [], [], $before)->assertSessionHasErrors('students');
        $now = $this->current($this->first);
        $this->assertSame([2, ['SEM-two']], [$now->semester_number, $this->codes($now)]);
        $this->assertSame(['promoted', '2026-09-01'], [$semester->fresh()->status, $semester->fresh()->ended_on->toDateString()]);
        $this->assertSame(1, $this->current($this->second)->semester_number);

        $this->act('promote', [$this->first]);
        $this->act('promote', [$this->first])->assertSessionHas('success', '1 student completed the final semester.');
        $this->assertNull($this->current($this->first));
        $this->assertSame(['promoted', 'promoted', 'completed'], StudentSemester::where('registration_id', $this->first->id)->orderBy('id')->pluck('status')->all());
        $this->get(route('student-semesters.show', $this->program))->assertOk()->assertSee('Final Semester Completed')->assertSee('Semester 1');
        $this->get(route('student-semesters.show', [$this->program, 'semester' => 1]))->assertOk()->assertDontSee('SEM-'.$this->first->student_id)->assertSee('SEM-'.$this->second->student_id);
        $this->get(route('student-semesters.index'))->assertOk()->assertSee('Semester 1: 1')->assertDontSee('Not Started');
    }

    public function test_existing_students_can_start_in_a_later_semester(): void
    {
        $this->start([$this->first], ['semester_number' => 4])->assertSessionHasErrors('semester_number');
        $this->start([$this->first], ['semester_number' => 2])->assertSessionHasNoErrors();
        $this->assertSame(2, app(StudentProgress::class)->current([$this->first->id, $this->second->id])[$this->first->id]->number);
        $this->assertFalse(app(StudentProgress::class)->hasSemesters($this->second->id));
    }

    public function test_repeating_keeps_the_first_attempt_and_undo_reverses_the_last_change(): void
    {
        $this->start([$this->first]);
        $attempt = $this->current($this->first);
        $this->act('repeat', [$this->first])->assertSessionHasNoErrors();
        $again = $this->current($this->first);
        $this->assertSame(['repeated', 1, true], [$attempt->fresh()->status, $again->semester_number, $again->courses()->first()->is_repeat]);
        $this->get(route('student-semesters.student', $this->first->id))->assertOk()->assertSee('To Be Repeated')->assertSee('Undo Last Change');

        $this->delete(route('student-semesters.undo', [$this->first->id, $attempt->id]))->assertSessionHasErrors('students');
        $this->delete(route('student-semesters.undo', [$this->first->id, $again->id]))->assertSessionHas('success');
        $this->assertTrue($this->current($this->first)->is($attempt));
        $this->assertNull($attempt->fresh()->ended_on);
        $this->delete(route('student-semesters.undo', [$this->first->id, $attempt->id]));
        $this->assertSame(0, StudentSemester::count());
        $this->assertDatabaseCount('course_registrations', 0);
    }

    public function test_courses_can_be_added_and_dropped_without_the_study_plan_changing_history(): void
    {
        $this->start([$this->first, $this->second]);
        $this->act('courses', [$this->first, $this->second], ['course_id' => $this->courses['optional']->id])->assertSessionHas('success', '2 course registrations added.');
        $semester = $this->current($this->first);
        $item = $semester->courses()->where('course_id', $this->courses['one']->id)->firstOrFail();
        $foreign = $this->current($this->second)->courses()->firstOrFail();
        $this->delete(route('student-semesters.courses.destroy', [$this->first->id, $foreign->id]))->assertSessionHasErrors('course_id');
        $this->delete(route('student-semesters.courses.destroy', [$this->first->id, $item->id]))->assertSessionHas('success');
        $this->assertSame(['SEM-optional'], $this->codes($semester));

        // A dropped course returns only when it is chosen by name.
        $this->act('courses', [$this->first])->assertSessionHas('success', '0 course registrations added.');
        $url = route('student-semesters.courses.store', $this->first->id);
        $data = ['semester_id' => $semester->id, 'course_id' => $this->courses['one']->id];
        $this->post($url, $data)->assertSessionHas('success');
        $this->post($url, $data)->assertSessionHas('error');
        $extra = Course::create(['course_code' => 'SEM-extra', 'title' => 'Extra']);
        $this->post($url, ['course_id' => $extra->id] + $data)->assertSessionHas('success');
        $this->post($url, ['course_id' => Course::create(['course_code' => 'SEM-off', 'title' => 'Off', 'is_active' => false])->id] + $data)->assertSessionHasErrors('course_id');

        $this->program->sessionProgramCourses()->delete();
        $this->courses['one']->update(['theory_credits' => 1]);
        $this->assertSame(3, $item->fresh()->credit_hours);
        $this->get(route('student-semesters.student', $this->first->id))->assertOk()->assertSee('SEM-one')->assertSee('SEM-extra')->assertSee('Not in Study Plan');
    }

    public function test_sections_have_a_capacity_and_stay_with_the_student(): void
    {
        $this->post(route('student-semesters.sections.store', $this->program), ['name' => 'A', 'capacity' => 1])->assertSessionHasNoErrors();
        $this->post(route('student-semesters.sections.store', $this->program), ['name' => 'A'])->assertSessionHasErrors('name');
        $section = Section::firstOrFail();
        $foreign = Section::create(['session_program_id' => SessionProgram::whereKeyNot($this->program->id)->firstOrFail()->id, 'name' => 'B']);

        $this->start([$this->first, $this->second], ['section_id' => $section->id])->assertSessionHasErrors('section_id');
        $this->assertSame(0, StudentSemester::count());
        $this->start([$this->first], ['section_id' => $section->id])->assertSessionHasNoErrors();
        $this->start([$this->second])->assertSessionHasNoErrors();
        $this->act('section', [$this->second], ['section_id' => $section->id])->assertSessionHasErrors('section_id');
        $this->act('section', [$this->second], ['section_id' => $foreign->id])->assertSessionHasErrors('section_id');
        $this->act('section', [$this->first], ['section_id' => $section->id])->assertSessionHasNoErrors();
        $this->act('promote', [$this->first]);
        $this->assertSame('A', app(StudentProgress::class)->current([$this->first->id])[$this->first->id]->section);

        $url = route('student-semesters.sections.update', [$this->program, $section->id]);
        $this->put($url, ['name' => 'Morning', 'capacity' => 2])->assertSessionHasNoErrors();
        $this->act('section', [$this->second], ['section_id' => $section->id])->assertSessionHasNoErrors();
        $this->put($url, ['name' => 'Morning', 'capacity' => 1])->assertSessionHasErrors('capacity');
        $this->delete(route('student-semesters.sections.destroy', [$this->program, $section->id]))->assertSessionHasErrors('section');
        $this->delete(route('student-semesters.sections.destroy', [$this->program, $foreign->id]))->assertNotFound();
        $this->get(route('student-semesters.show', $this->program))->assertOk()->assertSee('Morning');
    }

    public function test_only_active_registrations_change_and_a_started_registration_stays_in_its_program(): void
    {
        $this->second->update(['status' => 'frozen']);
        $this->start([$this->first, $this->second])->assertSessionHasErrors('students');
        $this->assertSame(0, StudentSemester::count());
        $pending = $this->register(Student::create(['first_name' => 'Pending', 'father_name' => 'Parent', 'cnic' => '31303-1111111-1', 'dob' => '2007-01-01', 'gender' => 'Male', 'status' => 'active']), 'pending');
        $this->start([$pending])->assertSessionHasErrors('students');
        $this->get(route('student-semesters.show', $this->program))->assertOk()->assertDontSee('students['.$pending->id.']', false)->assertDontSee('students['.$this->second->id.']', false);

        $other = SessionProgram::whereKeyNot($this->program->id)->firstOrFail();
        $update = fn (ProgramEnrollment $registration) => $this->put(route('registrations.update', $registration), ['student_id' => $registration->student_id, 'session_program_id' => $other->id, 'college_roll_number' => $registration->college_roll_number, 'registration_date' => '2026-01-01', 'status' => 'active']);
        $this->start([$this->first])->assertSessionHasNoErrors();
        $update($this->first)->assertSessionHasErrors('session_program_id');
        $update($this->second)->assertSessionHasNoErrors();
        $this->assertSame([$this->program->id, $other->id], [$this->first->fresh()->session_program_id, $this->second->fresh()->session_program_id]);
        $this->get(route('registrations.show', $this->first))->assertOk()->assertSee('Semester 1')->assertSee('View Semesters');
    }

    public function test_access_needs_the_menu_and_the_portal_shows_the_semester(): void
    {
        $this->start([$this->first]);
        $this->seed([RoleSeeder::class, RoleMenuSeeder::class]);
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('slug', 'student')->firstOrFail());
        $this->first->student->forceFill(['user_id' => $user->id])->save();
        $this->actingAs($user);
        $this->get(route('student.dashboard'))->assertOk()->assertSee('Semester 1')->assertDontSee('Current semester not recorded');
        $this->get(route('student-semesters.index'))->assertForbidden();
        $this->act('promote', [$this->first])->assertForbidden();
        $this->delete(route('student-semesters.undo', [$this->first->id, $this->current($this->first)->id]))->assertForbidden();
    }
}

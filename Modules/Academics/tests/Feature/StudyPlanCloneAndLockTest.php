<?php

namespace Modules\Academics\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\SessionProgram;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class StudyPlanCloneAndLockTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $source;

    private SessionProgram $target;

    /** @var array<int, Course> */
    private array $courses;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('local');
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'study-plans')->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        [$this->source, $this->target] = SessionProgram::orderBy('id')->take(2)->get();
        $this->source->sessionProgramCourses()->delete();
        $this->target->sessionProgramCourses()->delete();
        $this->courses = array_map(fn ($n) => Course::create(['course_code' => "CL-$n", 'title' => "Course $n"]), [1, 2, 3]);
    }

    private function map(SessionProgram $plan, Course $course, int $order, array $extra = [])
    {
        return $plan->sessionProgramCourses()->create($extra + ['course_id' => $course->id, 'semester_number' => 1, 'course_category' => 'core', 'sort_order' => $order]);
    }

    public function test_clone_copies_courses_and_independent_outline_files(): void
    {
        [$a, $b, $c] = $this->courses;
        Storage::disk('local')->put('study-plan-outlines/a.pdf', 'outline');
        $original = $this->map($this->source, $a, 1, ['course_category' => 'elective', 'is_mandatory' => false, 'remarks' => 'Note', 'outline_attachment' => 'study-plan-outlines/a.pdf', 'outline_attachment_original_name' => 'A.pdf']);
        $this->map($this->source, $b, 2);
        $this->map($this->source, $c, 3);
        $kept = $this->map($this->target, $b, 5, ['semester_number' => 1, 'course_category' => 'general']);
        $c->update(['is_active' => false]);

        $this->get(route('study-plans.show', $this->target))->assertOk()->assertSee('Clone Study Plan');
        $this->post(route('study-plans.clone', $this->target), ['source_id' => $this->source->id, 'with_outlines' => 1])->assertSessionHasNoErrors()
            ->assertSessionHas('success', '1 course copied. 1 already in this plan. 1 left out because the course is inactive or deleted.');

        $copy = $this->target->sessionProgramCourses()->where('course_id', $a->id)->firstOrFail();
        $this->assertSame(['elective', false, 'Note', 'A.pdf', 6], [$copy->course_category, $copy->is_mandatory, $copy->remarks, $copy->outline_attachment_original_name, $copy->sort_order]);
        $this->assertNotSame($original->outline_attachment, $copy->outline_attachment);
        $this->assertSame('general', $kept->fresh()->course_category);
        $this->assertSame(3, $this->source->totalMappedCourses());

        $this->deleteJson(route('study-plans.courses.destroy', [$this->target, $copy->id]))->assertOk();
        Storage::disk('local')->assertMissing($copy->outline_attachment);
        Storage::disk('local')->assertExists($original->outline_attachment);
    }

    public function test_clone_rejects_bad_sources_and_leaves_nothing_behind(): void
    {
        $url = route('study-plans.clone', $this->target);
        $this->post($url, ['source_id' => $this->source->id])->assertSessionHasErrors('source_id');
        $this->post($url, ['source_id' => $this->target->id])->assertSessionHasErrors('source_id');
        $this->post($url, ['source_id' => 999999])->assertSessionHasErrors('source_id');

        Storage::disk('local')->put('study-plan-outlines/a.pdf', 'outline');
        $this->map($this->source, $this->courses[0], 1, ['outline_attachment' => 'study-plan-outlines/a.pdf']);
        $this->map($this->source, $this->courses[1], 1, ['semester_number' => 200]);
        $this->post($url, ['source_id' => $this->source->id, 'with_outlines' => 1])->assertSessionHasErrors('source_id');
        $this->assertSame(0, $this->target->totalMappedCourses());
        $this->assertSame(['study-plan-outlines/a.pdf'], Storage::disk('local')->allFiles('study-plan-outlines'));
    }

    public function test_locked_plan_rejects_course_changes_until_unlocked(): void
    {
        $lock = route('study-plans.lock', $this->target);
        $this->post($lock)->assertSessionHasErrors('plan');
        $item = $this->map($this->target, $this->courses[0], 1);
        $this->map($this->source, $this->courses[1], 1);
        $this->post($lock)->assertSessionHas('success');
        $this->assertSame(auth()->id(), $this->target->fresh()->plan_locked_by);

        $this->postJson(route('study-plans.courses.store', $this->target), ['course_id' => $this->courses[1]->id, 'semester_number' => 1])->assertJsonValidationErrors('plan');
        $this->putJson(route('study-plans.courses.update', [$this->target, $item->id]), ['course_category' => 'general', 'is_mandatory' => false])->assertJsonValidationErrors('plan');
        $this->putJson(route('study-plans.order', $this->target), ['items' => [['id' => $item->id, 'semester' => 2]]])->assertJsonValidationErrors('plan');
        $this->deleteJson(route('study-plans.courses.destroy', [$this->target, $item->id]))->assertJsonValidationErrors('plan');
        $this->post(route('study-plans.clone', $this->target), ['source_id' => $this->source->id])->assertSessionHasErrors('plan');
        $this->assertSame([1, 1, 'core'], [$this->target->totalMappedCourses(), $item->fresh()->semester_number, $item->fresh()->course_category]);

        // Outlines are course material, not part of the locked structure.
        $this->postJson(route('study-plans.outlines.upload', [$this->target, $item->id]), ['outline' => UploadedFile::fake()->create('o.pdf', 5, 'application/pdf')])->assertOk()->assertJsonPath('locked', true);
        $this->get(route('study-plans.show', $this->target))->assertOk()->assertSee('Unlock Study Plan')->assertDontSee('Copy Courses From');
        $this->get(route('study-plans.index'))->assertOk()->assertSee('aria-label="Locked"', false);

        // A locked plan can still be copied into another plan.
        $this->post(route('study-plans.clone', $this->source), ['source_id' => $this->target->id])->assertSessionHasNoErrors();

        $this->delete($lock)->assertSessionHas('success');
        $this->deleteJson(route('study-plans.courses.destroy', [$this->target, $item->id]))->assertOk()->assertJsonPath('locked', false);
    }

    public function test_clone_and_lock_need_study_plan_access(): void
    {
        $this->actingAs(User::factory()->create());
        $this->post(route('study-plans.clone', $this->target), ['source_id' => $this->source->id])->assertForbidden();
        $this->post(route('study-plans.lock', $this->target))->assertForbidden();
        $this->delete(route('study-plans.unlock', $this->target))->assertForbidden();
    }
}

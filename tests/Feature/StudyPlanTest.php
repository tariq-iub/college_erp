<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\{DemoSeeder,MenuSeeder};
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\{Course,SessionProgram};
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class StudyPlanTest extends TestCase {
    use RefreshDatabase;
    public function test_affiliated_program_directory_shows_program_session_and_university(): void {
        $plan=$this->setupPlan();
        $plan->load(['program','academicSession','university']);
        $this->get(route('session-programs.index',['search'=>$plan->program->title]))->assertOk()
            ->assertSee('Affiliated Programs Directory')
            ->assertSee(route('academics.programs.edit',$plan->program_id))
            ->assertSee($plan->academicSession->code.' | '.$plan->academicSession->name)
            ->assertSee($plan->university->name);
        $this->get(route('study-plans.index',['search'=>$plan->program->title]))->assertOk()
            ->assertSeeInOrder(['>Apply</button>', '>Clear</a>'], false)
            ->assertSee(route('academics.programs.edit',$plan->program_id))
            ->assertSee($plan->academicSession->code.' | '.$plan->academicSession->name)
            ->assertSee($plan->university->website ?: $plan->university->address);
    }
    private function setupPlan(): SessionProgram {
        $this->seed(DemoSeeder::class); $this->seed(MenuSeeder::class);
        $role=Role::firstOrCreate(['slug'=>config('rbac.super_admin_slug')],['name'=>'Super Admin','is_active'=>true]);
        $user=User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
        return SessionProgram::firstOrFail();
    }
    public function test_course_crud_credits_and_prerequisite_validation(): void {
        $this->setupPlan();
        $data=['course_code'=>'TEST-CS-101','title'=>'Introduction','theory_credits'=>2,'lab_credits'=>1,'is_active'=>1];
        $this->post(route('courses.store'),$data)->assertSessionHasNoErrors();
        $course=Course::where('course_code','TEST-CS-101')->firstOrFail(); $this->assertSame(3,$course->credit_hours); $this->assertSame('3 (2+1)',$course->formatted_credits);
        $this->get(route('courses.create'))->assertOk(); $this->get(route('courses.show',$course))->assertOk()->assertSee('3 (2+1)'); $this->get(route('courses.edit',$course))->assertOk();
        $this->get(route('courses.index',['search'=>'TEST-CS-101']))->assertOk()->assertSee('Introduction');
        $this->put(route('courses.update',$course),$data+['prerequisite_course_id'=>$course->id])->assertSessionHasErrors('prerequisite_course_id');
        $this->post(route('courses.store'),array_replace($data,['course_code'=>'TEST-CS-102','theory_credits'=>255,'lab_credits'=>1]))->assertSessionHasErrors('theory_credits');
        $this->delete(route('courses.destroy',$course))->assertRedirect(); $this->assertSoftDeleted('courses',['id'=>$course->id]);
        $this->get(route('courses.index',['show_deleted'=>1,'search'=>'TEST-CS-101']))->assertOk()->assertSee('Restore Course')->assertSee('Deleted');
        $this->post(route('courses.restore',$course->id))->assertRedirect(); $this->assertNotSoftDeleted('courses',['id'=>$course->id]);
    }
    public function test_plan_assign_reorder_outline_and_delete_are_scoped_and_validated(): void {
        Storage::fake('local'); $plan=$this->setupPlan();
        $a=Course::create(['course_code'=>'TEST-CS-101','title'=>'First','theory_credits'=>2,'lab_credits'=>1,'is_active'=>true]);
        $b=Course::create(['course_code'=>'TEST-CS-102','title'=>'Second','theory_credits'=>3,'lab_credits'=>0,'is_active'=>true]);
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$a->id,'semester_number'=>1])->assertOk();
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$a->id,'semester_number'=>1])->assertUnprocessable();
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$b->id,'semester_number'=>1])->assertOk();
        $this->get(route('study-plans.show',$plan))->assertOk()->assertSee('Available Courses')->assertSee('Semester Workspace')->assertSee('study-plan-builder.js');
        $items=$plan->sessionProgramCourses()->get(); $first=$items->firstWhere('course_id',$a->id); $second=$items->firstWhere('course_id',$b->id);
        $this->putJson(route('study-plans.order',$plan),['items'=>[['id'=>$second->id,'semester'=>2],['id'=>$first->id,'semester'=>1]]])->assertOk();
        $this->assertSame(2,$second->fresh()->semester_number);
        $this->putJson(route('study-plans.order',$plan),['items'=>[['id'=>$second->id,'semester'=>2]]])->assertUnprocessable();
        $this->putJson(route('study-plans.courses.update',[$plan,$first->id]),['course_category'=>'elective','is_mandatory'=>false,'remarks'=>'Optional'])->assertOk();
        $this->postJson(route('study-plans.outlines.upload',[$plan,$first->id]),['outline'=>UploadedFile::fake()->create('outline.pdf',20,'application/pdf')])->assertOk();
        $path=$first->fresh()->outline_attachment; Storage::disk('local')->assertExists($path);
        $this->get(route('study-plans.outlines.show',[$plan,$first->id]))->assertOk();
        $this->postJson(route('study-plans.outlines.upload',[$plan,$first->id]),['outline'=>UploadedFile::fake()->image('replacement.png')])->assertOk();
        $replacement=$first->fresh()->outline_attachment; Storage::disk('local')->assertMissing($path); Storage::disk('local')->assertExists($replacement);
        $this->postJson(route('study-plans.outlines.upload',[$plan,$first->id]),['outline'=>UploadedFile::fake()->create('bad.txt',10,'text/plain')])->assertUnprocessable();
        $other=SessionProgram::whereKeyNot($plan->id)->firstOrFail();
        $this->get(route('study-plans.outlines.show',[$other,$first->id]))->assertNotFound();
        $this->deleteJson(route('study-plans.outlines.destroy',[$plan,$first->id]))->assertOk(); Storage::disk('local')->assertMissing($replacement);
        $this->postJson(route('study-plans.outlines.upload',[$plan,$first->id]),['outline'=>UploadedFile::fake()->create('again.pdf',10,'application/pdf')])->assertOk();
        $finalPath=$first->fresh()->outline_attachment;
        $this->deleteJson(route('study-plans.courses.destroy',[$plan,$first->id]))->assertOk(); Storage::disk('local')->assertMissing($finalPath);
        $this->assertSame(1,$plan->totalMappedCourses()); $this->assertSame(3,$plan->totalCreditHours());
        $this->get(route('study-plans.index'))->assertOk()->assertSee('Study Plan Directory');
    }
    public function test_study_plan_routes_require_menu_access_and_inactive_courses_are_rejected(): void {
        $plan=$this->setupPlan();
        $course=Course::create(['course_code'=>'INACTIVE','title'=>'Inactive Course','is_active'=>false]);
        $active=Course::create(['course_code'=>'ACTIVE','title'=>'Active Course']);
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$course->id,'semester_number'=>1])->assertUnprocessable();
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$active->id,'semester_number'=>255])->assertUnprocessable();
        $this->actingAs(User::factory()->create())->get(route('study-plans.show',$plan))->assertForbidden();
    }
    public function test_permanent_session_deletion_cleans_up_outline_files(): void {
        Storage::fake('local'); $plan=$this->setupPlan();
        $course=Course::create(['course_code'=>'CLEANUP','title'=>'Cleanup Course']);
        $this->postJson(route('study-plans.courses.store',$plan),['course_id'=>$course->id,'semester_number'=>1])->assertOk();
        $mapping=$plan->sessionProgramCourses()->firstOrFail();
        $this->postJson(route('study-plans.outlines.upload',[$plan,$mapping->id]),['outline'=>UploadedFile::fake()->create('outline.pdf',10,'application/pdf')])->assertOk();
        $path=$mapping->fresh()->outline_attachment; $plan->delete();
        $session=$plan->academicSession; $session->delete();
        $this->delete(route('sessions.force-delete',$session->id))->assertRedirect();
        Storage::disk('local')->assertMissing($path);
    }
}

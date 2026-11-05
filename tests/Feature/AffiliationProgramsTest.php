<?php
namespace Tests\Feature;
use App\Models\User;
use Database\Seeders\AffiliationProgramsMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AffiliationPrograms\Models\Affiliation;
use Modules\AffiliationPrograms\Models\Program;
use Modules\AffiliationPrograms\Models\TemplateVersion;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Institution\Models\Institution;
use Tests\TestCase;

class AffiliationProgramsTest extends TestCase {
 use RefreshDatabase;
 private function manager(): User {
  $this->seed(AffiliationProgramsMenuSeeder::class); $u=User::factory()->create();
  $r=Role::create(['name'=>'Program manager','slug'=>'program-manager','is_active'=>true]);
  $r->menus()->attach(Menu::where('slug','affiliation-programs')->firstOrFail()); $u->roles()->attach($r); return $u;
 }
 private function data(): array { return ['title'=>'Curriculum 2026','duration_months'=>48,'term_count'=>1,'credit_hours'=>3,'requirements'=>'Admission criteria']; }
 public function test_access_requires_menu_permission(): void {
  $this->get(route('affiliation-programs.index'))->assertRedirect(route('login'));
  $this->actingAs(User::factory()->create())->get(route('affiliation-programs.index'))->assertForbidden();
 }
 public function test_create_publish_and_preserve_versions(): void {
  $this->actingAs($this->manager()); $i=Institution::create(['name'=>'College','code'=>'COL','is_active'=>true]);
  $this->post(route('affiliation-programs.affiliations.store'),['institution_id'=>$i->id,'university_name'=>'University','code'=>'UNI'])->assertRedirect();
  $a=Affiliation::firstOrFail();
  $this->post(route('affiliation-programs.programs.store'),['affiliation_id'=>$a->id,'code'=>'CS','name'=>'Computer Science'])->assertRedirect(); $p=Program::firstOrFail();
  $this->get(route('affiliation-programs.index'))->assertOk()->assertSee('Computer Science');
  $this->post(route('affiliation-programs.versions.store'),['program_id'=>$p->id]+$this->data())->assertRedirect(); $v=$p->versions()->firstOrFail(); $this->assertSame(1,$v->version);
  $this->get(route('affiliation-programs.versions.edit',$v))->assertOk();
  $this->put(route('affiliation-programs.versions.update',$v),array_merge($this->data(),['title'=>'Revised draft']))->assertRedirect();
  $this->put(route('affiliation-programs.curriculum.update',$v), ['curriculum_complete'=>1,'semesters'=>[['number'=>1,'name'=>'Semester 1','courses'=>[['code'=>'CS101','title'=>'Computing','credit_hours'=>3,'type'=>'theory','pass_percentage'=>50,'assessments'=>[['name'=>'Final','max_marks'=>100]]]]]],'grade_bands'=>[['grade'=>'F','min_percentage'=>0,'grade_points'=>0,'is_passing'=>0],['grade'=>'P','min_percentage'=>50,'grade_points'=>2,'is_passing'=>1]]])->assertRedirect();
  $this->post(route('affiliation-programs.versions.publish',$v))->assertRedirect();
  $this->post(route('affiliation-programs.versions.publish',$v))->assertRedirect();
  $this->put(route('affiliation-programs.versions.update',$v),$this->data())->assertForbidden();
  $this->get(route('affiliation-programs.versions.edit',$v))->assertForbidden();
  $this->post(route('affiliation-programs.versions.store'),['program_id'=>$p->id]+$this->data())->assertRedirect();
  $this->assertDatabaseHas('program_template_versions',['id'=>$v->id,'title'=>'Revised draft','version'=>1]);
  $this->assertDatabaseHas('program_template_versions',['affiliation_program_id'=>$p->id,'version'=>2,'published_at'=>null]);
  $this->assertDatabaseCount('activity_log',7);
  $this->expectException(\LogicException::class); $v->refresh()->update(['title'=>'Illegal']);
 }
 public function test_rejects_invalid_relationships_and_fields(): void {
  $this->actingAs($this->manager());
  $this->post(route('affiliation-programs.affiliations.store'),['institution_id'=>9999,'university_name'=>'X','code'=>'X'])->assertSessionHasErrors('institution_id');
  $this->post(route('affiliation-programs.versions.store'),['program_id'=>9999,'title'=>'','duration_months'=>0,'term_count'=>0,'credit_hours'=>0])->assertSessionHasErrors(['program_id','title','duration_months','term_count','credit_hours']);
  $this->assertDatabaseCount('program_template_versions',0);
 }
 public function test_menu_seeder_is_idempotent_without_grants(): void {
  $this->seed(AffiliationProgramsMenuSeeder::class); $this->seed(AffiliationProgramsMenuSeeder::class);
  $this->assertSame(1,Menu::where('slug','affiliation-programs')->count()); $this->assertDatabaseCount('menu_role',0);
 }
}



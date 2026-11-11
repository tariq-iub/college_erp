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

class CurriculumTest extends TestCase {
 use RefreshDatabase;
 private function setupVersion(): TemplateVersion {
  $this->seed(AffiliationProgramsMenuSeeder::class); $user=User::factory()->create(); $role=Role::create(['name'=>'Curriculum','slug'=>'curriculum','is_active'=>true]);
  $role->menus()->attach(Menu::where('slug','affiliation-programs')->firstOrFail()); $user->roles()->attach($role); $this->actingAs($user);
  $i=Institution::create(['name'=>'College','code'=>'COL','is_active'=>true]); $a=Affiliation::create(['institution_id'=>$i->id,'university_name'=>'University','code'=>'U','is_active'=>true]);
  $p=Program::create(['affiliation_id'=>$a->id,'name'=>'Program','code'=>'P','is_active'=>true]);
  $v=new TemplateVersion(['title'=>'Template','duration_months'=>12,'term_count'=>1,'credit_hours'=>3]); $v->version=1; $p->versions()->save($v); return $v;
 }
 private function curriculum(): array { return ['curriculum_complete'=>1, 'semesters'=>[['number'=>1,'name'=>'First semester','courses'=>[['code'=>'CS101','title'=>'Computing','credit_hours'=>'3.00','type'=>'combined','pass_percentage'=>'50.00','assessments'=>[['name'=>'Midterm','max_marks'=>'40.00','pass_marks'=>null],['name'=>'Final','max_marks'=>'60.00','pass_marks'=>'24.00']]]]]], 'grade_bands'=>[['grade'=>'F','min_percentage'=>'0','grade_points'=>'0','is_passing'=>'0'],['grade'=>'A','min_percentage'=>'80','grade_points'=>'4','is_passing'=>'1']]]; }
 public function test_curriculum_is_validated_published_and_immutable(): void {
  $v=$this->setupVersion();
  $this->post(route('affiliation-programs.versions.publish',$v))->assertSessionHasErrors('curriculum');
  $this->get(route('affiliation-programs.curriculum.show',$v))->assertOk()->assertSee('Add Semester');
  $this->put(route('affiliation-programs.curriculum.update',$v),$this->curriculum())->assertRedirect();
  $this->assertDatabaseHas('curriculum_courses',['code'=>'CS101','title'=>'Computing']); $this->assertDatabaseCount('curriculum_assessments',2);
  $this->post(route('affiliation-programs.versions.publish',$v))->assertRedirect();
  $this->get(route('affiliation-programs.curriculum.show',$v))->assertOk()->assertSee('Published curriculum')->assertSee('Midterm');
  $this->put(route('affiliation-programs.curriculum.update',$v),$this->curriculum())->assertForbidden();
  $this->assertDatabaseHas('activity_log',['event'=>'program_curriculum_updated','subject_id'=>$v->id]);
 }
 public function test_invalid_curriculum_does_not_replace_existing_data(): void {
  $v=$this->setupVersion(); $data=$this->curriculum(); $this->put(route('affiliation-programs.curriculum.update',$v),$data)->assertRedirect();
  $data['semesters'][0]['courses'][0]['assessments'][0]['pass_marks']=41;
  $data['grade_bands'][1]['grade']='F';
  $this->put(route('affiliation-programs.curriculum.update',$v),$data)->assertSessionHasErrors(['semesters.0.courses.0.assessments.0.pass_marks','grade_bands.1.grade']);
  $truncated=$this->curriculum(); unset($truncated['curriculum_complete']);
  $this->put(route('affiliation-programs.curriculum.update',$v),$truncated)->assertSessionHasErrors('curriculum_complete');
  $this->assertDatabaseHas('curriculum_assessments',['name'=>'Midterm','pass_marks'=>null]);
 }
 public function test_credit_mismatch_and_missing_zero_grade_prevent_publication(): void {
  $v=$this->setupVersion(); $data=$this->curriculum(); $data['semesters'][0]['courses'][0]['credit_hours']=2;
  $this->put(route('affiliation-programs.curriculum.update',$v),$data)->assertRedirect();
  $this->post(route('affiliation-programs.versions.publish',$v))->assertSessionHasErrors('curriculum');
  $data['semesters'][0]['courses'][0]['credit_hours']=3; $data['grade_bands'][0]['min_percentage']=1;
  $this->put(route('affiliation-programs.curriculum.update',$v),$data)->assertRedirect();
  $this->post(route('affiliation-programs.versions.publish',$v))->assertSessionHasErrors('curriculum');
  $this->assertNull($v->fresh()->published_at);
 }
 public function test_unauthorized_cannot_edit_curriculum(): void {
  $v=$this->setupVersion(); $this->actingAs(User::factory()->create());
  $this->get(route('affiliation-programs.curriculum.show',$v))->assertForbidden();
  $this->put(route('affiliation-programs.curriculum.update',$v),$this->curriculum())->assertForbidden();
 }
}



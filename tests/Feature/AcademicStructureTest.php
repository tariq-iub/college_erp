<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademicStructureMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\AcademicStructure\Models\AcademicCohort;
use Modules\AcademicStructure\Models\AcademicYear;
use Modules\AffiliationPrograms\Models\Affiliation;
use Modules\AffiliationPrograms\Models\Program;
use Modules\AffiliationPrograms\Models\TemplateVersion;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Institution\Models\Institution;
use Tests\TestCase;

class AcademicStructureTest extends TestCase
{
 use RefreshDatabase;
 private function manager(): void {
  $this->seed(AcademicStructureMenuSeeder::class); $user=User::factory()->create();
  $role=Role::create(['name'=>'Academic manager','slug'=>'academic-manager','is_active'=>true]);
  $role->menus()->attach(Menu::where('slug','academic-structure')->firstOrFail()); $user->roles()->attach($role); $this->actingAs($user);
 }
 private function template(Institution $i, bool $published=true, bool $complete=true): TemplateVersion {
  $a=Affiliation::create(['institution_id'=>$i->id,'university_name'=>'University','code'=>'U','is_active'=>true]);
  $p=Program::create(['affiliation_id'=>$a->id,'name'=>'Program','code'=>'P','is_active'=>true]);
  $v=new TemplateVersion(['title'=>'Template','duration_months'=>12,'term_count'=>1,'credit_hours'=>3]); $v->version=1; $p->versions()->save($v);
  if ($complete) { $s=$v->semesters()->create(['number'=>1,'name'=>'First']); $course=$s->courses()->create(['code'=>'CS101','title'=>'Computing','credit_hours'=>3,'type'=>'theory','pass_percentage'=>50]); $course->assessments()->create(['name'=>'Final','max_marks'=>100]); $v->gradeBands()->create(['grade'=>'F','min_percentage'=>0,'grade_points'=>0,'is_passing'=>false]); }
  if ($published) { $v->published_at=now(); $v->save(); } return $v;
 }
 private function institution(string $code='COL'): Institution { return Institution::create(['name'=>'College '.$code,'code'=>$code,'is_active'=>true]); }
 private function year(Institution $i, string $name='2026'): AcademicYear { return AcademicYear::create(['institution_id'=>$i->id,'name'=>$name,'starts_on'=>'2026-01-01','ends_on'=>'2026-12-31']); }
 private function cohort(AcademicYear $y,TemplateVersion $v): AcademicCohort { return AcademicCohort::create(['academic_year_id'=>$y->id,'template_version_id'=>$v->id,'code'=>'C1','name'=>'Cohort']); }
 public function test_authorization_requires_menu_access(): void {
  $this->get(route('academic-structure.index'))->assertRedirect(route('login'));
  $this->actingAs(User::factory()->create())->get(route('academic-structure.index'))->assertForbidden();
  $this->post(route('academic-structure.years.store'),[])->assertForbidden();
 }
 public function test_create_year_cohort_and_schedule_with_audits(): void {
  $this->manager(); $i=$this->institution(); $v=$this->template($i);
  $this->post(route('academic-structure.years.store'),['institution_id'=>$i->id,'name'=>'2026','starts_on'=>'2026-01-01','ends_on'=>'2026-12-31'])->assertRedirect();
  $y=AcademicYear::firstOrFail();
  $this->get(route('academic-structure.index'))->assertOk()->assertSee('Template');
  $this->post(route('academic-structure.cohorts.store'),['academic_year_id'=>$y->id,'template_version_id'=>$v->id,'code'=>'C1','name'=>'Cohort'])->assertRedirect();
  $c=AcademicCohort::firstOrFail(); $s=$v->semesters()->firstOrFail();
  $this->post(route('academic-structure.semesters.store',$c),['academic_year_id'=>$y->id,'curriculum_semester_id'=>$s->id,'starts_on'=>'2026-02-01','ends_on'=>'2026-06-30'])->assertRedirect();
  $this->get(route('academic-structure.cohorts.show',$c))->assertOk()->assertSee('CS101');
  $this->assertDatabaseHas('academic_semester_schedules',['academic_cohort_id'=>$c->id,'curriculum_semester_id'=>$s->id]);
  $schedule=$c->schedules()->firstOrFail();
  $this->put(route('academic-structure.semesters.update',[$c,$schedule]),['academic_year_id'=>$y->id,'starts_on'=>'2026-03-01','ends_on'=>'2026-07-01'])->assertRedirect();
  $this->assertSame('2026-03-01',$schedule->fresh()->starts_on->format('Y-m-d'));
  $this->put(route('academic-structure.semesters.update',[$c,$schedule]),['academic_year_id'=>$y->id,'starts_on'=>'2025-01-01','ends_on'=>'2026-07-01'])->assertSessionHasErrors('starts_on');
  $this->assertDatabaseHas('activity_log',['event'=>'academic_semester_updated','subject_id'=>$schedule->id]);
  foreach(['academic_year_created','academic_cohort_created','academic_semester_scheduled'] as $event) $this->assertDatabaseHas('activity_log',['event'=>$event]);
 }
 public function test_cohort_rejects_unpublished_incomplete_and_cross_institution_templates(): void {
  $this->manager(); $i=$this->institution(); $y=$this->year($i); $draft=$this->template($i,false);
  $payload=['academic_year_id'=>$y->id,'template_version_id'=>$draft->id,'code'=>'C','name'=>'Cohort'];
  $this->post(route('academic-structure.cohorts.store'),$payload)->assertSessionHasErrors('template_version_id');
  $other=$this->institution('OTHER'); $otherVersion=$this->template($other); $payload['template_version_id']=$otherVersion->id;
  $this->post(route('academic-structure.cohorts.store'),$payload)->assertSessionHasErrors('template_version_id');
  $third=$this->institution('THIRD'); $empty=$this->template($third,true,false); $payload['academic_year_id']=$this->year($third)->id; $payload['template_version_id']=$empty->id;
  $this->post(route('academic-structure.cohorts.store'),$payload)->assertSessionHasErrors('curriculum'); $this->assertDatabaseCount('academic_cohorts',0);
 }
 public function test_schedule_rejects_cross_version_cross_institution_invalid_dates_and_duplicates(): void {
  $this->manager(); $i=$this->institution(); $y=$this->year($i); $v=$this->template($i); $c=$this->cohort($y,$v); $s=$v->semesters()->firstOrFail();
  $other=$this->institution('OTHER'); $oy=$this->year($other); $ov=$this->template($other);
  $payload=['academic_year_id'=>$oy->id,'curriculum_semester_id'=>$s->id,'starts_on'=>'2026-02-01','ends_on'=>'2026-06-30'];
  $this->post(route('academic-structure.semesters.store',$c),$payload)->assertSessionHasErrors('academic_year_id');
  $payload['academic_year_id']=$y->id; $payload['curriculum_semester_id']=$ov->semesters()->firstOrFail()->id;
  $this->post(route('academic-structure.semesters.store',$c),$payload)->assertSessionHasErrors('curriculum_semester_id');
  $payload['curriculum_semester_id']=$s->id; $payload['starts_on']='2025-12-31';
  $this->post(route('academic-structure.semesters.store',$c),$payload)->assertSessionHasErrors('starts_on');
  $payload['starts_on']='2026-02-01'; $this->post(route('academic-structure.semesters.store',$c),$payload)->assertRedirect();
  $this->post(route('academic-structure.semesters.store',$c),$payload)->assertSessionHasErrors('curriculum_semester_id');
  $this->assertDatabaseCount('academic_semester_schedules',1);
 }
 public function test_seeder_is_idempotent_and_does_not_grant_roles(): void {
  $this->seed(AcademicStructureMenuSeeder::class); $this->seed(AcademicStructureMenuSeeder::class);
  $this->assertSame(1,Menu::where('slug','academic-structure')->count()); $this->assertDatabaseCount('menu_role',0);
 }
}

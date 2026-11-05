<?php
namespace Modules\AffiliationPrograms\Services;

use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;
use Modules\AffiliationPrograms\Models\TemplateVersion;

class CurriculumService
{
 public function validateInput(array $input, TemplateVersion $version): array {
  $data=Validator::make($input,[
   'curriculum_complete'=>['required','accepted'],
   'semesters'=>['required','array','min:1','max:100'],
   'semesters.*.number'=>['required','integer','min:1','max:'.$version->term_count,'distinct'],
   'semesters.*.name'=>['required','string','max:100'],
   'semesters.*.courses'=>['required','array','min:1','max:100'],
   'semesters.*.courses.*.code'=>['required','string','max:50','alpha_dash:ascii'],
   'semesters.*.courses.*.title'=>['required','string','max:200'],
   'semesters.*.courses.*.credit_hours'=>['required','numeric','min:0.01','max:999.99','decimal:0,2'],
   'semesters.*.courses.*.type'=>['required','in:theory,practical,combined,other'],
   'semesters.*.courses.*.pass_percentage'=>['required','numeric','min:0','max:100','decimal:0,2'],
   'semesters.*.courses.*.assessments'=>['required','array','min:1','max:30'],
   'semesters.*.courses.*.assessments.*.name'=>['required','string','max:100'],
   'semesters.*.courses.*.assessments.*.max_marks'=>['required','numeric','min:0.01','max:99999.99','decimal:0,2'],
   'semesters.*.courses.*.assessments.*.pass_marks'=>['nullable','numeric','min:0','max:99999.99','decimal:0,2'],
   'grade_bands'=>['required','array','min:1','max:100'],
   'grade_bands.*.grade'=>['required','string','max:20'],
   'grade_bands.*.min_percentage'=>['required','numeric','min:0','max:100','decimal:0,2'],
   'grade_bands.*.grade_points'=>['required','numeric','min:0','max:99.99','decimal:0,2'],
   'grade_bands.*.is_passing'=>['required','boolean'],
  ])->validate();
  $errors=[];
  foreach ($data['semesters'] as $si=>$semester) {
   $codes=[];
   foreach ($semester['courses'] as $ci=>$course) {
    $code=mb_strtolower($course['code']); if (isset($codes[$code])) $errors["semesters.$si.courses.$ci.code"]='Course codes must be unique within a semester.'; $codes[$code]=true;
    $names=[]; foreach ($course['assessments'] as $ai=>$assessment) {
     $name=mb_strtolower($assessment['name']); if (isset($names[$name])) $errors["semesters.$si.courses.$ci.assessments.$ai.name"]='Assessment names must be unique within a course.'; $names[$name]=true;
     if (isset($assessment['pass_marks']) && (float)$assessment['pass_marks']>(float)$assessment['max_marks']) $errors["semesters.$si.courses.$ci.assessments.$ai.pass_marks"]='Pass marks cannot exceed maximum marks.';
    }
   }
  }
  $grades=[]; $thresholds=[]; foreach ($data['grade_bands'] as $i=>$band) {
   $grade=mb_strtolower($band['grade']); $threshold=number_format((float)$band['min_percentage'],2,'.','');
   if(isset($grades[$grade])) $errors["grade_bands.$i.grade"]='Grade labels must be unique.'; $grades[$grade]=true;
   if(isset($thresholds[$threshold])) $errors["grade_bands.$i.min_percentage"]='Grade thresholds must be unique.'; $thresholds[$threshold]=true;
  }
  if ($errors) throw ValidationException::withMessages($errors);
  return $data;
 }
 public function assertPublishable(TemplateVersion $v): void {
  $v->load(['semesters.courses.assessments','gradeBands']);
  $numbers=$v->semesters->pluck('number')->sort()->values()->all();
  if ($numbers !== range(1,(int)$v->term_count)) throw ValidationException::withMessages(['curriculum'=>'Add every semester from 1 through the template term count before publishing.']);
  $credits=0;
  foreach($v->semesters as $semester) {
   if($semester->courses->isEmpty()) throw ValidationException::withMessages(['curriculum'=>'Every semester needs at least one course.']);
   foreach($semester->courses as $course) {
    $credits+=(int)round((float)$course->credit_hours*100);
    if($course->assessments->isEmpty()) throw ValidationException::withMessages(['curriculum'=>'Every course needs at least one assessment component.']);
   }
  }
  if ($credits !== (int)$v->credit_hours*100) throw ValidationException::withMessages(['curriculum'=>'Course credit hours must equal the template total.']);
  if (!$v->gradeBands->contains(fn($b)=>(float)$b->min_percentage===0.0)) throw ValidationException::withMessages(['curriculum'=>'A grade band starting at 0% is required.']);
 }
 public function replace(TemplateVersion $v, array $data): void {
  foreach ($v->semesters()->with('courses')->get() as $semester) { foreach ($semester->courses as $course) { $course->assessments()->delete(); } $semester->courses()->delete(); }
  $v->semesters()->delete(); $v->gradeBands()->delete();
  foreach($data['semesters'] as $semester) { $courses=$semester['courses']; unset($semester['courses']); $s=$v->semesters()->create($semester); foreach($courses as $course) { $assessments=$course['assessments']; unset($course['assessments']); $c=$s->courses()->create($course); $c->assessments()->createMany($assessments); } }
  $v->gradeBands()->createMany($data['grade_bands']);
 }
}


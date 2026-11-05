<?php
namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\AffiliationPrograms\Models\TemplateVersion;
use Modules\AffiliationPrograms\Services\CurriculumService;
use Modules\IdentityAccess\Services\AuditService;

class CurriculumController extends Controller {
 public function show(TemplateVersion $version) {
  $version->load(['program.affiliation.institution','semesters.courses.assessments','gradeBands']);
  return view('affiliation-programs::curriculum',compact('version'));
 }
 public function update(Request $request, TemplateVersion $version, CurriculumService $service, AuditService $audit) {
  DB::transaction(function () use ($request,$version,$service,$audit) {
   $v=TemplateVersion::whereKey($version->id)->lockForUpdate()->firstOrFail();
   abort_if($v->published_at,403,'Published curricula cannot be changed.');
   $data=$service->validateInput($request->all(),$v);
   $v->load(['semesters.courses.assessments','gradeBands']);
   $old=['semesters'=>$v->semesters->toArray(),'grade_bands'=>$v->gradeBands->toArray()];
   $service->replace($v,$data);
   $audit->log('program_curriculum_updated','Program curriculum updated.',$v,['old'=>$old,'new'=>$data]);
  });
  return redirect()->route('affiliation-programs.curriculum.show',$version)->with('success','Curriculum saved.');
 }
}

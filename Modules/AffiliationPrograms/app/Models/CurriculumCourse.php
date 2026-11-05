<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class CurriculumCourse extends Model {
 protected $fillable=['code','title','credit_hours','type','pass_percentage'];
 public function assessments() { return $this->hasMany(CurriculumAssessment::class,'course_id'); }
}

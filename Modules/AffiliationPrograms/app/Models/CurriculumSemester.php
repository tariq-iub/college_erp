<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class CurriculumSemester extends Model {
 protected $fillable=['number','name'];
 public function courses() { return $this->hasMany(CurriculumCourse::class,'semester_id'); }
}

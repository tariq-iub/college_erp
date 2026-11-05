<?php
namespace Modules\AcademicStructure\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\AffiliationPrograms\Models\CurriculumSemester;
class AcademicSemesterSchedule extends Model {
 protected $fillable=['academic_cohort_id','academic_year_id','curriculum_semester_id','starts_on','ends_on'];
 protected function casts(): array { return ['starts_on'=>'date','ends_on'=>'date']; }
 public function cohort() { return $this->belongsTo(AcademicCohort::class,'academic_cohort_id'); }
 public function academicYear() { return $this->belongsTo(AcademicYear::class); }
 public function curriculumSemester() { return $this->belongsTo(CurriculumSemester::class); }
}

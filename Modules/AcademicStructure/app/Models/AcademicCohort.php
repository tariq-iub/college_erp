<?php
namespace Modules\AcademicStructure\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\AffiliationPrograms\Models\TemplateVersion;
class AcademicCohort extends Model {
 protected $fillable=['academic_year_id','template_version_id','code','name'];
 public function academicYear() { return $this->belongsTo(AcademicYear::class); }
 public function templateVersion() { return $this->belongsTo(TemplateVersion::class); }
 public function schedules() { return $this->hasMany(AcademicSemesterSchedule::class); }
}

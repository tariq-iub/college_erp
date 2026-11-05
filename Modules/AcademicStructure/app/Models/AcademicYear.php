<?php
namespace Modules\AcademicStructure\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\Institution\Models\Institution;
class AcademicYear extends Model {
 protected $fillable=['institution_id','name','starts_on','ends_on'];
 protected function casts(): array { return ['starts_on'=>'date','ends_on'=>'date']; }
 public function institution() { return $this->belongsTo(Institution::class); }
 public function cohorts() { return $this->hasMany(AcademicCohort::class); }
}

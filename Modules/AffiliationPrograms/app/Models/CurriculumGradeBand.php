<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class CurriculumGradeBand extends Model { protected $fillable=['grade','min_percentage','grade_points','is_passing']; protected function casts(): array { return ['is_passing'=>'boolean']; } }

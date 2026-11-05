<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\Institution\Models\Institution;
class Affiliation extends Model {
 protected $fillable=['institution_id','university_name','code','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public function institution() { return $this->belongsTo(Institution::class); }
 public function programs() { return $this->hasMany(Program::class); }
}

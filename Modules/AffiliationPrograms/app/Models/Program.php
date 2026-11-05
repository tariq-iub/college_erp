<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class Program extends Model {
 protected $table='affiliation_programs';
 protected $fillable=['affiliation_id','code','name','is_active'];
 protected function casts(): array { return ['is_active'=>'boolean']; }
 public function affiliation() { return $this->belongsTo(Affiliation::class); }
 public function versions() { return $this->hasMany(TemplateVersion::class,'affiliation_program_id'); }
}

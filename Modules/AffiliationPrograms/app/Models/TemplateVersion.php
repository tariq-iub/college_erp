<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
use LogicException;
class TemplateVersion extends Model {
 protected $table='program_template_versions';
 protected $fillable=['title','duration_months','term_count','credit_hours','requirements'];
 protected function casts(): array { return ['published_at'=>'datetime']; }
 protected static function booted(): void {
  static::updating(function (self $version) { if ($version->getRawOriginal('published_at') !== null) throw new LogicException('Published template versions are immutable.'); });
  static::deleting(function (self $version) { if ($version->published_at !== null) throw new LogicException('Published template versions cannot be deleted.'); });
 }
 public function semesters() { return $this->hasMany(CurriculumSemester::class, 'template_version_id')->orderBy('number'); }
 public function gradeBands() { return $this->hasMany(CurriculumGradeBand::class, 'template_version_id')->orderByDesc('min_percentage'); }
 public function program() { return $this->belongsTo(Program::class,'affiliation_program_id'); }
}


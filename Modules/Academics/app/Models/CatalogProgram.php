<?php
namespace Modules\Academics\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\DataLibrary\Models\ProgramLevel;
use Modules\DataLibrary\Models\Faculty;
class CatalogProgram extends Model {
    protected $table = 'programs';
    protected $fillable = ['code', 'title', 'program_level_id', 'faculty_id', 'fee_template_id', 'duration', 'duration_unit', 'is_active', 'remarks'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function level() { return $this->belongsTo(ProgramLevel::class, 'program_level_id'); }
    public function faculty() { return $this->belongsTo(Faculty::class); }
    public function feeTemplate() { return $this->belongsTo(FeeTemplate::class); }
}

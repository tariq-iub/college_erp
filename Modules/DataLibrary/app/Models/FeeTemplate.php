<?php
namespace Modules\DataLibrary\Models;
use Illuminate\Database\Eloquent\Model;
use Modules\Academics\Models\CatalogProgram;
class FeeTemplate extends Model {
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = ['title', 'remarks', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function heads() { return $this->hasMany(FeeTemplateHead::class)->orderBy('sort_order')->orderBy('id'); }
    public function programs() { return $this->hasMany(CatalogProgram::class); }
}

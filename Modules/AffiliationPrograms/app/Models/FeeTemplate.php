<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class FeeTemplate extends Model {
    protected $fillable = ['title', 'remarks', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function heads() { return $this->hasMany(FeeTemplateHead::class)->orderBy('sort_order')->orderBy('id'); }
    public function programs() { return $this->hasMany(CatalogProgram::class); }
}

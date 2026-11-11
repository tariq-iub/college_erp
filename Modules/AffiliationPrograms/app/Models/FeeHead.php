<?php
namespace Modules\AffiliationPrograms\Models;
use Illuminate\Database\Eloquent\Model;
class FeeHead extends Model {
    protected $fillable = ['title', 'is_active'];
    protected function casts(): array { return ['is_active' => 'boolean']; }
    public function templates() { return $this->belongsToMany(FeeTemplate::class, 'fee_template_heads'); }
}

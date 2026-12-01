<?php
namespace Modules\DataLibrary\Models;
use Illuminate\Database\Eloquent\Model;
class FeeTemplateHead extends Model {
    protected $fillable = ['fee_head_id', 'amount', 'sort_order', 'is_refundable', 'is_optional'];
    protected function casts(): array { return ['amount' => 'decimal:2', 'is_refundable' => 'boolean', 'is_optional' => 'boolean']; }
    public function feeHead() { return $this->belongsTo(FeeHead::class)->withTrashed(); }
}

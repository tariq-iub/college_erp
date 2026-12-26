<?php

namespace Modules\Scholarships\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScholarshipPosting extends Model
{
    protected $fillable = ['award_id', 'semester_number', 'amount', 'ledger_posting_id', 'reversed_at', 'reversal_reason', 'created_by'];

    protected function casts(): array
    {
        return ['semester_number' => 'integer', 'amount' => 'integer', 'reversed_at' => 'datetime'];
    }

    public function award(): BelongsTo
    {
        return $this->belongsTo(ScholarshipAward::class, 'award_id');
    }
}

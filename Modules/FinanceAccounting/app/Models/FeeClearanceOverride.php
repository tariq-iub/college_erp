<?php

namespace Modules\FinanceAccounting\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Lets a student with unpaid fees pass the clearance check until a date. */
class FeeClearanceOverride extends Model
{
    protected $fillable = ['registration_id', 'valid_until', 'reason', 'created_by', 'revoked_at'];

    protected function casts(): array
    {
        return ['valid_until' => 'date', 'revoked_at' => 'datetime'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function scopeValid(Builder $query): void
    {
        $query->whereNull('revoked_at')->whereDate('valid_until', '>=', today());
    }

    public function isValid(): bool
    {
        return $this->revoked_at === null && $this->valid_until->gte(today());
    }
}

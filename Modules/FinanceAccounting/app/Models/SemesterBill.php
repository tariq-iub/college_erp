<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** The semester fee charged to a student for one semester. */
class SemesterBill extends Model
{
    protected $fillable = ['registration_id', 'student_semester_id', 'semester_number', 'amount', 'fee_challan_id', 'created_by', 'reversed_at', 'reversal_reason'];

    protected function casts(): array
    {
        return ['student_semester_id' => 'integer', 'semester_number' => 'integer', 'amount' => 'integer', 'reversed_at' => 'datetime'];
    }

    public function registration(): BelongsTo
    {
        return $this->belongsTo(ProgramEnrollment::class, 'registration_id')->withTrashed();
    }

    public function challan(): BelongsTo
    {
        return $this->belongsTo(FeeChallan::class, 'fee_challan_id');
    }

    public function scopeActive(Builder $query): void
    {
        $query->whereNull('reversed_at');
    }

    /** Whether a challan can be generated: there is none, or it was cancelled. */
    public function needsChallan(): bool
    {
        return ! $this->challan || $this->challan->status === 'cancelled';
    }
}

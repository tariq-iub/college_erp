<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeChallan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'challan_no',
        'program_enrollment_id',
        'issue_date',
        'due_date',
        'subtotal',
        'fine_amount',
        'total_amount',
        'paid_amount',
        'status',
        'remarks',
        'ledger_amount',
        'journal_entry_id',
        'paid_at',
    ];

    protected $casts = [
        'issue_date'   => 'date',
        'due_date'     => 'date',
        'subtotal'     => 'decimal:2',
        'fine_amount'  => 'decimal:2',
        'total_amount' => 'decimal:2',
        'paid_amount'  => 'decimal:2',
        'ledger_amount' => 'integer',
        'paid_at' => 'datetime',
    ];

    public function enrollment()
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    public function items()
    {
        return $this->hasMany(FeeChallanItem::class);
    }

    public function payments()
    {
        return $this->hasMany(FeePayment::class);
    }

    public function getBalanceAttribute(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }
}

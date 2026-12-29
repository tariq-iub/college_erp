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
        'semester_number',
        'deposited_on',
        'bank_id',
        'deposit_slip_no',
        'fine_waiver_reason',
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
        'semester_number' => 'integer',
        'deposited_on' => 'date',
    ];

    public function enrollment()
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    /** Unpaid student ledger challans. A paid one is already credited to the ledger, and an installment challan never is. */
    public function scopeOpenOnLedger($query)
    {
        return $query->whereNotNull('ledger_amount')->where('status', 'unpaid');
    }

    public function items()
    {
        return $this->hasMany(FeeChallanItem::class);
    }

    public function bank()
    {
        return $this->belongsTo(Bank::class)->withTrashed();
    }

    public function getBalanceAttribute(): float
    {
        return max(0, (float) $this->total_amount - (float) $this->paid_amount);
    }
}

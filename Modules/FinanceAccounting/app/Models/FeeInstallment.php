<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeeInstallment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_fee_package_id',
        'installment_no',
        'title',
        'due_date',
        'amount',
        'paid_amount',
        'status',
    ];

    protected $casts = [
        'due_date'    => 'date',
        'amount'      => 'decimal:2',
        'paid_amount' => 'decimal:2',
    ];

    public function package()
    {
        return $this->belongsTo(StudentFeePackage::class, 'student_fee_package_id');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, (float) $this->amount - (float) $this->paid_amount);
    }
}
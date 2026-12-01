<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\DataLibrary\Models\FeeTemplate;

class StudentFeePackage extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'program_enrollment_id',
        'fee_template_id',
        'gross_amount',
        'discount_amount',
        'net_amount',
        'paid_amount',
        'status',
        'remarks',
    ];

    protected $casts = [
        'gross_amount'    => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'net_amount'      => 'decimal:2',
        'paid_amount'     => 'decimal:2',
    ];

    public function enrollment()
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    public function feeTemplate()
    {
        return $this->belongsTo(FeeTemplate::class)->withTrashed();
    }

    public function items()
    {
        return $this->hasMany(StudentFeePackageItem::class);
    }

    public function installments()
    {
        return $this->hasMany(FeeInstallment::class)->orderBy('installment_no');
    }

    public function getBalanceAttribute(): float
    {
        return max(0, (float) $this->net_amount - (float) $this->paid_amount);
    }
}

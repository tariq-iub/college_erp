<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\DataLibrary\Models\FeeHead;

class StudentFeePackageItem extends Model
{
    protected $fillable = [
        'student_fee_package_id',
        'fee_head_id',
        'amount',
        'discount',
        'net_amount',
    ];

    protected $casts = [
        'amount'     => 'decimal:2',
        'discount'   => 'decimal:2',
        'net_amount' => 'decimal:2',
    ];

    public function package()
    {
        return $this->belongsTo(StudentFeePackage::class, 'student_fee_package_id');
    }

    public function feeHead()
    {
        return $this->belongsTo(FeeHead::class)->withTrashed();
    }
}

<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;

class FeeChallanItem extends Model
{
    protected $fillable = [
        'fee_challan_id',
        'fee_installment_id',
        'description',
        'amount',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function challan()
    {
        return $this->belongsTo(FeeChallan::class, 'fee_challan_id');
    }

    public function installment()
    {
        return $this->belongsTo(FeeInstallment::class, 'fee_installment_id');
    }
}
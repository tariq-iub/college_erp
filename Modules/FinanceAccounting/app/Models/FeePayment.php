<?php

namespace Modules\FinanceAccounting\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FeePayment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'receipt_no',
        'fee_challan_id',
        'program_enrollment_id',
        'payment_date',
        'amount',
        'payment_method',
        'bank_name',
        'reference_no',
        'received_by',
        'remarks',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount'       => 'decimal:2',
    ];

    public function challan()
    {
        return $this->belongsTo(FeeChallan::class, 'fee_challan_id');
    }

    public function enrollment()
    {
        return $this->belongsTo(ProgramEnrollment::class, 'program_enrollment_id');
    }

    public function receiver()
    {
        return $this->belongsTo(User::class, 'received_by');
    }
}
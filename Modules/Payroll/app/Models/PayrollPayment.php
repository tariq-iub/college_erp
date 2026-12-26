<?php

namespace Modules\Payroll\Models;

use Illuminate\Database\Eloquent\Model;

class PayrollPayment extends Model
{
    protected $fillable = ['run_id', 'is_deductions', 'paid_on', 'bank_id', 'reference', 'amount', 'posting_id', 'reversed_at', 'reversal_reason', 'created_by'];

    protected function casts(): array
    {
        return ['is_deductions' => 'boolean', 'paid_on' => 'date', 'bank_id' => 'integer', 'amount' => 'integer', 'posting_id' => 'integer', 'reversed_at' => 'datetime'];
    }
}

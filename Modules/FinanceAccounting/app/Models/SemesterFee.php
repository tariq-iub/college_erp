<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;

/** The amount of one fee head in one semester of an affiliated program. */
class SemesterFee extends Model
{
    protected $fillable = ['session_program_id', 'semester_number', 'fee_head_id', 'amount'];

    protected function casts(): array
    {
        return ['semester_number' => 'integer', 'fee_head_id' => 'integer', 'amount' => 'integer'];
    }
}

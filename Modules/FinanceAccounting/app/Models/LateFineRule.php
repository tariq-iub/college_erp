<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Model;

/** The fine for a challan paid at least this many days after its due date. */
class LateFineRule extends Model
{
    protected $fillable = ['days_late', 'amount'];

    protected function casts(): array
    {
        return ['days_late' => 'integer', 'amount' => 'integer'];
    }
}

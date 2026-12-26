<?php

namespace Modules\Payroll\Models;

use Illuminate\Database\Eloquent\Model;

/** An employee's monthly salary from a date. "items" holds amounts keyed by salary component ID. */
class SalaryStructure extends Model
{
    protected $fillable = ['employee_id', 'effective_from', 'basic', 'items', 'created_by'];

    protected function casts(): array
    {
        return ['employee_id' => 'integer', 'effective_from' => 'date', 'basic' => 'integer', 'items' => 'array'];
    }
}

<?php

namespace Modules\Payroll\Models;

use Illuminate\Database\Eloquent\Model;

class SalaryComponent extends Model
{
    public const KINDS = ['allowance' => 'Allowance', 'deduction' => 'Deduction'];

    protected $fillable = ['name', 'kind', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}

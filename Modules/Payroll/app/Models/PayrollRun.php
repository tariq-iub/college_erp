<?php

namespace Modules\Payroll\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PayrollRun extends Model
{
    protected $fillable = ['month', 'approved_at', 'approved_by', 'posting_id', 'created_by'];

    protected function casts(): array
    {
        return ['month' => 'date', 'approved_at' => 'datetime', 'posting_id' => 'integer'];
    }

    public function payslips(): HasMany
    {
        return $this->hasMany(Payslip::class, 'run_id')->orderBy('name')->orderBy('id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(PayrollPayment::class, 'run_id')->orderBy('id');
    }

    public function title(): string
    {
        return $this->month->format('F Y');
    }
}

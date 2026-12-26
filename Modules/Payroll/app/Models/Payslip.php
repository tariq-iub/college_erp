<?php

namespace Modules\Payroll\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** One employee's pay for a month. Names and amounts are copied, so later changes do not alter it. */
class Payslip extends Model
{
    protected $fillable = ['run_id', 'employee_id', 'name', 'code', 'designation', 'basic', 'items', 'unpaid_days', 'unpaid_amount', 'gross', 'deductions', 'net', 'remarks', 'payment_id'];

    protected function casts(): array
    {
        return ['employee_id' => 'integer', 'items' => 'array', 'unpaid_days' => 'float', 'basic' => 'integer', 'unpaid_amount' => 'integer', 'gross' => 'integer', 'deductions' => 'integer', 'net' => 'integer'];
    }

    public function run(): BelongsTo
    {
        return $this->belongsTo(PayrollRun::class, 'run_id');
    }

    public function payment(): BelongsTo
    {
        return $this->belongsTo(PayrollPayment::class, 'payment_id');
    }

    /** @return array<int, array{name: string, kind: string, amount: int}> */
    public function itemsOf(string $kind): array
    {
        return array_values(array_filter($this->items, fn ($item) => $item['kind'] === $kind));
    }
}

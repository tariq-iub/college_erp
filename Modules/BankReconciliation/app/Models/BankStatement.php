<?php

namespace Modules\BankReconciliation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankStatement extends Model
{
    protected $fillable = ['bank_id', 'starts_on', 'ends_on', 'opening_balance', 'closing_balance', 'closed_at', 'closed_by', 'created_by'];

    protected function casts(): array
    {
        return ['bank_id' => 'integer', 'starts_on' => 'date', 'ends_on' => 'date', 'opening_balance' => 'float', 'closing_balance' => 'float', 'closed_at' => 'datetime'];
    }

    public function lines(): HasMany
    {
        return $this->hasMany(StatementLine::class, 'statement_id')->orderBy('date')->orderBy('id');
    }
}

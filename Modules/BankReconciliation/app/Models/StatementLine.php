<?php

namespace Modules\BankReconciliation\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Money in is positive and money out is negative. */
class StatementLine extends Model
{
    protected $table = 'bank_statement_lines';

    protected $fillable = ['statement_id', 'date', 'description', 'reference', 'amount', 'note'];

    protected function casts(): array
    {
        return ['date' => 'date', 'amount' => 'float'];
    }

    public function matches(): HasMany
    {
        return $this->hasMany(StatementMatch::class, 'line_id');
    }
}

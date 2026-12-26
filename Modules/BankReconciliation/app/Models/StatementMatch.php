<?php

namespace Modules\BankReconciliation\Models;

use Illuminate\Database\Eloquent\Model;

/** "posted_here" marks a bank charge or profit that was posted from the statement line. */
class StatementMatch extends Model
{
    protected $table = 'bank_statement_matches';

    protected $fillable = ['line_id', 'transaction_key', 'posted_here'];

    protected function casts(): array
    {
        return ['posted_here' => 'boolean'];
    }
}

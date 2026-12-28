<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class LedgerPosting extends Model
{
    /** Money leaves the bank for each purpose except these. */
    public const RECEIPTS = ['bank_profit'];

    protected $fillable = ['purpose', 'source_id', 'bank_id', 'posted_on', 'amount', 'narration', 'reference', 'journal_entry_id', 'reversal_entry_id', 'created_by'];

    protected function casts(): array
    {
        return ['posted_on' => 'date', 'amount' => 'integer', 'bank_id' => 'integer', 'source_id' => 'integer'];
    }

    /** Scholarships that are not reversed, for the given semester bills. */
    public function scopeActiveScholarships(Builder $query, array $billIds): void
    {
        $query->where('purpose', 'scholarship')->whereIn('source_id', $billIds)->whereNull('reversal_entry_id');
    }
}

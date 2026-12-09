<?php
namespace Modules\FinanceAccounting\Models;
use Illuminate\Database\Eloquent\Model;
class JournalLine extends Model {
    protected $fillable = ['journal_entry_id', 'ledger_account_id', 'debit', 'credit'];
    protected function casts(): array { return ['debit' => 'integer', 'credit' => 'integer']; }
    protected static function booted(): void {
        static::creating(function (self $line) {
            if (! JournalEntry::whereKey($line->journal_entry_id)->whereNull('posted_at')->exists()) throw new \LogicException('Lines cannot be added to a posted journal entry.');
            $values = $line->getAttributes();
            foreach (['debit', 'credit'] as $field) {
                if (! array_key_exists($field, $values) || filter_var($values[$field], FILTER_VALIDATE_INT) === false || (int) $values[$field] < 0) throw new \InvalidArgumentException('Journal amounts must be nonnegative integers.');
            }
            if (($line->debit > 0) === ($line->credit > 0)) throw new \InvalidArgumentException('A journal line must have exactly one positive debit or credit.');
        });
        static::updating(fn () => throw new \LogicException('Posted journal lines are immutable.'));
        static::deleting(fn () => throw new \LogicException('Posted journal lines are immutable.'));
    }
    public function entry() { return $this->belongsTo(JournalEntry::class, 'journal_entry_id'); }
    public function account() { return $this->belongsTo(LedgerAccount::class, 'ledger_account_id'); }
}

<?php
namespace Modules\FinanceAccounting\Models;
use Illuminate\Database\Eloquent\Model;
class JournalEntry extends Model {
    protected $fillable = ['entry_number', 'entry_date', 'narration', 'entry_type', 'reference_type', 'reference_id', 'created_by', 'semester_number'];
    protected function casts(): array { return ['entry_date' => 'date', 'semester_number' => 'integer']; }
    protected static function booted(): void {
        static::updating(fn () => throw new \LogicException('Posted journal entries are immutable.'));
        static::deleting(fn () => throw new \LogicException('Posted journal entries are immutable.'));
    }
    public function lines() { return $this->hasMany(JournalLine::class); }
    public function reference() { return $this->morphTo(); }
}

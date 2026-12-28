<?php

namespace Modules\Library\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class Loan extends Model
{
    public const BORROWERS = ['student' => 'Student', 'employee' => 'Employee'];

    protected $table = 'library_loans';

    protected $fillable = ['copy_id', 'borrower_type', 'borrower_id', 'issued_on', 'due_on', 'renewals', 'fine_per_day', 'closed_on', 'outcome', 'charge', 'note', 'ledger_posting_id', 'charge_reversed_at', 'issued_by', 'closed_by'];

    protected function casts(): array
    {
        return ['issued_on' => 'date', 'due_on' => 'date', 'closed_on' => 'date', 'charge_reversed_at' => 'datetime', 'borrower_id' => 'integer', 'renewals' => 'integer', 'fine_per_day' => 'integer', 'charge' => 'integer'];
    }

    public function copy(): BelongsTo
    {
        return $this->belongsTo(BookCopy::class, 'copy_id');
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereNull('closed_on');
    }

    public function daysLate(?Carbon $on = null): int
    {
        return max(0, (int) $this->due_on->diffInDays($this->closed_on ?? $on ?? today()));
    }

    /** The late fine when the book comes back today. */
    public function fineToday(): int
    {
        return $this->daysLate() * $this->fine_per_day;
    }

    public function label(): string
    {
        return match (true) {
            $this->outcome === 'lost' => 'Lost', $this->closed_on !== null => 'Returned', $this->daysLate() > 0 => 'Overdue', default => 'Issued',
        };
    }

    public function badge(): ?bool
    {
        return match ($this->label()) { 'Returned' => true, 'Issued' => null, default => false };
    }
}

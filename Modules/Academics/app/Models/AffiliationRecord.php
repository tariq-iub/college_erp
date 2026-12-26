<?php

namespace Modules\Academics\Models;

use App\Contracts\HasPrivateMedia;
use App\Models\Media;
use App\Models\User;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

/** One application, approval, or renewal in an affiliated program's history. */
class AffiliationRecord extends Model implements HasPrivateMedia
{
    use HasMedia, SoftDeletes;

    public const TYPES = ['initial' => 'Initial Affiliation', 'renewal' => 'Renewal', 'extension' => 'Extension'];
    public const STATUSES = ['applied' => 'Applied', 'approved' => 'Approved', 'rejected' => 'Rejected'];

    /** Notice period used when a record has no renewal due date. */
    public const RENEWAL_NOTICE_DAYS = 60;

    protected $fillable = ['type', 'status', 'reference_number', 'valid_from', 'valid_until', 'renewal_due_on', 'approved_seats', 'fee_paid', 'remarks', 'created_by'];

    protected function casts(): array
    {
        return ['valid_from' => 'date', 'valid_until' => 'date', 'renewal_due_on' => 'date', 'approved_seats' => 'integer', 'fee_paid' => 'decimal:2'];
    }

    public static function privateMediaUrl(Media $media): string
    {
        return route('session-programs.affiliations.letter', [$media->model_id, $media->id]);
    }

    public function sessionProgram(): BelongsTo
    {
        return $this->belongsTo(SessionProgram::class)->withTrashed();
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by')->withTrashed();
    }

    public function scopeExpired(Builder $query): void
    {
        $query->whereDate('valid_until', '<', today());
    }

    public function scopeRenewalDue(Builder $query): void
    {
        $query->where(fn (Builder $q) => $q->whereNull('valid_until')->orWhereDate('valid_until', '>=', today()))
            ->where(fn (Builder $q) => $q->whereDate('renewal_due_on', '<=', today())
                ->orWhere(fn (Builder $q) => $q->whereNull('renewal_due_on')->whereDate('valid_until', '<=', today()->addDays(self::RENEWAL_NOTICE_DAYS))));
    }

    /** Matches the scopes above: applied, approved, rejected, expired, or renewal_due. */
    public function state(): string
    {
        if ($this->status !== 'approved') return $this->status;
        if ($this->valid_until?->lt(today())) return 'expired';
        $due = $this->renewal_due_on ?? $this->valid_until?->copy()->subDays(self::RENEWAL_NOTICE_DAYS);

        return $due?->lte(today()) ? 'renewal_due' : 'approved';
    }

    /** Value for the active option of the status badge. */
    public function badge(): ?bool
    {
        return match ($this->state()) {
            'approved' => true,
            'expired', 'rejected' => false,
            default => null,
        };
    }
}

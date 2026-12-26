<?php

namespace Modules\Admissions\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A student's application to one offered program, from application to confirmed admission. */
class AdmissionApplication extends Model
{
    public const STATUSES = [
        'applied' => 'Applied',
        'offered' => 'Offered',
        'fee_pending' => 'Fee Pending',
        'confirmed' => 'Confirmed',
        'rejected' => 'Rejected',
        'withdrawn' => 'Withdrawn',
    ];

    /**
     * Statuses that prevent another application to the same program. A confirmed student is
     * covered by the registration instead, so a student who left can apply again.
     */
    public const OPEN = ['applied', 'offered', 'fee_pending'];

    protected $fillable = [
        'student_id', 'session_program_id', 'admission_inquiry_id', 'registration_id', 'status', 'offered_at', 'offer_expires_on',
        'accepted_at', 'confirmed_at', 'confirmed_through', 'closed_at', 'decision_reason', 'remarks', 'created_by',
    ];

    protected $attributes = ['status' => 'applied'];

    protected function casts(): array
    {
        return ['offered_at' => 'datetime', 'offer_expires_on' => 'date', 'accepted_at' => 'datetime', 'confirmed_at' => 'datetime', 'closed_at' => 'datetime'];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function inquiry(): BelongsTo
    {
        return $this->belongsTo(AdmissionInquiry::class, 'admission_inquiry_id')->withTrashed();
    }

    public function scopeOpen(Builder $query): void
    {
        $query->whereIn('status', self::OPEN);
    }

    public function offerExpired(): bool
    {
        return $this->status === 'offered' && (bool) $this->offer_expires_on?->lt(today());
    }

    public function label(): string
    {
        return $this->offerExpired() ? 'Offer Expired' : (self::STATUSES[$this->status] ?? $this->status);
    }

    /** Value for the active option of the status badge. */
    public function badge(): ?bool
    {
        if ($this->status === 'confirmed') return true;

        return $this->offerExpired() || in_array($this->status, ['rejected', 'withdrawn'], true) ? false : null;
    }
}

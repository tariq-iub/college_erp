<?php

namespace Modules\Certificates\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** The title and wording are copied when a certificate is issued, and never change after that. */
class Certificate extends Model
{
    public const STATUSES = ['requested' => 'Requested', 'issued' => 'Issued', 'rejected' => 'Rejected', 'revoked' => 'Cancelled'];

    protected $fillable = ['type_id', 'registration_id', 'status', 'purpose', 'number', 'title', 'body', 'is_duplicate', 'issued_on', 'reason', 'requested_by', 'decided_by'];

    protected function casts(): array
    {
        return ['registration_id' => 'integer', 'is_duplicate' => 'boolean', 'issued_on' => 'date'];
    }

    public function type(): BelongsTo
    {
        return $this->belongsTo(CertificateType::class, 'type_id');
    }

    /** For the status badge: true for issued, false for refused, and null while waiting. */
    public function badge(): ?bool
    {
        return ['issued' => true, 'rejected' => false, 'revoked' => false][$this->status] ?? null;
    }
}

<?php

namespace Modules\Alerts\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AlertMessage extends Model
{
    /** "sending" is set before the provider is called, so a message is never sent twice after an interruption. */
    public const STATUSES = ['pending' => 'Not Sent Yet', 'sending' => 'Not Known', 'unknown' => 'Not Known', 'sent' => 'Accepted by Provider', 'tested' => 'Test Only', 'failed' => 'Failed'];

    protected $fillable = ['batch_id', 'registration_id', 'name', 'phone', 'body', 'variables', 'status', 'reference', 'error', 'sent_at'];

    protected function casts(): array
    {
        return ['variables' => 'array', 'sent_at' => 'datetime'];
    }

    public function batch(): BelongsTo
    {
        return $this->belongsTo(AlertBatch::class, 'batch_id');
    }

    public function badge(): ?bool
    {
        return ['sent' => true, 'failed' => false][$this->status] ?? null;
    }
}

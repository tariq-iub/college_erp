<?php

namespace Modules\Alerts\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AlertBatch extends Model
{
    public const CHANNELS = ['sms' => 'SMS', 'whatsapp' => 'WhatsApp'];

    public const CONTACTS = ['student' => 'Student', 'guardian' => 'Emergency Contact'];

    protected $fillable = ['kind', 'channel', 'contact', 'title', 'created_by'];

    public function messages(): HasMany
    {
        return $this->hasMany(AlertMessage::class, 'batch_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}

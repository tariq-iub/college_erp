<?php

namespace Modules\Certificates\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A department has confirmed that the student owes it nothing. */
class ClearanceCheck extends Model
{
    protected $fillable = ['department_id', 'registration_id', 'remarks', 'cleared_by'];

    public function clearedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'cleared_by')->withTrashed();
    }
}

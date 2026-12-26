<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** A weekly period of a class. Weekdays run from 1, Monday, to 7, Sunday. */
class ClassSlot extends Model
{
    public const DAYS = [1 => 'Monday', 2 => 'Tuesday', 3 => 'Wednesday', 4 => 'Thursday', 5 => 'Friday', 6 => 'Saturday', 7 => 'Sunday'];

    protected $fillable = ['class_id', 'weekday', 'starts_at', 'ends_at', 'room'];

    protected function casts(): array
    {
        return ['weekday' => 'integer'];
    }

    public function teachingClass(): BelongsTo
    {
        return $this->belongsTo(TeachingClass::class, 'class_id');
    }
}

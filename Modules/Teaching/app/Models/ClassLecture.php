<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ClassLecture extends Model
{
    protected $fillable = ['class_id', 'held_on', 'starts_at', 'topic', 'created_by'];

    protected function casts(): array
    {
        return ['class_id' => 'integer', 'held_on' => 'date'];
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(ClassAttendance::class, 'lecture_id');
    }
}

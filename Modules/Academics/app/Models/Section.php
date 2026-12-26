<?php

namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** A group of students within an affiliated program. */
class Section extends Model
{
    protected $fillable = ['session_program_id', 'name', 'capacity'];

    protected function casts(): array
    {
        return ['capacity' => 'integer'];
    }

    public function studentSemesters(): HasMany
    {
        return $this->hasMany(StudentSemester::class);
    }
}

<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;

class LeaveType extends Model
{
    protected $fillable = ['name', 'is_paid', 'days_per_year', 'is_active'];

    protected function casts(): array
    {
        return ['is_paid' => 'boolean', 'days_per_year' => 'integer', 'is_active' => 'boolean'];
    }
}

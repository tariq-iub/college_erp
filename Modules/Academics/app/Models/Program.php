<?php

namespace Modules\Academics\Models;
use Illuminate\Database\Eloquent\Model;

class Program
{
    protected $fillable = [
        'title',
        'code',
        'program_level_id',
        'faculty_id',
        'fee_template_id',
        'duration',
        'duration_unit',
        'is_active',
    ];
}
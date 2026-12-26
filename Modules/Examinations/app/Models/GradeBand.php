<?php

namespace Modules\Examinations\Models;

use Illuminate\Database\Eloquent\Model;

class GradeBand extends Model
{
    public $timestamps = false;

    protected $fillable = ['grade_scheme_id', 'grade', 'min_percentage', 'grade_points', 'is_passing'];

    protected function casts(): array
    {
        return ['min_percentage' => 'float', 'grade_points' => 'float', 'is_passing' => 'boolean'];
    }
}

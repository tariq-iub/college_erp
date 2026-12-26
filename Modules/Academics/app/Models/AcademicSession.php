<?php

namespace Modules\Academics\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicSession extends Model
{
    use SoftDeletes;

    public const INTAKE_TYPES = ['fall' => 'Fall', 'spring' => 'Spring', 'summer' => 'Summer', 'annual' => 'Annual'];

    protected $fillable = [
        'name',
        'code',
        'intake_type',
        'start_date',
        'end_date',
        'is_current',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_current' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function sessionPrograms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SessionProgram::class);
    }

    public function programs(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(CatalogProgram::class, 'session_programs')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}

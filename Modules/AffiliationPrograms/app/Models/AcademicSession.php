<?php

namespace Modules\AffiliationPrograms\Models;

use App\Models\SessionProgram;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AcademicSession extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'name',
        'code',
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
        return $this->belongsToMany(Program::class, 'session_programs')
            ->withPivot('is_active')
            ->withTimestamps();
    }
}

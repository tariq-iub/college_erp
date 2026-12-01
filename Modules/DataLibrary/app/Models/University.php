<?php

namespace Modules\DataLibrary\Models;

use Illuminate\Database\Eloquent\Model;
use Modules\Academics\Models\SessionProgram;

class University extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = [
        'name', 'code', 'website', 'email', 'phone', 'city', 'country', 'address', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
    public function sessionPrograms(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(SessionProgram::class);
    }
}

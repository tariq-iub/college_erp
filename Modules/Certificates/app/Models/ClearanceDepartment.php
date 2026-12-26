<?php

namespace Modules\Certificates\Models;

use Illuminate\Database\Eloquent\Model;

class ClearanceDepartment extends Model
{
    protected $fillable = ['name', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}

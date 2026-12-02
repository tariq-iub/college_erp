<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;

class BiometricDevice extends Model
{
    protected $fillable = ['name', 'ip_address', 'port', 'connection_type', 'is_active', 'last_synced_at'];
    protected function casts(): array { return ['is_active' => 'boolean', 'last_synced_at' => 'datetime']; }
}

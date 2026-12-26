<?php

namespace Modules\Certificates\Models;

use Illuminate\Database\Eloquent\Model;

class CertificateType extends Model
{
    protected $fillable = ['name', 'body', 'needs_completion', 'needs_fee_clearance', 'needs_full_clearance', 'student_can_request', 'is_active'];

    protected function casts(): array
    {
        return array_fill_keys(['needs_completion', 'needs_fee_clearance', 'needs_full_clearance', 'student_can_request', 'is_active'], 'boolean');
    }
}

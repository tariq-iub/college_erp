<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = [
        'employee_id', 'date', 'check_in', 'check_out', 'source', 'device_id', 'status',
        'check_in_latitude', 'check_in_longitude', 'check_in_distance_meters',
        'check_out_latitude', 'check_out_longitude', 'check_out_distance_meters',
    ];

    protected function casts(): array
    {
        return [
            'date' => 'date', 'check_in' => 'datetime', 'check_out' => 'datetime',
            'check_in_latitude' => 'decimal:7', 'check_in_longitude' => 'decimal:7', 'check_in_distance_meters' => 'integer',
            'check_out_latitude' => 'decimal:7', 'check_out_longitude' => 'decimal:7', 'check_out_distance_meters' => 'integer',
        ];
    }

    public function employee() { return $this->belongsTo(Employee::class)->withTrashed(); }
    public function device() { return $this->belongsTo(BiometricDevice::class, 'device_id'); }
}

<?php

namespace Modules\FacultyHR\Models;

use Illuminate\Database\Eloquent\Model;

class Attendance extends Model
{
    protected $fillable = ['employee_id', 'date', 'check_in', 'check_out', 'source', 'device_id', 'status'];

    protected function casts(): array
    {
        return ['date' => 'date', 'check_in' => 'datetime', 'check_out' => 'datetime'];
    }

    public function employee() { return $this->belongsTo(Employee::class)->withTrashed(); }
    public function device() { return $this->belongsTo(BiometricDevice::class, 'device_id'); }
}

<?php

namespace Modules\Teaching\Models;

use Illuminate\Database\Eloquent\Model;

class ClassAttendance extends Model
{
    public const STATUSES = ['present' => 'Present', 'absent' => 'Absent', 'late' => 'Late', 'leave' => 'Leave'];

    public $timestamps = false;

    protected $table = 'class_attendance';

    protected $fillable = ['lecture_id', 'course_registration_id', 'status'];

    protected function casts(): array
    {
        return ['course_registration_id' => 'integer'];
    }
}

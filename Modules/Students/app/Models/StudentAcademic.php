<?php

namespace Modules\Students\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia; 
use Spatie\MediaLibrary\InteractsWithMedia; 

class StudentAcademic extends Model implements HasMedia 
{
    use HasFactory, InteractsWithMedia; 

    protected $table = 'student_academics';

    protected $fillable = [
        'student_id',
        'degree_level',
        'board_university',
        'passing_year',
        'roll_no',
        'total_marks',
        'obtained_marks',
        'percentage',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
<?php
namespace Modules\Students\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Student extends Model
{
    use HasFactory;

    protected $table = 'students';

    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'cnic',
        'dob',
        'gender',
        'blood_group',
        'phone',
        'email',
        'status',
        'registration_step',
    ];

    public function academics()
    {
        return $this->hasMany(StudentAcademic::class, 'student_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'student_id');
    }
}

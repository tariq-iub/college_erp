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
        'contact_no',
        'email',
        'emergency_contact_name',
        'emergency_contact_phone',
        'status',
        'registration_step',
    ];

    protected function casts(): array
    {
        return ['dob' => 'date', 'registration_step' => 'integer'];
    }

    public function academics()
    {
        return $this->hasMany(StudentAcademic::class, 'student_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'student_id');
    }
}

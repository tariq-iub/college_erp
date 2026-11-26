<?php
namespace Modules\Students\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class Student extends Model implements HasMedia
{
    use HasFactory, SoftDeletes, InteractsWithMedia;

    protected $table = 'students';

    protected $fillable = [
        'first_name',
        'last_name',
        'father_name',
        'cnic',
        'dob',
        'gender',
        'domicile',
        'religion_id',
        'blood_group',
        'contact_no',
        'email',
        'emergency_contact_name',
        'emergency_contact_phone',
        'status',
        'photo_path',
        'registration_step',
    ];

    protected function casts(): array
    {
        return [
                'dob' => 'date', 
                'registration_step' => 'integer',
                'religion_id' => 'integer',
            ];
    }

    public function academics()
    {
        return $this->hasMany(StudentAcademic::class, 'student_id');
    }

    public function addresses()
    {
        return $this->hasMany(Address::class, 'student_id');
    }
    public function admissionTests()
    {
        return $this->hasMany(StudentAdmissionTest::class, 'student_id')->latest('id');
    }
    public function latestAdmissionTest()
    {
        return $this->hasOne(StudentAdmissionTest::class, 'student_id')->latestOfMany();
    }
}

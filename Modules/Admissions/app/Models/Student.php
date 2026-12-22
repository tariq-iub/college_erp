<?php
namespace Modules\Admissions\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use App\Traits\HasMedia;

class Student extends Model
{
    use HasFactory, HasMedia, SoftDeletes;

    protected $table = 'students';

    public function user() { return $this->belongsTo(\App\Models\User::class); }
    public function registrations() { return $this->hasMany(\Modules\FinanceAccounting\Models\ProgramEnrollment::class); }
    public function documents() { return $this->hasMany(StudentDocument::class); }
    public function latestRegistration() { return $this->hasOne(\Modules\FinanceAccounting\Models\ProgramEnrollment::class)->latestOfMany(); }
    public function directoryLatestTest() { return $this->hasOne(StudentAdmissionTest::class, 'student_id')->orderByDesc('test_date')->orderByDesc('id'); }

    public function scopeWhereNameMatches($query, string $search)
    {
        foreach (preg_split('/\s+/u', trim($search), -1, PREG_SPLIT_NO_EMPTY) as $part) {
            $query->where(fn ($q) => $q->where('first_name', 'like', "%{$part}%")->orWhere('last_name', 'like', "%{$part}%"));
        }
        return $query;
    }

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

    public function announcements()
    {
        return $this->belongsToMany(\App\Models\Announcement::class, 'announcement_student', 'student_id', 'announcement_id')
            ->withTimestamps();
    }

    public function announcementReads()
    {
        return $this->hasMany(\App\Models\AnnouncementRead::class, 'student_id');
    }
}

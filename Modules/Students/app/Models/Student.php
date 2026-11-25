<?php
namespace Modules\Students\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class Student extends Model
{
    use HasFactory, SoftDeletes, HasMedia;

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

    public function getPhotoUrlAttribute(): ?string
    {
        $mediaRelation = $this->media;
        $media = $mediaRelation instanceof Collection
            ? $mediaRelation->last()
            : $mediaRelation;

        if (! $media || empty($media->file_name)) {
            return null;
        }

        return Storage::disk('media')->url($media->file_name);
    }

}

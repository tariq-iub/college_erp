<?php

namespace Modules\FacultyHR\Models;

use Modules\DataLibrary\Models\Designation;

use App\Traits\HasMedia; // Match the exact HasMedia trait namespace used in SessionProgram.php
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Storage;

class Employee extends Model
{
    use HasFactory, SoftDeletes, HasMedia;

    protected $table = 'employees';

    protected $fillable = [
        'employee_code',
        'biometric_id',
        'user_id',
        'name',
        'father_name',
        'cnic',
        'gender',
        'date_of_birth',
        'email',
        'phone',
        'address',
        'designation_id',
        'department',
        'qualification',
        'employment_type',
        'joining_date',
        'basic_salary',
        'status',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'joining_date'  => 'date',
        'basic_salary'  => 'decimal:2',
    ];

    public function designation()
    {
        return $this->belongsTo(Designation::class);
    }

    public function documents()
    {
        return $this->hasMany(EmployeeDocument::class);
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

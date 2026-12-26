<?php

namespace Modules\Admissions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;

class AdmissionInquiry extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'session_id',
        'student_name',
        'father_name',
        'cnic',
        'contact_number',
        'email',
        'address',
    ];

    public function session(): BelongsTo
    {
        return $this->belongsTo(AcademicSession::class, 'session_id')->withTrashed();
    }

    public function applications(): HasMany
    {
        return $this->hasMany(AdmissionApplication::class)->latest('id');
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(CatalogProgram::class, 'admission_inquiry_program', 'admission_inquiry_id', 'program_id')
            ->withTrashed();
    }
}

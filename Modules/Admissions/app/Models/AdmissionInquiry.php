<?php

namespace Modules\Admissions\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Schema;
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

    /** The student created from this inquiry, set by applying it. */
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    /** False until the migration that links inquiries to students has run. */
    public static function tracksStudents(): bool
    {
        return Schema::hasColumn('admission_inquiries', 'student_id');
    }

    public function programs(): BelongsToMany
    {
        return $this->belongsToMany(CatalogProgram::class, 'admission_inquiry_program', 'admission_inquiry_id', 'program_id')
            ->withTrashed();
    }
}

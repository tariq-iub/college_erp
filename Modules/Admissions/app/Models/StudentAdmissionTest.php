<?php

namespace Modules\Admissions\Models;

use App\Contracts\HasPrivateMedia;
use App\Models\Media;
use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentAdmissionTest extends Model implements HasPrivateMedia
{
    use HasFactory, SoftDeletes, HasMedia;

    protected $table = 'student_admission_tests';

    protected $fillable = [
        'student_id',
        'academic_session_id',
        'session_program_id',
        'test_title',
        'roll_no',
        'test_date',
        'obtained_marks',
        'total_marks',
        'percentage',
        'status',
        'remarks',
        'recorded_by',
    ];

    protected $casts = [
        'test_date' => 'date',
        'obtained_marks' => 'decimal:2',
        'total_marks' => 'decimal:2',
        'percentage' => 'decimal:2',
    ];

    protected static function booted(): void
    {
        static::saving(function (self $test) {
            $total = (float) $test->total_marks;
            $obtained = (float) $test->obtained_marks;

            $test->percentage = $total > 0
                ? round(($obtained / $total) * 100, 2)
                : 0.00;

            $passingPercentage = 50.0;
            if ($test->status === 'pending' && $obtained > 0) {
                $test->status = $test->percentage >= $passingPercentage ? 'passed' : 'failed';
            }
        });
    }

    public static function privateMediaUrl(Media $media): string
    {
        return route('students.test-marks.result-card', [$media->model_id, $media->id]);
    }

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }

    public function program()
    {
        // The existing admission-test form stores the catalog program ID in this column.
        return $this->belongsTo(\Modules\Academics\Models\CatalogProgram::class, 'session_program_id')->withTrashed();
    }

    public function academicSession()
    {
        return $this->belongsTo(\Modules\Academics\Models\AcademicSession::class, 'academic_session_id')->withTrashed();
    }
}

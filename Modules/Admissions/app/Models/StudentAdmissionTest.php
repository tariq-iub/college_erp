<?php

namespace Modules\Admissions\Models;

use App\Traits\HasMedia;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class StudentAdmissionTest extends Model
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

    public function student()
    {
        return $this->belongsTo(Student::class, 'student_id');
    }
}
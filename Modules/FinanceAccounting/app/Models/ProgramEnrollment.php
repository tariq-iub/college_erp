<?php

namespace Modules\FinanceAccounting\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student; // Change to App\Models\Student if your Student model is in app/Models

class ProgramEnrollment extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'student_id',
        'session_program_id',
        'registration_no',
        'roll_no',
        'college_roll_number',
        'enrollment_date',
        'status',
        'remarks',
    ];

    protected $casts = [
        'enrollment_date' => 'date',
    ];

    public function student()
    {
        return $this->belongsTo(Student::class)->withTrashed();
    }

    public function sessionProgram()
    {
        return $this->belongsTo(SessionProgram::class)->withTrashed();
    }

    public function feePackage()
    {
        return $this->hasOne(StudentFeePackage::class);
    }

    public function challans()
    {
        return $this->hasMany(FeeChallan::class);
    }

    public function ledgerAccount()
    {
        return $this->hasOne(LedgerAccount::class, 'student_registration_id');
    }

    public function hasRecordedPayments(): bool
    {
        return $this->challans()->withTrashed()->where('paid_amount', '>', 0)->exists()
            || app(\Modules\FinanceAccounting\Services\HistoricalPaymentGuard::class)->exists('program_enrollment_id', $this->id);
    }
}

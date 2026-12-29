<?php

namespace Modules\Admissions\Services;

use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Models\Student;
use Modules\IdentityAccess\Services\AuditService;

class AdmissionService
{
    public function __construct(private AuditService $audit) {}

    /**
     * Create the draft student of an inquiry, once.
     *
     * The inquiry has no date of birth or gender, so the student stays a draft until the profile is completed.
     */
    public function apply(int $inquiryId): Student
    {
        if (! AdmissionInquiry::tracksStudents()) $this->fail('Run the pending database migrations before applying inquiries.');

        try {
            return DB::transaction(function () use ($inquiryId) {
                $inquiry = AdmissionInquiry::whereKey($inquiryId)->lockForUpdate()->firstOrFail();
                if ($inquiry->student_id) $this->fail('This inquiry has already been applied.');
                if ($existing = $this->studentWithCnic($inquiry->cnic)) {
                    $name = trim($existing->first_name.' '.$existing->last_name);
                    $this->fail($existing->trashed()
                        ? "A deleted student ({$name}) has the CNIC {$inquiry->cnic}. Restore that student from the Students Directory instead."
                        : "{$name} is already in the Students Directory with the CNIC {$inquiry->cnic}.");
                }

                [$firstName, $lastName] = array_pad(preg_split('/\s+/u', trim($inquiry->student_name), 2), 2, null);
                $student = Student::create([
                    'first_name' => $firstName, 'last_name' => $lastName, 'father_name' => $inquiry->father_name, 'cnic' => $inquiry->cnic,
                    'contact_no' => $inquiry->contact_number, 'email' => $inquiry->email, 'status' => 'draft', 'registration_step' => 1,
                ]);
                if (filled($inquiry->address)) $student->addresses()->create(['address_type' => 'present', 'address_line' => $inquiry->address]);
                $inquiry->student()->associate($student)->save();
                $this->audit->log('admission.applied', 'Admission inquiry applied.', $inquiry, ['student_id' => $student->id]);

                return $student;
            });
        } catch (UniqueConstraintViolationException) {
            $this->fail('A student with this CNIC was added at the same time. Check the Students Directory.');
        }
    }

    private function studentWithCnic(string $cnic): ?Student
    {
        return Student::withTrashed()
            ->whereRaw("REPLACE(REPLACE(REPLACE(REPLACE(cnic, '-', ''), ' ', ''), '(', ''), ')', '') = ?", [preg_replace('/\D/', '', $cnic)])
            ->first();
    }

    private function fail(string $message): never
    {
        throw ValidationException::withMessages(['inquiry' => $message]);
    }
}

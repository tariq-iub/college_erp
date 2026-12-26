<?php

namespace Modules\FinanceAccounting\Services;

use Illuminate\Support\Collection;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\FinanceAccounting\Models\ProgramEnrollment;

class RegistrationRosterService implements RegistrationRoster
{
    public function forPrograms(array $sessionProgramIds, bool $lock = false): Collection
    {
        return ProgramEnrollment::whereIn('session_program_id', $sessionProgramIds)->orderBy('id')
            ->when($lock, fn ($query) => $query->lockForUpdate())->get()
            ->mapWithKeys(fn (ProgramEnrollment $registration) => [$registration->id => $this->describe($registration)])->toBase();
    }

    public function find(int $registrationId): ?object
    {
        $registration = ProgramEnrollment::find($registrationId);

        return $registration ? $this->describe($registration) : null;
    }

    public function forStudent(int $studentId): Collection
    {
        return ProgramEnrollment::where('student_id', $studentId)->orderBy('id')->get()
            ->mapWithKeys(fn (ProgramEnrollment $registration) => [$registration->id => $this->describe($registration)])->toBase();
    }

    private function describe(ProgramEnrollment $registration): object
    {
        return (object) $registration->only(['id', 'student_id', 'session_program_id', 'college_roll_number', 'roll_no', 'registration_no', 'status']);
    }
}

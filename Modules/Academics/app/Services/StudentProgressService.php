<?php

namespace Modules\Academics\Services;

use Modules\Academics\Contracts\StudentProgress;
use Modules\Academics\Models\StudentSemester;

class StudentProgressService implements StudentProgress
{
    public function current(array $registrationIds): array
    {
        return StudentSemester::current()->whereIn('registration_id', $registrationIds)->with('section')->get()
            ->mapWithKeys(fn (StudentSemester $semester) => [$semester->registration_id => (object) [
                'id' => $semester->id, 'number' => $semester->semester_number, 'section' => $semester->section?->name,
            ]])->all();
    }

    public function hasSemesters(int $registrationId): bool
    {
        return StudentSemester::where('registration_id', $registrationId)->exists();
    }
}

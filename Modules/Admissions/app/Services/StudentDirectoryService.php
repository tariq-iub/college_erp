<?php

namespace Modules\Admissions\Services;

use Modules\Admissions\Contracts\StudentDirectory;
use Modules\Admissions\Models\Student;

class StudentDirectoryService implements StudentDirectory
{
    public function names(array $studentIds): array
    {
        return Student::withTrashed()->whereIn('id', $studentIds)->get(['id', 'first_name', 'last_name', 'father_name'])
            ->mapWithKeys(fn (Student $student) => [$student->id => (object) [
                'name' => trim($student->first_name.' '.$student->last_name),
                'father_name' => $student->father_name,
            ]])->all();
    }
}

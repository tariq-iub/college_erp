<?php

namespace Modules\Admissions\Services;

use App\Support\MaskedNumberSearch;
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

    public function idForUser(int $userId): ?int
    {
        return Student::where('user_id', $userId)->value('id');
    }

    public function matching(string $search): array
    {
        return Student::withTrashed()->where(function ($query) use ($search) {
            $query->whereNameMatches($search)->orWhere('cnic', 'like', "%{$search}%");
            MaskedNumberSearch::addAlternatives($query, $search, ['cnic']);
        })->pluck('id')->all();
    }
}

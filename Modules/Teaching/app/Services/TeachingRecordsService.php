<?php

namespace Modules\Teaching\Services;

use Illuminate\Support\Facades\DB;
use Modules\Teaching\Contracts\TeachingRecords;
use Modules\Teaching\Models\ClassSubmission;
use Modules\Teaching\Models\TeachingClass;

class TeachingRecordsService implements TeachingRecords
{
    public function existFor(array $courseRegistrationIds): bool
    {
        return DB::table('class_attendance')->whereIn('course_registration_id', $courseRegistrationIds)->exists()
            || ClassSubmission::whereIn('course_registration_id', $courseRegistrationIds)->exists();
    }

    public function useSection(int $sectionId): bool
    {
        return TeachingClass::where('section_id', $sectionId)->exists();
    }
}

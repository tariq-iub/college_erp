<?php

namespace Modules\Examinations\Services;

use Modules\Examinations\Contracts\ExamRecords;
use Modules\Examinations\Models\ExamResult;

class ExamRecordsService implements ExamRecords
{
    public function existFor(array $courseRegistrationIds): bool
    {
        return ExamResult::whereIn('course_registration_id', $courseRegistrationIds)->exists();
    }
}

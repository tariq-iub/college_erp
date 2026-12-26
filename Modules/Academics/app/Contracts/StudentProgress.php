<?php

namespace Modules\Academics\Contracts;

use App\Contracts\CurrentSemesters;

/** Semester facts that Academics publishes to other modules. */
interface StudentProgress extends CurrentSemesters
{
    /** Whether the registration has any semester, current or past. */
    public function hasSemesters(int $registrationId): bool;
}

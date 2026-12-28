<?php

namespace Modules\FacultyHR\Services;

use App\Contracts\DashboardSource;
use Modules\FacultyHR\Models\Employee;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        $staff = Employee::where('user_id', $userId)->first();

        return ['department' => $staff?->department, 'staffCode' => $staff?->employee_code];
    }
}

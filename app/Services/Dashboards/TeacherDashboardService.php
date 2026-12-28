<?php

namespace App\Services\Dashboards;

final class TeacherDashboardService extends DashboardService
{
    public const VIEW = 'teacher';

    protected const ACTIONS = [
        'teaching.my.index' => 'My Classes', 'study-plans.index' => 'Study Plans', 'courses.index' => 'Courses',
        'leave.my.index' => 'My Leave', 'payroll.my.index' => 'My Payslips',
    ];

    protected function data(): array
    {
        if (! $this->can('teaching.my.index')) {
            return $this->notices();
        }
        $load = $this->read('Teaching');

        return $this->notices() + $load + $this->read('Academics', 'teaching', ['offeringIds' => $load['offeringIds']]);
    }
}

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
        $data = $this->read('FacultyHR') + ['staffAttendance' => $this->analytics->staffAttendance(true)];
        if (! $this->can('teaching.my.index')) {
            return $data + $this->board(['FacultyHR' => []]);
        }
        $load = $this->read('Teaching');

        return $data + $load + $this->read('Teaching', 'schedule') + $this->read('Academics', 'teaching', ['offeringIds' => $load['offeringIds']])
            + ['studentAttendance' => $this->analytics->studentAttendance('teacher')]
            + $this->board(['FacultyHR' => [], 'Examinations' => ['offerings' => $load['offeringIds']]]);
    }
}

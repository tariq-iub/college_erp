<?php

namespace App\Services\Dashboards;

final class AdmissionManagerDashboardService extends DashboardService
{
    public const VIEW = 'admission-manager';

    protected const ACTIONS = [
        'students.create' => 'Add New Student', 'students.index' => 'Student Directory',
        'student-document-types.index' => 'Document Types', 'registrations.index' => 'Registrations',
        'admission-applications.index' => 'Applications',
    ];

    protected function data(): array
    {
        return $this->intake() + $this->overview() + $this->board($this->officeCalendar()) + ($this->can('students.index')
            ? $this->read('Admissions', 'queue', $this->read('DataLibrary')) : []);
    }
}

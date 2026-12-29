<?php

namespace App\Services\Dashboards;

use App\Models\SupportTicket;

final class AdminDashboardService extends DashboardService
{
    public const VIEW = 'administrator';

    protected const ACTIONS = [
        'official-correspondence.create' => 'Create Letter', 'official-correspondence.attach' => 'Attach Letter',
        'session-programs.index' => 'Affiliated Programs', 'study-plans.index' => 'Study Plans',
        'students.index' => 'Student Directory', 'admin.settings.index' => 'Settings',
    ];

    protected function data(): array
    {
        $data = $this->intake(true) + $this->overview() + $this->board($this->officeCalendar());
        if ($this->can('students.index')) {
            $data += $this->read('Admissions', 'summary', $this->read('DataLibrary')) + $this->read('Admissions', 'active');
        }
        if ($this->can('session-programs.index') && ! isset($data['offers'])) {
            $data += $this->read('Academics');
        }
        if ($this->can('official-correspondence.index')) {
            $data += $this->read('Correspondence', 'recent');
        }
        if ($this->can('admin.support-tickets.index')) {
            $tickets = SupportTicket::whereIn('status', ['open', 'in_progress']);
            $data['ticketCount'] = $tickets->count();
            $data['tickets'] = $tickets->latest('id')->limit(6)->get();
        }

        return $data;
    }
}

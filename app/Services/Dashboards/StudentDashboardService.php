<?php

namespace App\Services\Dashboards;

use App\Contracts\CurrentSemesters;
use App\Models\SupportTicket;
use App\Services\AnnouncementService;

final class StudentDashboardService extends DashboardService
{
    public const VIEW = 'student';

    protected function data(): array
    {
        $student = $this->user->student()->with('media')->first();
        if (! $student) {
            return ['student' => null];
        }

        $data = $this->read('FinanceAccounting', 'personal') + $this->read('Admissions', 'personal', $this->read('DataLibrary'));
        $registration = $data['registration'];
        $data += $this->read('Academics', 'plan', ['plan' => $registration?->session_program_id]);
        $semester = $registration ? app(CurrentSemesters::class)->current([$registration->id])[$registration->id] ?? null : null;
        $tickets = SupportTicket::where('student_id', $student->id)->where('user_id', $this->user->id);
        $openTickets = (clone $tickets)->whereIn('status', ['open', 'in_progress'])->count();
        $tickets = $tickets->latest()->limit(5)->get();
        $unreadAnnouncements = app(AnnouncementService::class)->unreadFor($student)->with('media')
            ->orderByRaw('COALESCE(published_at, created_at) DESC')->orderByDesc('id')->get();

        $data += $this->read('Examinations', 'results') + ['studentAttendance' => $this->analytics->studentAttendance('student')]
            + $this->board(['FinanceAccounting' => ['own' => true], 'Examinations' => ['own' => true]], $student);

        return $data + compact('student', 'semester', 'tickets', 'openTickets', 'unreadAnnouncements');
    }
}

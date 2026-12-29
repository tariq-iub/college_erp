<?php

namespace App\Services\Dashboards;

use App\Models\User;
use Spatie\Activitylog\Models\Activity;

final class SuperAdminDashboardService extends DashboardService
{
    public const VIEW = 'super-admin';

    protected const ACTIONS = [
        'admin.users.index' => 'Users & Impersonation', 'admin.roles.index' => 'Roles & Permissions',
        'admin.menus.index' => 'Menus', 'admin.settings.index' => 'Settings',
        'official-correspondence.index' => 'Official Correspondence', 'admin.activity-logs.index' => 'Audit Log',
    ];

    protected function data(): array
    {
        $mailer = setting('mail_mailer') ?: config('mail.default');
        $ready = $mailer === 'sendmail' || ($mailer === 'smtp' && config('mail.mailers.smtp.host') && config('mail.from.address'));

        return $this->read('Academics') + $this->read('FinanceAccounting', 'intake') + $this->read('Admissions', 'active') + $this->read('IdentityAccess')
            + $this->read('Correspondence') + $this->read('FacultyHR', 'headcount') + $this->overview() + $this->board($this->officeCalendar()) + [
                'users' => User::where('is_active', true)->count(),
                'activities' => Activity::with('causer')->latest('id')->limit(7)->get(),
                'mail' => $ready ? strtoupper($mailer).' configured' : 'Check mail configuration',
            ];
    }
}

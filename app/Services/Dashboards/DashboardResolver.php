<?php

namespace App\Services\Dashboards;

use App\Models\User;

final class DashboardResolver
{
    public function resolve(User $user, bool $portal): DashboardService
    {
        if ($portal) {
            return app(StudentDashboardService::class);
        }

        foreach ([
            config('rbac.super_admin_slug') => SuperAdminDashboardService::class,
            'administrator' => AdminDashboardService::class,
            'admission-manager' => AdmissionManagerDashboardService::class,
            'accounts-officer' => AccountsOfficerDashboardService::class,
            'teacher' => TeacherDashboardService::class,
            'student' => StudentDashboardService::class,
            'employee' => EmployeeDashboardService::class,
        ] as $slug => $service) {
            if ($user->hasRole($slug)) {
                return app($service);
            }
        }

        return app(DashboardService::class);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Models\Menu;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            $this->menu('dashboard', 'Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2', 10);
            $library = $this->menu('data-library', 'Data Library', null, null, 'bi-collection', 14);
            $academics = $this->menu('academics', 'Academics', null, null, 'bi-mortarboard', 15);
            $students = $this->menu('students', 'Students', 'students.index', 'students.*', 'bi-people', 18);
            $finance = $this->menu('finance', 'Finance', 'finance.index', 'finance.index', 'bi-cash-stack', 20);
            $hr = $this->menu('faculty-hr', 'Faculty and HR', null, null, 'bi-person-workspace', 25);
            $this->menu('reports', 'Reports', 'reports.index', 'reports.*', 'bi-bar-chart', 30);
            $admin = $this->menu('administration', 'Administration', null, null, 'bi-shield-lock', 90);

            foreach ([
                ['institutions', 'Institutions', 'institutions', 'bi-building'],
                ['universities', 'University Listing', 'universities', 'bi-building'],
                ['academic-program-levels', 'Program Levels', 'academics.levels', 'bi-layers'],
                ['academic-faculties', 'Faculties', 'academics.faculties', 'bi-diagram-3'],
                ['academic-fee-heads', 'Fee Heads', 'academics.fee-heads', 'bi-tags'],
                ['academic-fee-templates', 'Fee Templates', 'academics.fee-templates', 'bi-receipt'],
            ] as $index => [$slug, $name, $route, $icon]) {
                $menu = $this->menu($slug, $name, "$route.index", "$route.*", $icon, ($index + 1) * 10, $library);
                if (! $library->trashed() && $menu->parent_id !== $library->id) $menu->update(['parent_id' => $library->id]);
            }

            foreach ([
                ['academic-programs', 'Programs', 'academics.programs', 'bi-book', 20],
                ['academic-sessions', 'Academic Sessions', 'sessions', 'bi-calendar3', 40],
                ['session-programs', 'Session Programs', 'session-programs', 'bi-journal-check', 50],
            ] as [$slug, $name, $route, $icon, $sort]) {
                $menu = $this->menu($slug, $name, "$route.index", "$route.*", $icon, $sort, $academics);
                if (! $academics->trashed() && in_array($slug, ['academic-programs', 'academic-sessions'], true) && $menu->parent_id !== $academics->id) {
                    $menu->update(['parent_id' => $academics->id]);
                }
            }

            if (in_array($students->route_name, ['students.wizard.create', 'students.wizard.index'], true)) {
                $students->update(['route_name' => 'students.index', 'route_pattern' => 'students.*']);
            }

            foreach ([
                ['finance-overview', 'Finance Overview', 'finance.index', 'finance.index', 'bi-speedometer2', 5],
                ['payment-vouchers', 'Payment Vouchers', 'finance.payment-vouchers.index', 'finance.payment-vouchers.*', 'bi-receipt', 10],
                ['enrollments', 'Student Enrollments', 'enrollments.index', 'enrollments.*', 'bi-person-check', 20],
                ['challans', 'Fee Challans', 'challans.index', 'challans.*', 'bi-file-earmark-text', 30],
                ['payments', 'Fee Payments', 'payments.index', 'payments.*', 'bi-cash-coin', 40],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $this->menu($slug, $name, $route, $pattern, $icon, $sort, $finance);
            }

            $this->menu('employees', 'Employees', 'facultyhr.index', 'facultyhr.*', 'bi-people', 10, $hr);
            $this->menu('designations', 'Designations', 'designations.index', 'designations.*', 'bi-person-badge', 20, $hr);
            $this->menu('employee-attendance', 'Employee Attendance', 'attendance.index', 'attendance.*', 'bi-calendar-check', 30, $hr);

            foreach ([
                ['users', 'Users', 'admin.users.index', 'admin.users.*', 'bi-people', 10],
                ['roles', 'Roles', 'admin.roles.index', 'admin.roles.*', 'bi-person-badge', 20],
                ['menus', 'Menus', 'admin.menus.index', 'admin.menus.*', 'bi-list-nested', 30],
                ['activity-logs', 'Activity Logs', 'admin.activity-logs.index', 'admin.activity-logs.*', 'bi-clock-history', 40],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $this->menu($slug, $name, $route, $pattern, $icon, $sort, $admin);
            }
        });
    }

    private function menu(string $slug, string $name, ?string $route, ?string $pattern, string $icon, int $sort, ?Menu $parent = null): Menu
    {
        return Menu::withTrashed()->firstOrCreate(['slug' => $slug], [
            'parent_id' => $parent?->id, 'name' => $name, 'route_name' => $route,
            'route_pattern' => $pattern, 'icon' => $icon, 'sort_order' => $sort,
            'is_active' => true, 'is_visible' => true,
        ]);
    }
}

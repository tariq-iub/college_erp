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
            $admissions = $this->menu('admissions', 'Admissions', null, null, 'bi-person-lines-fill', 18);
            $students = $this->menu('students', 'Student Directory', 'students.index', 'students.*', 'bi-people', 10, $admissions);
            if ($students->name === 'Students') $students->update(['name' => 'Student Directory']);
            $this->menu('student-registration', 'Student Registration', 'registrations.index', 'registrations.*', 'bi-person-check', 20, $admissions);
            if (! $admissions->trashed() && $students->parent_id !== $admissions->id) {
                $students->update(['parent_id' => $admissions->id]);
                app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
            }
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
                ['designations', 'Designations', 'designations', 'bi-person-badge'],
                ['student-document-types', 'Student Documents', 'student-document-types', 'bi-file-earmark-text'],
                ['expense-heads', 'Expense Heads', 'expense-heads', 'bi-wallet2'],
            ] as $index => [$slug, $name, $route, $icon]) {
                $menu = $this->menu($slug, $name, "$route.index", "$route.*", $icon, ($index + 1) * 10, $library);
                if (! $library->trashed() && $menu->parent_id !== $library->id) $menu->update(['parent_id' => $library->id]);
            }

            foreach ([
                ['academic-sessions', 'Sessions', 'sessions', 'bi-calendar3', 20],
                ['academic-programs', 'Programs', 'academics.programs', 'bi-book', 40],
                ['session-programs', 'Affiliated Programs', 'session-programs', 'bi-journal-check', 50],
            ] as [$slug, $name, $route, $icon, $sort]) {
                $menu = $this->menu($slug, $name, "$route.index", "$route.*", $icon, $sort, $academics);
                if (! $academics->trashed() && in_array($slug, ['academic-programs', 'academic-sessions'], true) && $menu->parent_id !== $academics->id) {
                    $menu->update(['parent_id' => $academics->id]);
                }
                $menu->update(['name' => $name, 'sort_order' => $sort]);
            }

            if (in_array($students->route_name, ['students.wizard.create', 'students.wizard.index'], true)) {
                $students->update(['route_name' => 'students.index', 'route_pattern' => 'students.*']);
            }

            foreach ([
                ['finance-overview', 'Finance Overview', 'finance.index', 'finance.index', 'bi-speedometer2', 5],
                ['student-ledgers', 'Student Ledgers', 'finance.ledgers.index', 'finance.ledgers.*', 'bi-journal-text', 10],
                ['expense-management', 'Expense Management', 'finance.expenses.index', 'finance.expenses.*', 'bi-receipt', 15],
                ['vendors', 'Vendors', 'finance.vendors.index', 'finance.vendors.*', 'bi-building', 16],
                ['challans', 'Challan Directory', 'challans.index', 'challans.*', 'bi-file-earmark-text', 30],
                ['payments', 'Fee Payments', 'payments.index', 'payments.*', 'bi-cash-coin', 40],
                ['banks', 'Banks', 'finance.banks.index', 'finance.banks.*', 'bi-bank', 50],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $menu = $this->menu($slug, $name, $route, $pattern, $icon, $sort, $finance);
                if ($slug === 'challans' && $menu->name === 'Fee Challans') $menu->update(['name' => $name]);
            }

            $this->menu('employees', 'Employees', 'facultyhr.index', 'facultyhr.*', 'bi-people', 10, $hr);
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
        app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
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

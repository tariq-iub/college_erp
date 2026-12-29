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
            // Top-level order: My Apps is third, placed by StudentPortalMenuSeeder. Slugs never change, because grants and other code use them.
            $this->menu('dashboard', 'Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2', 10);
            $library = $this->menu('data-library', 'Master Data', null, null, 'bi-collection', 20);
            $admissions = $this->menu('admissions', 'Admissions', null, null, 'bi-person-lines-fill', 40);
            $academics = $this->menu('academics', 'Academics', null, null, 'bi-mortarboard', 50);
            $this->menu('examinations', 'Examinations', null, null, 'bi-award', 60);
            $this->menu('library', 'Library', null, null, 'bi-book', 70);
            $finance = $this->menu('finance', 'Finance', 'finance.index', 'finance.index', 'bi-cash-stack', 80);
            $hr = $this->menu('faculty-hr', 'HRMIS', null, null, 'bi-person-workspace', 90);
            $this->menu('reports', 'Reports', 'reports.index', 'reports.*', 'bi-bar-chart', 100);
            $admin = $this->menu('administration', 'Administration', null, null, 'bi-shield-lock', 110);
            foreach ([
                ['admission-inquiries', 'Admission Inquiry', 'admission-inquiries', 'bi-clipboard-check'],
                ['students', 'Students Directory', 'students', 'bi-people'],
                ['student-registration', 'Students Registration', 'registrations', 'bi-person-check'],
            ] as $index => [$slug, $name, $route, $icon]) {
                $admissionMenus[] = $this->menu($slug, $name, "$route.index", "$route.*", $icon, ($index + 1) * 10, $admissions);
            }
            // Admissions holds only these three. Anything else left under it is retired.
            Menu::where('parent_id', $admissions->id)->whereNotIn('id', collect($admissionMenus)->pluck('id'))->delete();
            if (! $admissionMenus[0]->trashed()) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator', 'admission-manager'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$admissionMenus[0]->id]));
            $this->call(StudentPortalMenuSeeder::class);
            // One My Apps parent for every role. The sidebar shows it to anyone granted a menu inside it.
            $apps = Menu::withTrashed()->where('slug', 'student-portal-apps')->firstOrFail();
            foreach ([
                ['my-classes', 'Classes', 'teaching.my.index', 'teaching.my.*', 'bi-easel', 80],
                ['my-payslips', 'Payslips', 'payroll.my.index', 'payroll.my.*', 'bi-receipt', 90],
                ['my-leave', 'Leaves', 'leave.my.index', 'leave.my.*', 'bi-calendar-minus', 100],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $this->menu($slug, $name, $route, $pattern, $icon, $sort, $apps);
            }

            foreach ([
                ['universities', 'University Listing', 'universities', 'bi-building'],
                ['academic-program-levels', 'Program Levels', 'academics.levels', 'bi-layers'],
                ['academic-faculties', 'Faculties', 'academics.faculties', 'bi-diagram-3'],
                ['academic-fee-heads', 'Fee Heads', 'academics.fee-heads', 'bi-tags'],
                ['academic-fee-templates', 'Fee Templates', 'academics.fee-templates', 'bi-receipt'],
                ['designations', 'Designations', 'designations', 'bi-person-badge'],
                ['student-document-types', 'Student Documents', 'student-document-types', 'bi-file-earmark-text'],
                ['expense-heads', 'Expense Heads', 'expense-heads', 'bi-wallet2'],
            ] as $index => [$slug, $name, $route, $icon]) {
                $this->menu($slug, $name, "$route.index", "$route.*", $icon, ($index + 2) * 10, $library);
            }
            // Between Student Documents and Expense Heads, without moving either.
            $employeeDocuments = $this->menu('employee-document-types', 'Employee Documents', 'employee-document-types.index', 'employee-document-types.*', 'bi-file-earmark-person', 85, $library);
            if (! $employeeDocuments->trashed()) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$employeeDocuments->id]));

            foreach ([
                ['academic-sessions', 'Sessions', 'sessions', 'bi-calendar3', 20],
                ['academic-programs', 'Programs', 'academics.programs', 'bi-book', 40],
                ['courses', 'Courses', 'courses', 'bi-book', 50],
                ['session-programs', 'Affiliated Programs', 'session-programs', 'bi-journal-check', 60],
                ['study-plans', 'Study Plans', 'study-plans', 'bi-diagram-3', 70],
            ] as [$slug, $name, $route, $icon, $sort]) {
                $this->menu($slug, $name, "$route.index", "$route.*", $icon, $sort, $academics);
            }

            foreach ([
                ['finance-overview', 'Finance Overview', 'finance.index', 'finance.index', 'bi-speedometer2', 10],
                ['banks', 'Banks', 'finance.banks.index', 'finance.banks.*', 'bi-bank', 20],
                ['student-ledgers', 'Student Ledgers', 'finance.ledgers.index', 'finance.ledgers.*', 'bi-journal-text', 30],
                ['challans', 'Challan Directory', 'challans.index', 'challans.*', 'bi-file-earmark-text', 40],
                ['vendors', 'Vendors', 'finance.vendors.index', 'finance.vendors.*', 'bi-building', 50],
                ['expense-management', 'Expense Management', 'finance.expenses.index', 'finance.expenses.*', 'bi-receipt', 60],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $this->menu($slug, $name, $route, $pattern, $icon, $sort, $finance);
            }

            $this->menu('employees', 'Employees', 'facultyhr.index', 'facultyhr.*', 'bi-people', 10, $hr);
            $this->menu('employee-attendance', 'Employee Attendance', 'attendance.index', 'attendance.*', 'bi-calendar-check', 30, $hr);

            foreach ([
                ['users', 'Users', 'admin.users.index', 'admin.users.*', 'bi-people', 10],
                ['roles', 'Roles', 'admin.roles.index', 'admin.roles.*', 'bi-person-badge', 20],
                ['menus', 'Menus', 'admin.menus.index', 'admin.menus.*', 'bi-list-nested', 30],
                ['activity-logs', 'Activity Logs', 'admin.activity-logs.index', 'admin.activity-logs.*', 'bi-clock-history', 40],
                ['settings', 'Settings', 'admin.settings.index', 'admin.settings.*', 'bi-gear', 50],
                ['support-tickets', 'Support Tickets', 'admin.support-tickets.index', 'admin.support-tickets.*', 'bi-chat-dots', 55],
                ['announcements', 'News & Announcements', 'admin.announcements.index', 'admin.announcements.*', 'bi-megaphone', 57],
                ['official-correspondence', 'Official Correspondence', 'official-correspondence.index', 'official-correspondence.*', 'bi-envelope-paper', 60],
            ] as [$slug, $name, $route, $pattern, $icon, $sort]) {
                $this->menu($slug, $name, $route, $pattern, $icon, $sort, $admin);
            }
            Menu::where('slug', 'institutions')->update(['is_active' => false, 'is_visible' => false, 'route_name' => null, 'route_pattern' => null]);
            $settings = Menu::where('slug', 'settings')->first();
            if ($settings) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$settings->id]));
            $letters = Menu::where('slug', 'official-correspondence')->first();
            if ($letters) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$letters->id]));
            $supportTickets = Menu::where('slug', 'support-tickets')->first();
            if ($supportTickets) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$supportTickets->id]));
            $announcements = Menu::where('slug', 'announcements')->first();
            if ($announcements) \Modules\IdentityAccess\Models\Role::whereIn('slug', [config('rbac.super_admin_slug'), 'administrator'])->get()->each(fn ($role) => $role->menus()->syncWithoutDetaching([$announcements->id]));
        });
        app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
    }

    private function menu(string $slug, string $name, ?string $route, ?string $pattern, string $icon, int $sort, ?Menu $parent = null): Menu
    {
        $existing = Menu::withTrashed()->where('slug', $slug)->first();
        if ($existing?->trashed()) return $existing;

        return Menu::updateOrCreate(['slug' => $slug], [
            'parent_id' => $parent?->trashed() ? $existing?->parent_id : $parent?->id,
            'name' => $name, 'route_name' => $route, 'route_pattern' => $pattern,
            'route_parameters' => null, 'icon' => $icon, 'sort_order' => $sort,
            'is_active' => $existing?->is_active ?? true, 'is_visible' => $existing?->is_visible ?? true,
        ]);
    }
}

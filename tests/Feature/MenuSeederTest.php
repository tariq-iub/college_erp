<?php

namespace Tests\Feature;

use Database\Seeders\MenuSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class MenuSeederTest extends TestCase
{
    use RefreshDatabase;

    private const TOP_LEVEL = ['Dashboard', 'Master Data', 'My Apps', 'Admissions', 'Academics', 'Examinations', 'Library', 'Finance', 'HRMIS', 'Reports', 'Administration'];

    public function test_seeder_updates_existing_menus_and_finance_order_without_losing_grants(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(MenuSeeder::class);
        $role = Role::where('slug', 'finance-officer')->firstOrFail();
        $bank = Menu::where('slug', 'banks')->firstOrFail();
        $role->menus()->syncWithoutDetaching([$bank->id]);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', 'super-admin')->firstOrFail());
        $menuService = app(\Modules\IdentityAccess\Services\MenuService::class);
        $menuService->forUser($user);
        DB::table('menus')->where('id', $bank->id)->update(['name' => 'Old Banks', 'route_name' => 'old.route', 'route_pattern' => 'old.*', 'icon' => 'old-icon', 'parent_id' => null, 'sort_order' => 999]);
        $this->seed(MenuSeeder::class);
        $this->seed(RoleMenuSeeder::class);
        $this->assertSame($bank->id, Menu::where('slug', 'banks')->firstOrFail()->id);
        $this->assertTrue($role->menus()->whereKey($bank->id)->exists());
        $this->assertDatabaseHas('menus', ['id' => $bank->id, 'name' => 'Banks', 'route_name' => 'finance.banks.index', 'route_pattern' => 'finance.banks.*', 'icon' => 'bi-bank', 'sort_order' => 20]);
        $finance = Menu::where('slug', 'finance')->firstOrFail();
        $expected = ['Finance Overview', 'Banks', 'Bank Reconciliation', 'Student Ledgers', 'Semester Fees', 'Semester Billing', 'Challan Directory', 'Fee Clearance', 'Scholarships', 'Post Scholarships', 'Vendors', 'Expense Management'];
        $this->assertSame($expected, $finance->children()->pluck('name')->all());
        $tree = $menuService->forUser($user);
        $financeNode = $tree->firstWhere('slug', 'finance');
        $this->assertSame($expected, array_column($financeNode['children'], 'name'));
        foreach (['finance-overview', 'banks', 'student-ledgers', 'challans', 'vendors', 'expense-management'] as $slug) {
            $this->assertTrue($role->menus()->where('slug', $slug)->exists(), $slug);
        }
        foreach (Menu::whereNotNull('route_name')->where('is_active', true)->get() as $menu) {
            $route = Route::getRoutes()->getByName($menu->route_name);
            $this->assertNotNull($route, $menu->slug);
            $this->assertContains('GET', $route->methods(), $menu->slug);
            $this->assertTrue($menu->matchesRoute($menu->route_name), $menu->slug);
            $this->assertNotEmpty($menu->icon, $menu->slug);
        }
    }

    public function test_personal_menus_share_one_my_apps_parent_for_every_role(): void
    {
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        $apps = Menu::where('slug', 'student-portal-apps')->firstOrFail();
        $personal = Menu::whereIn('slug', ['my-classes', 'my-payslips', 'my-leave', 'student-portal-classes', 'student-portal-account']);
        $before = [(clone $personal)->pluck('id', 'slug')->all(), Menu::withTrashed()->count(), DB::table('menu_role')->count()];

        // An installation from before the menus were grouped.
        Menu::whereIn('slug', ['my-classes', 'my-payslips', 'my-leave'])->update(['parent_id' => null, 'sort_order' => 13]);
        foreach (['my-classes' => 'My Classes', 'my-payslips' => 'My Payslips', 'my-leave' => 'My Leave', 'student-portal-classes' => 'My Classes', 'student-portal-account' => 'My Account'] as $slug => $name) {
            Menu::where('slug', $slug)->update(['name' => $name]);
        }
        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);

        $this->assertSame($before, [(clone $personal)->pluck('id', 'slug')->all(), Menu::withTrashed()->count(), DB::table('menu_role')->count()]);
        $this->assertSame(['My Apps'], Menu::withTrashed()->where('name', 'like', 'My %')->pluck('name')->all());
        $this->assertSame([$apps->id], (clone $personal)->distinct()->pluck('parent_id')->all());

        $staff = ['Classes', 'Payslips', 'Leaves'];
        foreach (['super-admin' => $staff, 'administrator' => $staff, 'teacher' => $staff, 'employee' => ['Payslips', 'Leaves'], 'finance-officer' => null,
            'student' => ['Classes', 'Certificates', 'Library', 'Account', 'Fee Ledger', 'Challans', 'Study Plan', 'Results', 'Support Tickets', 'News & Announcements']] as $slug => $expected) {
            $user = User::factory()->create();
            $user->roles()->attach(Role::where('slug', $slug)->firstOrFail());
            $tree = app(\Modules\IdentityAccess\Services\MenuService::class)->forUser($user);
            $node = $tree->firstWhere('slug', 'student-portal-apps');
            $this->assertSame($expected, $node ? array_column($node['children'], 'name') : null, $slug);
            if ($slug === 'administrator') {
                $this->assertSame(self::TOP_LEVEL, $tree->pluck('name')->all());
            }
        }
    }

    public function test_the_top_level_is_renamed_and_reordered_in_place(): void
    {
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('slug', 'administrator')->firstOrFail());
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $role->menus()->syncWithoutDetaching(Menu::whereIn('slug', ['data-library', 'library-books', 'employees'])->pluck('id'));
        $children = fn () => Menu::whereNotNull('parent_id')->orderBy('id')->get(['id', 'parent_id', 'slug', 'name', 'route_name', 'route_pattern', 'sort_order'])->toArray();
        $before = [$children(), Menu::withTrashed()->pluck('id', 'slug')->all(), DB::table('menu_role')->orderBy('menu_id')->orderBy('role_id')->get(['menu_id', 'role_id'])->toArray()];

        $admissions = Menu::where('slug', 'admissions')->firstOrFail();
        $this->assertSame(['Admission Inquiries', 'Admission Applications', 'Student Directory', 'Student Registration'], $admissions->children()->pluck('name')->all());

        // The names and order of an installation from before this change.
        foreach (['students' => 10, 'admission-applications' => 15, 'student-registration' => 20, 'admission-inquiries' => 30] as $slug => $sort) {
            Menu::where('slug', $slug)->update(['sort_order' => $sort]);
        }
        foreach (['student-portal-apps' => ['My Apps', 12], 'data-library' => ['Data Library', 14], 'academics' => ['Academics', 15], 'examinations' => ['Examinations', 17], 'admissions' => ['Admissions', 18],
            'finance' => ['Finance', 20], 'faculty-hr' => ['Faculty and HR', 25], 'library' => ['Library', 27], 'reports' => ['Reports', 30], 'administration' => ['Administration', 90]] as $slug => [$name, $sort]) {
            Menu::where('slug', $slug)->update(['name' => $name, 'sort_order' => $sort]);
        }
        $menus = app(\Modules\IdentityAccess\Services\MenuService::class);
        app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetAll();
        $this->assertSame('My Apps', $menus->forUser($user)[1]['name']);

        // The cached sidebar changes as soon as the seeder has run, and a second run changes nothing.
        $this->seed(MenuSeeder::class);
        $this->assertSame(self::TOP_LEVEL, $menus->forUser($user)->pluck('name')->all());
        $this->seed(MenuSeeder::class);
        $this->assertEquals($before, [$children(), Menu::withTrashed()->pluck('id', 'slug')->all(), DB::table('menu_role')->orderBy('menu_id')->orderBy('role_id')->get(['menu_id', 'role_id'])->toArray()]);

        $viewer = User::factory()->create();
        $viewer->roles()->attach($role);
        $this->assertSame(['Dashboard', 'Master Data', 'Library', 'HRMIS', 'Reports'], $menus->forUser($viewer)->pluck('name')->all());
    }

    public function test_retired_finance_menus_are_absent_before_and_after_seeding(): void
    {
        foreach (['payments', 'enrollments'] as $slug) {
            $this->assertDatabaseMissing('menus', ['slug' => $slug]);
        }
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        foreach (['payments', 'enrollments'] as $slug) {
            $this->assertDatabaseMissing('menus', ['slug' => $slug]);
        }
    }

    public function test_database_seeder_runs_the_consolidated_menu_seeder(): void
    {
        $this->seed(DatabaseSeeder::class);
        $count = Menu::withTrashed()->count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($count, Menu::withTrashed()->count());
        $this->assertDatabaseHas('menus', ['slug' => 'employees', 'route_name' => 'facultyhr.index']);
        $this->assertDatabaseHas('menus', ['slug' => 'challans', 'name' => 'Challan Directory']);
        $this->assertDatabaseMissing('menus', ['slug' => 'enrollments', 'route_name' => 'enrollments.index']);
    }

    public function test_menu_seeder_covers_directories_and_preserves_ids_and_grants(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(MenuSeeder::class);
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $menu = Menu::where('slug', 'academic-programs')->firstOrFail();
        $role->menus()->syncWithoutDetaching([$menu->id]);
        $id = $menu->id;
        $count = Menu::withTrashed()->count();

        $this->seed(MenuSeeder::class);
        $this->seed(RoleMenuSeeder::class);

        $this->assertSame($count, Menu::withTrashed()->count());
        $this->assertSame($id, Menu::where('slug', 'academic-programs')->firstOrFail()->id);
        $this->assertTrue($role->menus()->whereKey($id)->exists());
        foreach (['settings', 'universities', 'academic-program-levels', 'academic-faculties', 'academic-fee-heads', 'academic-fee-templates', 'academic-programs', 'academic-sessions', 'session-programs', 'students', 'employees', 'designations', 'challans', 'banks', 'users', 'roles', 'menus', 'activity-logs'] as $slug) {
            $entry = Menu::where('slug', $slug)->firstOrFail();
            $this->assertTrue(Route::has($entry->route_name), $slug);
        }
        $this->assertSame('administration', Menu::where('slug', 'settings')->firstOrFail()->parent->slug);
        $this->assertSame('data-library', Menu::where('slug', 'designations')->firstOrFail()->parent->slug);
        $this->assertSame('academics', Menu::where('slug', 'academic-programs')->firstOrFail()->parent->slug);
    }

    public function test_seeder_does_not_restore_deleted_menus_or_overwrite_customizations(): void
    {
        $this->seed(MenuSeeder::class);
        $menu = Menu::where('slug', 'students')->firstOrFail();
        $menu->update(['name' => 'Custom Students', 'is_visible' => false]);
        $menu->delete();
        $this->seed(MenuSeeder::class);
        $menu->refresh();
        $this->assertTrue($menu->trashed());
        $this->assertSame('Custom Students', $menu->name);
        $this->assertFalse($menu->is_visible);
    }

    public function test_designation_menu_is_moved_without_changing_its_grants(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(MenuSeeder::class);
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $menu = Menu::where('slug', 'designations')->firstOrFail();
        $menu->update(['parent_id' => Menu::where('slug', 'faculty-hr')->firstOrFail()->id]);
        $role->menus()->syncWithoutDetaching([$menu->id]);

        $this->seed(MenuSeeder::class);

        $this->assertSame('data-library', $menu->fresh()->parent->slug);
        $this->assertTrue($role->menus()->whereKey($menu->id)->exists());
    }

    public function test_academics_menu_labels_and_order_update_without_losing_grants(): void
    {
        $this->seed(RoleSeeder::class);
        $this->seed(MenuSeeder::class);
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $session = Menu::where('slug', 'academic-sessions')->firstOrFail();
        $affiliated = Menu::where('slug', 'session-programs')->firstOrFail();
        $programs = Menu::where('slug', 'academic-programs')->firstOrFail();
        $role->menus()->syncWithoutDetaching([$session->id, $affiliated->id]);
        $session->update(['name' => 'Academic Sessions', 'sort_order' => 40]);
        $affiliated->update(['name' => 'Session Programs']);
        $programs->update(['sort_order' => 20]);

        $this->seed(MenuSeeder::class);

        $this->assertSame('Sessions', $session->fresh()->name);
        $this->assertSame('Affiliated Programs', $affiliated->fresh()->name);
        $this->assertLessThan($programs->fresh()->sort_order, $session->fresh()->sort_order);
        $this->assertLessThan($affiliated->fresh()->sort_order, $programs->fresh()->sort_order);
        $this->assertSame(['academic-sessions', 'academic-programs', 'courses', 'session-programs', 'study-plans', 'student-semesters', 'class-allocation', 'timetable', 'certificates', 'student-clearance', 'certificate-types'], Menu::where('slug', 'academics')->firstOrFail()->children()->pluck('slug')->all());
        $this->assertTrue($role->menus()->whereKey($session->id)->exists());
        $this->assertTrue($role->menus()->whereKey($affiliated->id)->exists());
    }
}

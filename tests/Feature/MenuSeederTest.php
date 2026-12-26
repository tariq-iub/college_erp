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

    public function test_retired_fee_payments_menu_is_removed_without_reseeding(): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $menu = Menu::create(['slug' => 'payments', 'name' => 'Fee Payments', 'route_name' => 'payments.index', 'is_active' => true, 'is_visible' => true]);
        $role->menus()->attach($menu);
        $migration = require base_path('Modules/FinanceAccounting/database/migrations/2026_12_11_000002_remove_fee_payments_menu.php');
        $migration->up();
        $this->assertSoftDeleted('menus', ['id' => $menu->id]);
        $this->assertDatabaseMissing('menu_role', ['menu_id' => $menu->id, 'role_id' => $role->id]);
        $this->seed(MenuSeeder::class);
        $this->assertFalse(Menu::where('slug', 'payments')->exists());
    }

    public function test_retired_fee_package_menu_is_hidden_and_its_grants_are_removed(): void
    {
        $this->seed(RoleSeeder::class);
        $role = Role::where('slug', 'report-viewer')->firstOrFail();
        $menu = Menu::create(['slug' => 'enrollments', 'name' => 'Manage Fee Package', 'route_name' => 'enrollments.index', 'is_active' => true, 'is_visible' => true]);
        $role->menus()->attach($menu);
        $migration = require base_path('Modules/FinanceAccounting/database/migrations/2026_12_09_000002_remove_manage_fee_package_menu.php');
        $migration->up();
        $this->assertSoftDeleted('menus', ['id' => $menu->id]);
        $this->assertDatabaseMissing('menu_role', ['menu_id' => $menu->id, 'role_id' => $role->id]);
        $this->seed(MenuSeeder::class);
        $this->assertFalse(Menu::where('slug', 'enrollments')->exists());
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

<?php

namespace Tests\Feature;

use Database\Seeders\MenuSeeder;
use Database\Seeders\DatabaseSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class MenuSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_runs_the_consolidated_menu_seeder(): void
    {
        $this->seed(DatabaseSeeder::class);
        $count = Menu::withTrashed()->count();
        $this->seed(DatabaseSeeder::class);

        $this->assertSame($count, Menu::withTrashed()->count());
        $this->assertDatabaseHas('menus', ['slug' => 'employees', 'route_name' => 'facultyhr.index']);
        $this->assertDatabaseHas('menus', ['slug' => 'enrollments', 'route_name' => 'enrollments.index']);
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
        foreach (['institutions', 'universities', 'academic-program-levels', 'academic-faculties', 'academic-fee-heads', 'academic-fee-templates', 'academic-programs', 'academic-sessions', 'session-programs', 'students', 'employees', 'designations', 'enrollments', 'challans', 'payments', 'users', 'roles', 'menus', 'activity-logs'] as $slug) {
            $entry = Menu::where('slug', $slug)->firstOrFail();
            $this->assertTrue(Route::has($entry->route_name), $slug);
        }
        $this->assertSame('data-library', Menu::where('slug', 'institutions')->firstOrFail()->parent->slug);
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
}

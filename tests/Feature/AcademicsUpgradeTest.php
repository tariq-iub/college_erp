<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AcademicsUpgradeTest extends TestCase
{
    use RefreshDatabase;

    public function test_upgrade_removes_retired_records_and_preserves_renamed_menu_access(): void
    {
        $academics = Menu::firstOrCreate(['slug' => 'academics'], ['name' => 'Academics']);
        $oldMenu = Menu::create([
            'name' => 'Affiliation Programs', 'slug' => 'affiliation-programs',
            'route_name' => 'affiliation-programs.index', 'route_pattern' => 'affiliation-programs.*',
        ]);
        $retired = Menu::create([
            'name' => 'Academic Structure', 'slug' => 'academic-structure',
            'route_name' => 'academic-structure.index', 'route_pattern' => 'academic-structure.*',
        ]);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Program Manager', 'slug' => 'program-manager', 'is_active' => true]);
        $role->menus()->attach([$oldMenu->id, $retired->id]);
        $user->roles()->attach($role);
        $this->assertTrue($user->canAccessRoute('affiliation-programs.index'));
        $this->assertFalse($user->canAccessRoute('academics.affiliated-programs.index'));

        foreach (['academic_years', 'academic_cohorts', 'academic_semester_schedules'] as $table) {
            Schema::create($table, fn ($blueprint) => $blueprint->id());
        }
        DB::table('activity_log')->insert([
            'description' => 'Program created.',
            'subject_type' => 'Modules\\AffiliationPrograms\\Models\\Program',
            'subject_id' => 1,
        ]);

        $migration = require database_path('migrations/2026_11_13_100000_transition_to_academics_module.php');
        $migration->up();
        $migration->up();

        $this->assertDatabaseHas('menus', [
            'id' => $oldMenu->id, 'slug' => 'affiliated-programs', 'parent_id' => $academics->id,
            'route_name' => 'academics.affiliated-programs.index', 'route_pattern' => 'academics.affiliated-programs.*',
        ]);
        $this->assertDatabaseHas('menu_role', ['menu_id' => $oldMenu->id, 'role_id' => $role->id]);
        $this->assertDatabaseMissing('menus', ['id' => $retired->id]);
        $this->assertDatabaseMissing('menu_role', ['menu_id' => $retired->id]);
        $this->assertDatabaseHas('activity_log', ['subject_type' => 'Modules\\Academics\\Models\\Program']);
        $this->assertFalse(Schema::hasTable('academic_years'));
        $this->assertFalse(Schema::hasTable('academic_cohorts'));
        $this->assertFalse(Schema::hasTable('academic_semester_schedules'));
        $this->assertTrue($user->canAccessRoute('academics.affiliated-programs.index'));
        $this->assertFalse($user->canAccessRoute('affiliation-programs.index'));
    }
}

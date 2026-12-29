<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademicsMenuSeeder;
use Database\Seeders\ProgramLevelSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\DataLibrary\Models\University;
use Tests\TestCase;

class UniversityManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_university_routes_require_menu_permission_and_support_crud(): void
    {
        $this->seed(AcademicsMenuSeeder::class);
        $this->seed(\Database\Seeders\DataLibraryMenuSeeder::class);
        $user = User::factory()->create();
        $this->actingAs($user)->get(route('universities.index'))->assertForbidden();
        $role = Role::create(['name' => 'University manager', 'slug' => 'university-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'universities')->firstOrFail());
        $user->roles()->attach($role);
        app(\Modules\IdentityAccess\Services\RbacCacheService::class)->forgetUser($user);
        $data = ['name' => 'University', 'code' => 'UNI', 'website' => 'https://university.example', 'email' => 'office@university.example', 'city' => 'Lahore', 'country' => 'Pakistan', 'is_active' => 1];
        $this->post(route('universities.store'), $data)->assertRedirect(route('universities.index'));
        $university = University::firstOrFail();
        $this->get(route('universities.index'))->assertOk()->assertSee('office@university.example');
        $university->forceFill(['created_at' => '2026-03-04 15:06:00'])->save();
        $this->get(route('universities.index'))->assertSeeInOrder(['Status</th>', 'Created</th>', 'Actions</th>', '04-03-2026', '15:06'], false);
        University::whereKey($university->id)->toBase()->update(['created_at' => null]);
        $this->get(route('universities.index'))->assertOk()->assertSee('<span class="text-secondary">—</span>', false);
        $this->get(route('universities.index', ['search' => 'nothing-like-this']))->assertOk()->assertSee('colspan="7"', false);
        $this->assertDatabaseCount('institutions', 0);
        $this->assertDatabaseCount('affiliations', 0);
        $this->get(route('universities.edit', $university))->assertOk();
        $this->put(route('universities.update', $university), array_merge($data, ['name' => 'Updated']))->assertRedirect();
        $this->delete(route('universities.destroy', $university))->assertRedirect();
        $this->assertSoftDeleted('universities', ['id' => $university->id]);
        $this->get(route('universities.index', ['show_deleted' => 1]))->assertOk()->assertSee('Restore University');
        $this->post(route('universities.restore', $university->id))->assertRedirect();
        $this->assertNotSoftDeleted('universities', ['id' => $university->id]);
    }

    public function test_program_levels_seed_idempotently(): void
    {
        $this->seed(ProgramLevelSeeder::class);
        $this->seed(ProgramLevelSeeder::class);
        $this->assertDatabaseCount('program_levels', 9);
    }
}

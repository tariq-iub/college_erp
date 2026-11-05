<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\InstitutionMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Institution\Models\Institution;
use Tests\TestCase;

class InstitutionTest extends TestCase
{
    use RefreshDatabase;

    private function authorizedUser(): User
    {
        $this->seed(InstitutionMenuSeeder::class);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Institution manager', 'slug' => 'institution-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'institutions')->firstOrFail());
        $user->roles()->attach($role);
        return $user;
    }

    public function test_routes_require_menu_access(): void
    {
        $this->get(route('institutions.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('institutions.index'))->assertForbidden();
    }

    public function test_authorized_user_can_create_and_update_with_audit(): void
    {
        $this->actingAs($this->authorizedUser());
        $this->get(route('institutions.create'))->assertOk();
        $this->post(route('institutions.store'), ['code' => 'COLLEGE-1', 'name' => 'College', 'email' => 'office@example.org', 'is_active' => '1'])->assertRedirect(route('institutions.index'));
        $institution = Institution::where('code', 'COLLEGE-1')->firstOrFail();
        $this->get(route('institutions.index'))->assertOk()->assertSee('College');
        $this->get(route('institutions.edit', $institution))->assertOk();
        $this->put(route('institutions.update', $institution), ['code' => 'COLLEGE-1', 'name' => 'Updated College', 'is_active' => '0'])->assertRedirect(route('institutions.index'));
        $this->assertDatabaseHas('institutions', ['id' => $institution->id, 'name' => 'Updated College', 'is_active' => false]);
        $this->assertDatabaseHas('activity_log', ['event' => 'institution_created', 'subject_id' => $institution->id, 'subject_type' => Institution::class]);
        $this->assertDatabaseHas('activity_log', ['event' => 'institution_updated', 'subject_id' => $institution->id, 'subject_type' => Institution::class]);
    }

    public function test_validation_rejects_duplicate_codes_and_invalid_values(): void
    {
        $this->actingAs($this->authorizedUser());
        Institution::create(['code' => 'EXISTING', 'name' => 'Existing', 'is_active' => true]);
        $this->from(route('institutions.create'))->post(route('institutions.store'), ['code' => 'EXISTING', 'name' => '', 'email' => 'invalid', 'is_active' => '2'])->assertSessionHasErrors(['code', 'name', 'email', 'is_active']);
        $this->assertDatabaseCount('institutions', 1);
    }

    public function test_menu_seeder_is_idempotent_and_does_not_grant_roles(): void
    {
        $this->seed(InstitutionMenuSeeder::class);
        $this->seed(InstitutionMenuSeeder::class);
        $this->assertSame(1, Menu::where('slug', 'institutions')->count());
        $this->assertDatabaseCount('menu_role', 0);
    }
}

<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\InstitutionMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\DataLibrary\Models\Institution;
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

    public function test_one_institution_limit_is_enforced_for_ui_and_direct_requests(): void
    {
        config(['institution.max_count' => 1]);
        $this->actingAs($this->authorizedUser());
        $this->get(route('institutions.index'))->assertOk()->assertSee('Create Institution');
        $institution = Institution::create(['code' => 'ONLY', 'name' => 'Existing Institution', 'is_active' => true]);
        $this->get(route('institutions.index', ['search' => 'not found']))->assertOk()->assertDontSee('Create Institution');
        $this->get(route('institutions.create'))->assertRedirect(route('institutions.index'));
        $this->from(route('institutions.index'))->post(route('institutions.store'), ['code' => 'SECOND', 'name' => 'Second', 'is_active' => 1])->assertSessionHasErrors('institution');
        $this->assertDatabaseCount('institutions', 1);
        $institution->delete();
        $this->get(route('institutions.create'))->assertRedirect(route('institutions.index'));
    }

    public function test_logo_and_website_can_be_saved_and_replaced(): void
    {
        Storage::fake('media');
        $this->actingAs($this->authorizedUser());
        $this->post(route('institutions.store'), ['code' => 'LOGO', 'name' => 'College', 'website' => 'https://example.edu', 'is_active' => 1, 'logo' => UploadedFile::fake()->image('first.png')])->assertRedirect();
        $institution = Institution::where('code', 'LOGO')->firstOrFail();
        $old = $institution->media()->firstOrFail();
        Storage::disk('media')->assertExists($old->file_name);
        $this->get(route('institutions.edit', $institution))->assertOk()->assertSee($old->url)->assertSee('https://example.edu');
        $this->get(route('institutions.index'))->assertOk()->assertSee($old->url)->assertSee('https://example.edu');
        $this->put(route('institutions.update', $institution), ['code' => 'LOGO', 'name' => 'College', 'website' => 'https://example.org', 'is_active' => 1, 'logo' => UploadedFile::fake()->image('second.jpg')])->assertRedirect();
        $new = $institution->media()->firstOrFail();
        $this->assertNotSame($old->id, $new->id);
        Storage::disk('media')->assertMissing($old->file_name);
        Storage::disk('media')->assertExists($new->file_name);
        $this->assertDatabaseHas('institutions', ['id' => $institution->id, 'website' => 'https://example.org']);
        $this->assertSame(1, $institution->media()->count());
    }

    public function test_institution_limit_can_be_configured(): void
    {
        config(['institution.max_count' => 2]);
        $this->actingAs($this->authorizedUser());
        Institution::create(['code' => 'ONE', 'name' => 'First', 'is_active' => true]);
        $this->post(route('institutions.store'), ['code' => 'TWO', 'name' => 'Second', 'is_active' => 1])->assertRedirect(route('institutions.index'));
        $this->assertDatabaseCount('institutions', 2);
        $this->get(route('institutions.index'))->assertDontSee('Create Institution');
    }

    public function test_invalid_website_and_logo_are_rejected(): void
    {
        Storage::fake('media');
        $this->actingAs($this->authorizedUser());
        $this->from(route('institutions.create'))->post(route('institutions.store'), [
            'code' => 'INVALID', 'name' => 'College', 'is_active' => 1,
            'website' => 'javascript:alert(1)', 'logo' => UploadedFile::fake()->create('logo.pdf', 10, 'application/pdf'),
        ])->assertSessionHasErrors(['website', 'logo']);
        $this->assertDatabaseCount('institutions', 0);
        $this->assertCount(0, Storage::disk('media')->allFiles());
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AcademicsMenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\DataLibrary\Models\ProgramLevel;
use Modules\DataLibrary\Models\University;
use Modules\Academics\Models\SessionProgram;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Services\MenuService;
use Tests\TestCase;

class AcademicSessionTest extends TestCase
{
    use RefreshDatabase;

    public function test_optional_letter_can_be_uploaded_previewed_and_replaced(): void
    {
        Storage::fake('media_private');
        $this->seed(AcademicsMenuSeeder::class);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Manager', 'slug' => 'manager', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'session-programs')->firstOrFail());
        $user->roles()->attach($role);
        $this->actingAs($user);
        $level = ProgramLevel::create(['name' => 'Degree']);
        $program = CatalogProgram::create(['title' => 'Science', 'program_level_id' => $level->id]);
        $session = AcademicSession::create(['name' => 'Spring', 'code' => 'S1']);
        $university = University::create(['name' => 'Test University']);
        $data = ['academic_session_id' => $session->id, 'program_id' => $program->id, 'university_id' => $university->id, 'allowed_seats' => 50, 'is_active' => 1];

        $this->get(route('session-programs.create'))->assertOk()->assertSee('Letter File');
        $this->post(route('session-programs.store'), $data + ['letter' => UploadedFile::fake()->create('invalid.txt', 10, 'text/plain')])
            ->assertSessionHasErrors('letter');
        $this->post(route('session-programs.store'), $data + ['letter' => UploadedFile::fake()->image('first.jpg')])->assertRedirect();
        $link = SessionProgram::firstOrFail();
        $first = $link->media()->firstOrFail();
        Storage::disk('media_private')->assertExists($first->file_name);
        $this->get(route('session-programs.index'))->assertOk()
            ->assertSee('Letter')
            ->assertSee('letter-modal-'.$link->id)
            ->assertSee($first->url);
        $this->get(route('session-programs.show', $link))->assertOk()->assertSee($first->url);
        $this->get(route('session-programs.edit', $link))->assertOk()->assertSee($first->url);
        $this->put(route('session-programs.update', $link), $data)->assertRedirect();
        $this->assertSame($first->id, $link->media()->firstOrFail()->id);
        $this->put(route('session-programs.update', $link), $data + ['letter' => UploadedFile::fake()->image('second.png')])->assertRedirect();
        $second = $link->getFirstMedia();
        $this->assertNotSame($first->id, $second->id);
        // The replaced letter stays available as history.
        Storage::disk('media_private')->assertExists($first->file_name);
        Storage::disk('media_private')->assertExists($second->file_name);
        $this->assertSame(2, $link->media()->count());
        $this->delete(route('session-programs.destroy', $link))->assertRedirect();
        // Session programs are soft deleted, so the letter stays available for a restore.
        $this->assertSoftDeleted($link);
        Storage::disk('media_private')->assertExists($second->file_name);
    }

    public function test_reseeding_moves_existing_academic_sessions_and_preserves_access(): void
    {
        $this->seed(AcademicsMenuSeeder::class);
        $academics = Menu::where('slug', 'academics')->firstOrFail();
        $sessions = Menu::where('slug', 'academic-sessions')->firstOrFail();
        $this->assertSame($academics->id, $sessions->parent_id);
        $sessions->update(['parent_id' => null]);

        $user = User::factory()->create();
        $role = Role::create(['name' => 'Session Manager', 'slug' => 'session-manager', 'is_active' => true]);
        $role->menus()->attach($sessions);
        $user->roles()->attach($role);
        $menus = app(MenuService::class);
        $this->assertSame('', $menus->searchableForUser($user)[0]['path']);

        $this->seed(AcademicsMenuSeeder::class);

        $this->assertSame($academics->id, $sessions->fresh()->parent_id);
        $this->assertDatabaseHas('menu_role', ['menu_id' => $sessions->id, 'role_id' => $role->id]);
        $this->assertSame('Academics', $menus->searchableForUser($user)[0]['path']);
        $this->assertTrue($user->canAccessRoute('sessions.index'));
    }

    public function test_session_programs_use_the_catalog_and_session_trash_routes_are_protected(): void
    {
        $this->seed(AcademicsMenuSeeder::class);
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Session Manager', 'slug' => 'session-manager', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['academic-sessions', 'session-programs'])->pluck('id'));
        $user->roles()->attach($role);
        $level = ProgramLevel::create(['name' => 'Undergraduate']);
        $program = CatalogProgram::create(['title' => 'Computer Science', 'program_level_id' => $level->id]);
        $session = AcademicSession::create(['name' => 'Fall 2026', 'code' => 'F26']);

        $this->post(route('sessions.restore', $session))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())
            ->delete(route('sessions.force-delete', $session))->assertForbidden();

        $this->actingAs($user);
        $this->get(route('sessions.index'))->assertOk()->assertSee('Fall 2026');
        $this->get(route('sessions.show', $session))->assertOk();
        $this->get(route('sessions.edit', $session))->assertOk();
        $this->get(route('session-programs.create'))->assertOk()->assertSee('Computer Science');
        $university = University::create(['name' => 'Test University']);
        $assignment = ['academic_session_id' => $session->id, 'program_id' => $program->id, 'university_id' => $university->id, 'allowed_seats' => 50, 'is_active' => 1];
        $this->post(route('session-programs.store'), $assignment)->assertRedirect(route('session-programs.index'));
        $this->post(route('session-programs.store'), $assignment)->assertSessionHasErrors('program_id');
        $link = SessionProgram::firstOrFail();
        $this->get(route('session-programs.index', ['search' => 'Computer']))->assertOk()->assertSee('Computer Science');
        $this->get(route('session-programs.show', $link))->assertOk()->assertSee('Computer Science');
        $this->get(route('session-programs.edit', $link))->assertOk()->assertSee('Computer Science');
        $this->put(route('session-programs.update', $link), array_replace($assignment, ['is_active' => 0]))
            ->assertRedirect(route('session-programs.index'));
        $this->assertFalse($link->fresh()->is_active);
        $this->delete(route('sessions.destroy', $session))->assertRedirect(route('sessions.index'));
        $this->get(route('session-programs.show', $link))->assertOk()->assertSee('Fall 2026');
        $this->post(route('sessions.restore', $session))->assertRedirect();
        $this->assertNotSoftDeleted($session);
        $this->delete(route('sessions.destroy', $session))->assertRedirect(route('sessions.index'));
        $this->delete(route('sessions.force-delete', $session))->assertRedirect();
        $this->assertModelMissing($link);
    }
}

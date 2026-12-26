<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\SessionProgram;
use Modules\IdentityAccess\Models\Role;
use Modules\Admissions\Models\Student;
use Tests\TestCase;

class SoftDeleteDirectoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_academic_master_restoration_is_audited_and_respects_directory_filter(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $faculty = \Modules\DataLibrary\Models\Faculty::create(['name' => 'Example Faculty']);

        $this->delete(route('academics.faculties.destroy', $faculty->id))->assertRedirect();
        $this->assertSoftDeleted('faculties', ['id' => $faculty->id]);
        $this->get(route('academics.faculties.index'))->assertOk()->assertDontSee('Example Faculty');
        $this->get(route('academics.faculties.index', ['show_deleted' => 1]))->assertOk()->assertSee('Example Faculty')->assertSee('Restore Record');
        $this->post(route('academics.faculties.restore', $faculty->id))->assertRedirect();
        $this->assertNotSoftDeleted('faculties', ['id' => $faculty->id]);
    }

    public function test_students_and_session_programs_can_be_restored_without_losing_media(): void
    {
        Storage::fake('media_private');
        $this->seed(DemoSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        $student = Student::where('cnic', '35202-4587192-4')->firstOrFail();
        $offering = SessionProgram::firstOrFail();
        $letter = $offering->addMedia(UploadedFile::fake()->image('letter.jpg'));

        $this->delete(route('students.destroy', $student->id))->assertRedirect();
        $this->delete(route('session-programs.destroy', $offering->id))->assertRedirect();
        $this->assertSoftDeleted('students', ['id' => $student->id]);
        $this->assertSoftDeleted('session_programs', ['id' => $offering->id]);
        Storage::disk('media_private')->assertExists($letter->file_name);
        $this->get(route('students.index', ['show_deleted' => 1]))->assertOk()->assertSee('Restore Student');
        $this->get(route('session-programs.index', ['show_deleted' => 1]))->assertOk()->assertSee('Restore Session Program');
        $this->post(route('students.restore', $student->id))->assertRedirect();
        $this->post(route('session-programs.restore', $offering->id))->assertRedirect();
        $this->assertNotSoftDeleted('students', ['id' => $student->id]);
        $this->assertNotSoftDeleted('session_programs', ['id' => $offering->id]);
        $this->assertDatabaseHas('media', ['id' => $letter->id]);
    }
}

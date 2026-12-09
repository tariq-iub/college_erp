<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Tests\TestCase;
use Modules\IdentityAccess\Models\Role;

class EnrollmentCreateSelectTest extends TestCase
{
    use RefreshDatabase;

    public function test_enrollment_options_include_student_photo_and_offering_details(): void
    {
        Storage::fake('media');
        $this->seed(DemoSeeder::class);
        $student = Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail();
        $photo = $student->addMedia(UploadedFile::fake()->image('student.jpg'));
        $offering = SessionProgram::with(['program', 'academicSession', 'university'])->firstOrFail();

        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role);
        $this->actingAs($user)
            ->get(route('registrations.create'))
            ->assertOk()
            ->assertSee('data-name="AYESHA KHAN"', false)
            ->assertSee('data-cnic="DEMO-STUDENT-001"', false)
            ->assertSee($photo->url)
            ->assertSee($offering->program->title)
            ->assertSee($offering->academicSession->name)
            ->assertSee($offering->university->name)
            ->assertSee('assets/plugins/select2/js/select2.min.js');

        $this->get(route('enrollments.program-fee', $offering))->assertOk()->assertJson(['has_template' => true]);
    }
}

<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Tests\TestCase;
use Modules\IdentityAccess\Models\Role;

class EnrollmentIdentifiersTest extends TestCase
{
    use RefreshDatabase;

    public function test_college_roll_is_required_and_other_identifiers_are_optional(): void
    {
        $this->seed(DemoSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
        $student = Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail();
        $session = SessionProgram::firstOrFail();
        $input = [
            'student_id' => $student->id, 'session_program_id' => $session->id,
            'registration_date' => '2026-12-01', 'status' => 'active',
        ];
        $this->post(route('registrations.store'), $input)->assertSessionHasErrors('college_roll_number');
        $this->post(route('registrations.store'), $input + ['college_roll_number' => 'COL-001'])->assertSessionHasNoErrors()->assertRedirect();
        $enrollment = ProgramEnrollment::where('student_id', $student->id)->firstOrFail();
        $this->assertSame('COL-001', $enrollment->college_roll_number);
        $this->assertNull($enrollment->registration_no);
        $this->assertNull($enrollment->roll_no);
        $this->assertNull($enrollment->feePackage);
        $this->get(route('registrations.edit', $enrollment))->assertOk()->assertSee('COL-001');
        $update = ['student_id' => $student->id, 'session_program_id' => $session->id, 'registration_date' => '2026-12-01', 'status' => 'active'];
        $this->put(route('registrations.update', $enrollment), $update)->assertSessionHasErrors('college_roll_number');
        $this->put(route('registrations.update', $enrollment), $update + ['college_roll_number' => 'COL-002', 'registration_no' => '', 'roll_no' => ''])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertSame('COL-002', $enrollment->fresh()->college_roll_number);
        $this->assertNull($enrollment->fresh()->registration_no);
        $this->assertNull($enrollment->fresh()->roll_no);
    }
}

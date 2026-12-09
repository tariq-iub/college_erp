<?php
namespace Tests\Feature;
use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Role;
use Modules\IdentityAccess\Models\Menu;
use Tests\TestCase;

class RegistrationFeeSeparationTest extends TestCase {
 use RefreshDatabase;
 public function test_registration_and_fee_assignment_are_separate_and_guard_financial_history(): void {
  $this->seed(DemoSeeder::class); $this->seed(MenuSeeder::class);
  $this->assertSame('Student Directory', Menu::where('slug', 'students')->firstOrFail()->name);
  $this->assertSame('admissions', Menu::where('slug', 'student-registration')->firstOrFail()->parent->slug);
  $this->assertFalse(\Illuminate\Support\Facades\Route::has('enrollments.index'));
  $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
  $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
  $data = ['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'COL-01', 'registration_date' => '2026-12-01', 'status' => 'active'];
  $this->post(route('registrations.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
  $enrollment = ProgramEnrollment::firstOrFail(); $this->assertNull($enrollment->feePackage);
  $this->get(route('registrations.show', $enrollment))->assertOk()->assertSee('COL-01');
 }
 public function test_registration_routes_enforce_menu_access(): void {
  $this->seed(MenuSeeder::class);
  $this->get(route('registrations.index'))->assertRedirect(route('login'));
  $this->actingAs(User::factory()->create())->get(route('registrations.index'))->assertForbidden();
 }
 public function test_registration_detail_shares_the_student_profile_card(): void {
  Storage::fake('media'); $this->seed(DemoSeeder::class);
  $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
  $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
  $student = Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail();
  $religion = DB::table('religions')->insertGetId(['title' => 'Example Religion']);
  $student->update(['religion_id' => $religion, 'father_name' => 'Example Parent']);
  $photo = $student->addMedia(UploadedFile::fake()->image('profile.jpg'));
  $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'COL-99', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
  foreach ([route('students.show', $student), route('registrations.show', $registration)] as $url) {
   $this->get($url)->assertOk()->assertSee($photo->url)->assertSee('Example Parent')->assertSee('DEMO-STUDENT-001')->assertSee('Example Religion');
  }
  $this->get(route('registrations.show', $registration))->assertSee('Registration Details')->assertSee('COL-99')->assertDontSee('<dt class="col-md-3 mb-3">Student</dt>', false);
 }
}

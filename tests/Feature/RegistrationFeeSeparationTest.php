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
  $this->assertSame('Manage Fee Package', Menu::where('slug', 'enrollments')->firstOrFail()->name);
  $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
  $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
  $data = ['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'COL-01', 'registration_date' => '2026-12-01', 'status' => 'active'];
  $this->post(route('registrations.store'), $data)->assertSessionHasNoErrors()->assertRedirect();
  $enrollment = ProgramEnrollment::firstOrFail(); $this->assertNull($enrollment->feePackage);
  $this->get(route('enrollments.create'))->assertOk()->assertSee('COL-01')->assertDontSee('name="registration_no"', false);
  $payload = ['enrollment_id' => $enrollment->id, 'items' => [['fee_head_id' => FeeHead::firstOrFail()->id, 'amount' => 100, 'discount' => 20]]];
  $this->post(route('enrollments.store'), $payload)->assertSessionHasNoErrors()->assertRedirect();
  $package = $enrollment->fresh()->feePackage; $this->assertEquals(80, $package->net_amount);
  $this->post(route('enrollments.store'), $payload)->assertSessionHasErrors('enrollment_id');
  $item = $package->items()->firstOrFail();
  $this->put(route('enrollments.update', $enrollment), ['items' => [['id' => $item->id, 'amount' => 150, 'discount' => 25]]])->assertSessionHasNoErrors();
  $this->assertEquals(125, $package->fresh()->net_amount);
  $package->installments()->create(['installment_no' => 1, 'title' => 'First', 'due_date' => '2026-12-31', 'amount' => 125, 'paid_amount' => 0, 'status' => 'pending']);
  $this->put(route('enrollments.update', $enrollment), ['items' => [['id' => $item->id, 'amount' => 50, 'discount' => 0]]])->assertSessionHasErrors('items');
  $this->assertEquals(125, $package->fresh()->net_amount);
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
 public function test_fee_package_registration_options_include_profile_and_searchable_details(): void {
  Storage::fake('media'); $this->seed(DemoSeeder::class);
  $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
  $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
  $student = Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail();
  $photo = $student->addMedia(UploadedFile::fake()->image('profile.jpg'));
  $offering = SessionProgram::with(['program', 'academicSession'])->firstOrFail();
  $registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $offering->id, 'college_roll_number' => 'COL-SEARCH', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
  $this->from(route('enrollments.create'))->post(route('enrollments.store'), ['enrollment_id' => $registration->id])->assertSessionHasErrors('items');
  $this->get(route('enrollments.create'))->assertOk()
   ->assertSee('data-name="AYESHA KHAN"', false)->assertSee('data-roll="COL-SEARCH"', false)
   ->assertSee('data-program="'.$offering->program->title.'"', false)
   ->assertSee('data-academic-year="'.$offering->academicSession->name.'"', false)
   ->assertSee($photo->url)->assertSee('value="'.$registration->id.'"', false)->assertSee('selected', false);
 }
}

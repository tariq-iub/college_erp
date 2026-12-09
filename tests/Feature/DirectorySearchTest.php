<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Academics\Models\SessionProgram;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\FeePayment;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\Institution;
use Tests\TestCase;

class DirectorySearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_institution_directory_hides_the_deleted_toggle(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $institution = Institution::create(['name' => 'Example Institution', 'code' => 'INST-1', 'is_active' => true]);
        $institution->delete();

        $this->get(route('institutions.index', ['search' => 'Example']))->assertOk()->assertDontSee('Example Institution')->assertDontSee('Show Deleted');
        $this->get(route('institutions.index', ['search' => 'Example', 'show_deleted' => 1]))->assertOk()
            ->assertSee('Example Institution')->assertDontSee('Show Deleted')
            ->assertSee('name="show_deleted" value="1"', false)->assertSee('Restore Institution');
        $this->post(route('institutions.restore', $institution->id))->assertRedirect();
        $this->assertNotSoftDeleted('institutions', ['id' => $institution->id]);
    }

    public function test_search_filters_directories_and_preserves_pagination_parameters(): void
    {
        $this->seed(DemoSeeder::class);
        $this->seed(MenuSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        for ($i = 0; $i < 22; $i++) {
            Student::create(['first_name' => 'Searchable', 'last_name' => 'Student', 'father_name' => 'Parent', 'cnic' => 'FILTER-'.$i, 'dob' => '2000-01-01', 'gender' => 'Other']);
        }
        $this->get(route('students.index', ['search' => 'Searchable']))->assertOk()->assertSee('FILTER-0')->assertDontSee('DEMO-STUDENT-001')->assertSee('search=Searchable');
        $this->get(route('students.index', ['search' => 'Searchable', 'page' => 2]))->assertOk()->assertSee('Searchable');
        $this->get(route('universities.index', ['search' => 'Bahawalpur']))->assertOk()->assertSee('The Islamia University of Bahawalpur')->assertDontSee('University of Karachi');
        $this->get(route('academics.programs.index', ['search' => 'DEMO-BSCS']))->assertOk()->assertSee('BS Computer Science')->assertDontSee('BS Biology');
        $this->get(route('academics.fee-templates.index', ['search' => 'Demo Business']))->assertOk()->assertSee('Demo Business Fee Template')->assertDontSee('Demo Science Fee Template');
        $this->get(route('admin.roles.index', ['search' => 'Super Admin']))->assertOk()->assertSee('Super Admin');
    }

    public function test_menu_hierarchy_paginates_without_losing_its_search(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        for ($i = 0; $i < 12; $i++) Menu::create(['name' => 'Directory Test '.$i, 'slug' => 'directory-test-'.$i]);

        $this->get(route('admin.menus.index', ['search' => 'Directory Test']))->assertOk()->assertSee('menu groups')->assertSee('search=Directory');
        $this->get(route('admin.menus.index', ['search' => 'Directory Test', 'page' => 2]))->assertOk()->assertSee('Directory Test');
    }

    public function test_finance_and_hr_directories_render_their_searches(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        foreach (['facultyhr.index', 'designations.index', 'enrollments.index', 'challans.index', 'payments.index'] as $name) {
            $this->get(route($name, ['search' => 'Example']))->assertOk()->assertSee('name="search"', false);
        }
    }

    public function test_hr_directory_uses_existing_employee_grants_and_filters(): void
    {
        $this->seed(MenuSeeder::class);
        $role = Role::create(['name' => 'HR Officer', 'slug' => 'hr-officer', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'employees')->firstOrFail());
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $employee = \Modules\FacultyHR\Models\Employee::create(['name' => 'Example Employee', 'employee_code' => 'EMP-1', 'email' => 'employee@example.test', 'status' => 'active']);

        $this->assertSame(url('/hr'), route('facultyhr.index'));
        $this->actingAs($user)->get('/hr?search=Example&status=active')->assertOk()->assertSee('Example Employee')->assertSee('Created')->assertSee(route('facultyhr.edit', $employee));
        $employee->delete();
        $this->get('/hr?search=Example&status=active&show_deleted=1')->assertOk()->assertSee('Restore Employee')->assertSee('name="show_deleted" value="1"', false);
        $this->post(route('facultyhr.restore', $employee->id))->assertRedirect();
        $this->assertNotSoftDeleted($employee);
    }

    public function test_finance_directories_search_a_students_full_name(): void
    {
        $this->seed(DemoSeeder::class);
        $this->actingAs(User::factory()->create());
        $student = Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail();
        $enrollment = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'registration_no' => 'R-01', 'roll_no' => 'ROLL-01', 'college_roll_number' => 'COL-01', 'enrollment_date' => '2026-11-01', 'status' => 'active']);
        $enrollment->feePackage()->create(['gross_amount' => 100, 'discount_amount' => 0, 'net_amount' => 100, 'paid_amount' => 0, 'status' => 'unpaid']);
        $challan = $enrollment->challans()->create(['challan_no' => 'CH-01', 'issue_date' => '2026-11-01', 'due_date' => '2026-12-01']);
        $payment = FeePayment::create(['fee_challan_id' => $challan->id, 'program_enrollment_id' => $enrollment->id, 'receipt_no' => 'RC-01', 'payment_date' => '2026-11-01', 'amount' => 10, 'payment_method' => 'cash']);

        $this->get(route('enrollments.index', ['search' => 'Ayesha Khan']))->assertOk()
            ->assertSeeInOrder(['Student</th>', 'Roll / Registration</th>', 'Ayesha Khan', 'DEMO-STUDENT-001', 'COL-01', 'R-01', 'ROLL-01'], false)
            ->assertDontSee('>Reset</a>', false);
        $this->get(route('challans.index', ['search' => 'Ayesha Khan']))->assertOk()->assertSee('CH-01');
        $this->get(route('payments.index', ['search' => 'Ayesha Khan']))->assertOk()->assertSee('RC-01');
        $payment->delete();
        $this->get(route('payments.index', ['show_deleted' => 1, 'search' => 'Ayesha Khan']))->assertOk()->assertSee('RC-01')->assertSee('Deleted')->assertSee('aria-checked="true"', false);
    }

    public function test_fee_package_directory_shows_student_photo_and_fallback(): void
    {
        \Illuminate\Support\Facades\Storage::fake('media');
        $this->seed(DemoSeeder::class);
        $this->actingAs(User::factory()->create());
        $students = Student::orderBy('id')->limit(2)->get();
        $photo = $students[0]->addMedia(\Illuminate\Http\UploadedFile::fake()->image('student.jpg'));
        $session = SessionProgram::firstOrFail();
        foreach ($students as $index => $student) {
            $enrollment = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $session->id, 'college_roll_number' => 'PHOTO-'.$index, 'enrollment_date' => '2026-11-01', 'status' => 'active']);
            $enrollment->feePackage()->create(['gross_amount' => 100, 'discount_amount' => 0, 'net_amount' => 100, 'paid_amount' => 0, 'status' => 'unpaid']);
        }
        $this->get(route('enrollments.index'))->assertOk()->assertSee($photo->url)->assertSee('ti ti-user', false);
    }

    public function test_deleted_controls_on_hr_and_administration_directories(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $designation = \Modules\DataLibrary\Models\Designation::create(['title' => 'Deleted Lecturer', 'is_active' => true]);
        $designation->delete();
        $this->get(route('designations.index', ['show_deleted' => 1]))->assertOk()->assertSee('Restore Designation');
        $this->post(route('designations.restore', $designation->id))->assertRedirect();
        $this->assertNotSoftDeleted('designations', ['id' => $designation->id]);
        $deletedRole = Role::create(['name' => 'Retired Role', 'slug' => 'retired-role', 'is_active' => true]);
        $deletedRole->delete();
        $this->get(route('admin.roles.index', ['show_deleted' => 1]))->assertOk()->assertSee('Restore Role');
        $this->post(route('admin.roles.restore', $deletedRole->id))->assertRedirect();
        $this->assertNotSoftDeleted('roles', ['id' => $deletedRole->id]);
        $deletedUser = User::factory()->create(['name' => 'Retired User']);
        $deletedUser->delete();
        $this->get(route('admin.users.index', ['show_deleted' => 1, 'q' => 'Retired User']))->assertOk()->assertSee('Restore User');
        $this->post(route('admin.users.restore', $deletedUser->id))->assertRedirect();
        $this->assertNotSoftDeleted('users', ['id' => $deletedUser->id]);
        $menu = Menu::create(['name' => 'Retired Menu', 'slug' => 'retired-menu']);
        $menu->delete();
        $this->get(route('admin.menus.index', ['show_deleted' => 1, 'search' => 'Retired Menu']))->assertOk()->assertSee('Restore Menu');
        $this->post(route('admin.menus.restore', $menu->id))->assertRedirect();
        $this->assertNotSoftDeleted('menus', ['id' => $menu->id]);
    }

    public function test_designation_crud_keeps_existing_routes_after_move(): void
    {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        $this->get(route('designations.create'))->assertOk();
        $this->post(route('designations.store'), ['title' => 'Lecturer', 'code' => 'LEC', 'is_active' => 1])->assertRedirect(route('designations.index'));
        $designation = \Modules\DataLibrary\Models\Designation::where('code', 'LEC')->firstOrFail();
        $this->get(route('designations.edit', $designation))->assertOk()->assertSee('Lecturer');
        $this->put(route('designations.update', $designation), ['title' => 'Senior Lecturer', 'code' => 'LEC', 'is_active' => 1])->assertRedirect(route('designations.index'));
        $this->delete(route('designations.destroy', $designation))->assertRedirect(route('designations.index'));
        $this->assertSoftDeleted('designations', ['id' => $designation->id]);
    }
}

<?php

namespace Modules\Admissions\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Models\Student;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class ApplyInquiryTest extends TestCase
{
    use RefreshDatabase;

    private AdmissionInquiry $inquiry;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $this->actingAs($this->userWith(['admissions', 'admission-inquiries', 'students', 'student-registration']));
        $offering = SessionProgram::firstOrFail();
        $this->inquiry = AdmissionInquiry::create([
            'session_id' => $offering->academic_session_id, 'student_name' => 'Sara Ahmed Khan', 'father_name' => 'Ahmed Khan', 'cnic' => '31303-7654321-2',
            'contact_number' => '0300-7654321', 'email' => 'sara@example.test', 'address' => '12 Canal Road',
        ]);
        $this->inquiry->programs()->attach($offering->program_id);
    }

    private function userWith(array $slugs): User
    {
        $role = Role::create(['name' => 'Tester '.count($slugs), 'slug' => 'tester-'.count($slugs), 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', $slugs)->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function apply(?AdmissionInquiry $inquiry = null)
    {
        return $this->from(route('admission-inquiries.index'))->post(route('admission-inquiries.apply', $inquiry ?? $this->inquiry));
    }

    public function test_applying_an_inquiry_creates_one_draft_student(): void
    {
        $url = route('admission-inquiries.apply', $this->inquiry);
        $this->get(route('admission-inquiries.index'))->assertOk()->assertSee('action="'.$url.'"', false)->assertSee('title="Apply"', false);
        $students = Student::count();
        $this->apply()->assertRedirect(route('students.index', ['search' => '31303-7654321-2']))->assertSessionHas('success');

        $student = Student::where('cnic', '31303-7654321-2')->firstOrFail();
        $this->assertSame(['Sara', 'Ahmed Khan', 'Ahmed Khan', '0300-7654321', 'sara@example.test', 'draft', 1, null, null],
            [$student->first_name, $student->last_name, $student->father_name, $student->contact_no, $student->email, $student->status, $student->registration_step, $student->dob, $student->gender]);
        $this->assertSame([['present', '12 Canal Road']], $student->addresses->map(fn ($address) => [$address->address_type, $address->address_line])->all());
        $this->assertSame($student->id, $this->inquiry->refresh()->student_id);
        $this->assertDatabaseHas('activity_log', ['event' => 'admission.applied', 'subject_id' => $this->inquiry->id]);

        $this->get(route('students.index', ['search' => $student->cnic]))->assertOk()->assertSee('Sara Ahmed Khan')->assertSee('Draft');
        foreach ([route('admission-inquiries.index'), route('admission-inquiries.show', $this->inquiry)] as $page) {
            $this->get($page)->assertOk()->assertSee('Applied')->assertSee(route('students.show', $student->id))->assertDontSee('action="'.$url.'"', false);
        }
        foreach (['students.show', 'students.edit'] as $page) $this->get(route($page, $student->id))->assertOk();
        $this->get(route('registrations.create'))->assertOk()->assertSee('31303-7654321-2');

        $this->apply()->assertRedirect(route('admission-inquiries.index'))->assertSessionHas('error', 'This inquiry has already been applied.');
        $this->assertSame($students + 1, Student::count());

        // A deleted student keeps the inquiry applied, without a link that would not open.
        $student->delete();
        $this->get(route('admission-inquiries.index'))->assertOk()->assertSee('Applied')->assertDontSee(route('students.show', $student->id))->assertDontSee('action="'.$url.'"', false);
    }

    public function test_a_cnic_that_belongs_to_a_student_is_refused(): void
    {
        $student = Student::create(['first_name' => 'Other', 'father_name' => 'Parent', 'cnic' => '3130376543212', 'dob' => '2007-01-01', 'gender' => 'Male', 'status' => 'active']);
        $this->apply()->assertRedirect(route('admission-inquiries.index'));
        $this->assertStringContainsString('Other is already in the Students Directory', session('error'));
        $student->delete();
        $this->apply();
        $this->assertStringContainsString('Restore that student', session('error'));
        $this->assertNull($this->inquiry->fresh()->student_id);
    }

    public function test_a_single_name_without_optional_details_can_be_applied(): void
    {
        $this->inquiry->update(['student_name' => ' Sara ', 'email' => null, 'address' => null]);
        $this->apply()->assertSessionHas('success');
        $student = $this->inquiry->fresh()->student;
        $this->assertSame(['Sara', null, null, 0], [$student->first_name, $student->last_name, $student->email, $student->addresses()->count()]);
    }

    public function test_applying_needs_the_inquiry_menu_and_opens_only_permitted_pages(): void
    {
        $this->actingAs($this->userWith([]));
        $this->apply()->assertForbidden();
        $this->assertNull($this->inquiry->fresh()->student_id);
        $this->actingAs($this->userWith(['admission-inquiries']));
        $this->apply()->assertRedirect(route('admission-inquiries.show', $this->inquiry));
        $this->get(route('admission-inquiries.show', $this->inquiry))->assertOk()->assertSee('Applied')->assertDontSee('View Student');
    }

    public function test_inquiries_and_dashboards_work_before_the_link_migration(): void
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['slug' => 'admission-manager'], ['name' => 'Admission Manager', 'is_active' => true]));
        $user->roles->first()->menus()->syncWithoutDetaching(Menu::whereIn('slug', ['dashboard', 'admission-inquiries', 'students'])->pluck('id'));
        $this->actingAs($user)->get(route('dashboard'))->assertOk()->assertSee('Applied Inquiries')->assertSee('1 open inquiry');

        Schema::table('admission_inquiries', fn ($table) => $table->dropConstrainedForeignId('student_id'));
        $this->get(route('dashboard'))->assertOk();
        $this->get(route('admission-inquiries.index'))->assertOk();
        $this->apply();
        $this->assertStringContainsString('migrations', session('error'));

        // Running it links inquiries whose CNIC already belongs to a student.
        $student = Student::create(['first_name' => 'Sara', 'father_name' => 'Parent', 'cnic' => '3130376543212', 'dob' => '2007-01-01', 'gender' => 'Female']);
        $new = AdmissionInquiry::create(['session_id' => $this->inquiry->session_id, 'student_name' => 'New', 'father_name' => 'Parent', 'cnic' => '31303-0000000-1', 'contact_number' => '0300-0000000']);
        (require module_path('Admissions', 'database/migrations/2026_12_29_000003_add_student_id_to_admission_inquiries_table.php'))->up();
        $this->assertSame([$student->id, null], [$this->inquiry->fresh()->student_id, $new->fresh()->student_id]);
    }

    public function test_the_menu_seeder_keeps_three_admissions_menus_and_retires_the_rest(): void
    {
        $admissions = Menu::where('slug', 'admissions')->firstOrFail();
        $manager = Role::firstOrCreate(['slug' => 'admission-manager'], ['name' => 'Admission Manager', 'is_active' => true]);
        $manager->menus()->detach();
        $old = Menu::create(['parent_id' => $admissions->id, 'name' => 'Old Submenu', 'slug' => 'old-submenu', 'route_name' => 'old.index', 'sort_order' => 15, 'is_active' => true, 'is_visible' => true]);
        $this->seed(MenuSeeder::class);
        $this->seed(MenuSeeder::class);
        $this->assertSoftDeleted($old);
        $this->assertSame(['Admission Inquiry', 'Students Directory', 'Students Registration'], $admissions->children()->pluck('name')->all());
        $this->assertSame(['admission-inquiries'], $manager->menus()->pluck('slug')->all());
        $this->assertSame(0, DB::table('menus')->where('route_name', 'like', '%application%')->count());
    }
}

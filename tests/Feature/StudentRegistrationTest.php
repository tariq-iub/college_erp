<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\StudentSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Admissions\Models\Student;
use Tests\TestCase;

class StudentRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_masked_contact_values_are_accepted_searchable_and_do_not_duplicate_legacy_cnic(): void
    {
        $this->seed(StudentSeeder::class);
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'students')->firstOrFail());
        $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
        Student::create(['first_name'=>'Legacy', 'father_name'=>'Parent', 'cnic'=>'1234567890123', 'dob'=>'2000-01-01', 'gender'=>'Other', 'contact_no'=>'03001234567']);
        $this->get(route('students.index',['search'=>'12345-6789012-3']))->assertOk()->assertSee('Legacy');
        $this->get(route('students.index',['search'=>'0300-1234567']))->assertOk()->assertSee('Legacy');
        $data=['first_name'=>'Masked','father_name'=>'Parent','cnic'=>'12345-6789012-3','dob'=>'2000-01-01','gender'=>'Other','phone'=>'0300-7654321'];
        $this->postJson(route('students.wizard.step1'),$data)->assertUnprocessable()->assertJsonValidationErrors('cnic');
        $data['cnic']='54321-1234567-1';
        $this->postJson(route('students.wizard.step1'),$data)->assertOk();
        $this->assertDatabaseHas('students',['first_name'=>'Masked','cnic'=>'54321-1234567-1','contact_no'=>'0300-7654321']);
        $this->get(route('students.index',['search'=>'5432112345671']))->assertOk()->assertSee('Masked');
    }

    public function test_admissions_move_preserves_menu_grants_and_student_media(): void
    {
        $this->seed(StudentSeeder::class);
        $menu = Menu::where('slug', 'students')->firstOrFail();
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach($menu);
        $menu->update(['parent_id' => null]);
        $student = Student::create(['first_name' => 'Existing', 'father_name' => 'Parent', 'cnic' => 'old-student', 'dob' => '2000-01-01', 'gender' => 'Other']);
        DB::table('media')->insert(['model_type' => 'Modules\\Students\\Models\\Student', 'model_id' => $student->id, 'file_name' => 'existing.jpg', 'file_path' => '/media/existing.jpg', 'size' => 1, 'order_column' => 0]);

        $migration = require database_path('migrations/2026_12_02_000003_move_students_into_admissions.php');
        $migration->up();

        $this->assertSame('admissions', $menu->fresh()->parent->slug);
        $this->assertTrue($role->menus()->whereKey($menu->id)->exists());
        $this->assertSame('existing.jpg', $student->media()->firstOrFail()->file_name);
    }

    public function test_student_photo_appears_in_directory_and_edit_and_can_be_replaced(): void
    {
        Storage::fake('media');
        $this->seed(StudentSeeder::class);
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'students')->firstOrFail());
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $student = Student::create([
            'first_name' => 'Student', 'father_name' => 'Parent', 'cnic' => 'test-photo',
            'dob' => '2000-01-01', 'gender' => 'Other', 'contact_no' => '123',
        ]);
        $old = $student->addMedia(UploadedFile::fake()->image('old.jpg'));
        $this->get('/students')->assertOk()->assertSee($old->url);
        $this->get(route('students.edit', $student))->assertOk()->assertSee($old->url);
        $this->post(route('students.wizard.step1'), [
            'student_id' => $student->id, 'first_name' => 'Student', 'father_name' => 'Parent',
            'cnic' => 'test-photo', 'dob' => '2000-01-01', 'gender' => 'Other', 'phone' => '123',
            'document' => UploadedFile::fake()->image('new.jpg'),
        ])->assertOk();
        $new = $student->media()->firstOrFail();
        $this->assertNotSame($old->id, $new->id);
        Storage::disk('media')->assertMissing($old->file_name);
        Storage::disk('media')->assertExists($new->file_name);
        $this->get('/students')->assertOk()->assertSee($new->url)->assertDontSee($old->url);
        $this->get(route('students.edit', $student))->assertOk()->assertSee($new->url);
    }

    public function test_directory_paginates_and_preserves_the_students_menu_grant(): void
    {
        $this->seed(StudentSeeder::class);
        $menu = Menu::where('slug', 'students')->firstOrFail();
        $menu->update(['route_name' => 'students.wizard.create']);
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach($menu);
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->seed(StudentSeeder::class);
        $this->assertSame('students.index', $menu->fresh()->route_name);
        $this->assertDatabaseHas('menu_role', ['menu_id' => $menu->id, 'role_id' => $role->id]);
        $this->get('/students')->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get('/students')->assertForbidden();
        $this->actingAs($user)->get('/students')->assertOk()->assertSee('No Students Found')->assertSee('/students/create');

        foreach (range(1, 21) as $number) {
            Student::create([
                'first_name' => sprintf('Student %02d', $number), 'father_name' => 'Parent',
                'cnic' => 'test-'.$number, 'dob' => '2000-01-01', 'gender' => 'Other',
            ]);
        }
        $this->get('/students')->assertOk()->assertSee('Student 01')->assertDontSee('Student 21')->assertSee('Showing 1 to 15 of 21 Results');
        $this->get('/students?page=2')->assertOk()->assertSee('Student 21')->assertDontSee('Student 01');
        $this->get('/students/create')->assertOk()->assertSee('Student Registration');
    }

    public function test_student_registration_validates_and_saves_all_three_steps(): void
    {
        $this->seed(StudentSeeder::class);
        $manager = User::factory()->create();
        $otherManager = User::factory()->create();
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'students')->firstOrFail());
        $manager->roles()->attach($role);
        $otherManager->roles()->attach($role);
        $city = DB::table('mis_cities')->insertGetId(['title' => 'Bahawalpur', 'country' => 'PK']);

        $this->get(route('students.wizard.create'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('students.wizard.create'))->assertForbidden();
        $this->actingAs($manager)->get(route('students.wizard.create'))->assertOk()->assertSee('Bahawalpur');

        $personal = [
            'first_name' => 'Amina', 'father_name' => 'Hassan', 'cnic' => '31202-1234567-1',
            'dob' => '2007-01-02', 'gender' => 'Female', 'phone' => '03001234567', 'blood_group' => 'A+',
        ];
        $this->postJson(route('students.wizard.step1'), [])->assertUnprocessable()->assertJsonValidationErrors('cnic');
        $student = $this->postJson(route('students.wizard.step1'), $personal)->assertOk()->json('student_id');
        $this->assertDatabaseHas('students', ['id' => $student, 'contact_no' => '03001234567', 'blood_group' => 'A+', 'status' => 'draft']);
        $this->postJson(route('students.wizard.step1'), $personal)->assertUnprocessable()->assertJsonValidationErrors('cnic');
        $this->postJson(route('students.wizard.step1'), $personal + ['student_id' => $student, 'last_name' => 'Khan'])->assertOk();

        $addresses = [
            'student_id' => $student, 'present_address_line' => 'Present Street', 'present_mis_city_id' => $city,
            'permanent_address_line' => 'Permanent Street',
            'emergency_contact_name' => 'Hassan', 'emergency_contact_phone' => '03007654321',
        ];
        $this->postJson(route('students.wizard.step3'), $addresses)->assertUnprocessable()->assertJsonValidationErrors('student_id');

        $qualification = [
            'degree_level' => 'Matric', 'board_university' => 'BISE', 'passing_year' => 2024,
            'roll_no' => '1234', 'total_marks' => '1100', 'obtained_marks' => '880', 'percentage' => '100',
        ];
        $academics = ['student_id' => $student, 'academics' => [0 => $qualification, 2 => array_replace($qualification, ['degree_level' => 'Intermediate'])]];
        $this->actingAs($otherManager)->postJson(route('students.wizard.step2'), $academics)->assertForbidden();
        $this->actingAs($manager);
        $this->postJson(route('students.wizard.step2'), ['student_id' => $student, 'academics' => [array_replace($qualification, ['obtained_marks' => '1101'])]])
            ->assertUnprocessable()->assertJsonValidationErrors('academics.0.obtained_marks');
        $this->postJson(route('students.wizard.step2'), $academics)->assertOk();
        $this->assertDatabaseCount('student_academics', 2);
        $this->postJson(route('students.wizard.step2'), ['student_id' => $student, 'academics' => [$qualification]])->assertOk();
        $this->assertDatabaseCount('student_academics', 1);
        $this->assertDatabaseHas('student_academics', ['student_id' => $student, 'percentage' => 80]);

        $this->postJson(route('students.wizard.step3'), array_replace($addresses, ['present_mis_city_id' => $city + 1]))
            ->assertUnprocessable()->assertJsonValidationErrors('present_mis_city_id');
        $this->postJson(route('students.wizard.step3'), $addresses)->assertOk()->assertJsonPath('redirect', route('students.index'));
        $this->postJson(route('students.wizard.step3'), $addresses)->assertOk();
        $this->assertDatabaseHas('students', ['id' => $student, 'last_name' => 'Khan', 'status' => 'active', 'registration_step' => 3, 'emergency_contact_name' => 'Hassan', 'emergency_contact_phone' => '03007654321']);
        $this->assertDatabaseCount('addresses', 2);
        $this->assertDatabaseHas('addresses', ['student_id' => $student, 'address_type' => 'present', 'mis_city_id' => $city]);
        $this->assertDatabaseHas('addresses', ['student_id' => $student, 'address_type' => 'permanent', 'mis_city_id' => null]);
        $this->postJson(route('students.wizard.step2'), $academics)->assertOk();
    }
}

<?php

namespace Modules\FacultyHR\Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\EmployeeDocument;
use Modules\IdentityAccess\Contracts\LoginAccounts;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class EmployeeRecordsTest extends TestCase
{
    use RefreshDatabase;

    private const PASSWORD = ['password' => 'EmployeePass123!', 'password_confirmation' => 'EmployeePass123!'];

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        $this->actingAs($this->user('hr-office', ['employees']));
    }

    private function user(string $slug, array $menus): User
    {
        $role = Role::create(['slug' => $slug, 'name' => ucfirst($slug), 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', $menus)->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);

        return $user;
    }

    private function employee(int $number = 1, array $more = []): Employee
    {
        return Employee::create($more + ['employee_code' => "E-{$number}", 'name' => "Employee {$number}", 'email' => "e{$number}@example.test", 'phone' => '0300-1234567', 'cnic' => "36302-000000{$number}-1", 'status' => 'active', 'employment_type' => 'permanent']);
    }

    private function typeId(string $title = 'CNIC Copy'): int
    {
        return DB::table('employee_document_types')->where('title', $title)->value('id');
    }

    private function upload(Employee $employee, UploadedFile $file, ?int $type = null)
    {
        return $this->post(route('facultyhr.documents.store', [$employee, $type ?? $this->typeId()]), ['document' => $file]);
    }

    public function test_documents_are_uploaded_previewed_replaced_and_deleted(): void
    {
        Storage::fake('local');
        $employee = $this->employee();
        $this->get(route('facultyhr.documents.index', $employee))->assertOk()->assertSee('Required to Upload')->assertSee('0 of 6')->assertSee('E-1')->assertSee($employee->cnic);

        $this->upload($employee, UploadedFile::fake()->create('bad.txt', 1, 'text/plain'))->assertSessionHasErrors('document');
        $this->upload($employee, UploadedFile::fake()->create('big.pdf', 5121, 'application/pdf'))->assertSessionHasErrors('document');
        $this->upload($employee, UploadedFile::fake()->image('identity.jpg'))->assertSessionHasNoErrors()->assertSessionHas('success');
        $this->upload($employee, UploadedFile::fake()->create('letter.pdf', 5, 'application/pdf'), $this->typeId('Appointment Letter'))->assertSessionHasNoErrors();
        $document = EmployeeDocument::where('employee_document_type_id', $this->typeId())->firstOrFail();
        Storage::disk('local')->assertExists($document->path);

        $this->get(route('facultyhr.documents.index', $employee))->assertOk()->assertSee('2 of 6')->assertSee('data-type="iframe"', false)->assertSee(route('facultyhr.documents.show', [$employee, $document]));
        $inline = $this->get(route('facultyhr.documents.show', [$employee, $document]))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->assertStringStartsWith('inline', $inline->headers->get('Content-Disposition'));
        $this->get(route('facultyhr.documents.show', [$employee, $document, 'download' => 1]))->assertDownload('identity.jpg');

        $old = $document->path;
        $this->upload($employee, UploadedFile::fake()->image('new.png'))->assertSessionHasNoErrors();
        $document->refresh();
        $this->assertSame('new.png', $document->original_name);
        $this->assertSame(2, $employee->documents()->count());
        Storage::disk('local')->assertMissing($old)->assertExists($document->path);

        $this->delete(route('facultyhr.documents.destroy', [$employee, $document]))->assertSessionHas('success');
        $this->assertModelMissing($document);
        Storage::disk('local')->assertMissing($document->path);
    }

    public function test_documents_stay_within_their_employee_and_need_access(): void
    {
        Storage::fake('local');
        [$employee, $other] = [$this->employee(), $this->employee(2)];
        $this->upload($employee, UploadedFile::fake()->image('identity.jpg'));
        $document = $employee->documents()->firstOrFail();
        $this->get(route('facultyhr.documents.show', [$other, $document]))->assertNotFound();
        $this->delete(route('facultyhr.documents.destroy', [$other, $document]))->assertNotFound();
        $this->assertModelExists($document);

        $this->actingAs($this->user('outsider', ['students']));
        $this->get(route('facultyhr.documents.index', $employee))->assertForbidden();
        $this->get(route('facultyhr.documents.show', [$employee, $document]))->assertForbidden();
        $this->upload($employee, UploadedFile::fake()->image('identity.jpg'))->assertForbidden();
        $this->post(route('facultyhr.login.store', $employee), ['role' => 'employee'] + self::PASSWORD)->assertForbidden();
        auth()->logout();
        $this->get(route('facultyhr.documents.show', [$employee, $document]))->assertRedirect(route('login'));
    }

    public function test_files_of_inactive_or_deleted_types_stay_available_but_take_no_uploads(): void
    {
        Storage::fake('local');
        $employee = $this->employee();
        $this->upload($employee, UploadedFile::fake()->image('identity.jpg'));
        DB::table('employee_document_types')->where('id', $this->typeId())->update(['deleted_at' => now()]);
        DB::table('employee_document_types')->where('id', $this->typeId('Passport Photo'))->update(['is_active' => false]);
        $this->get(route('facultyhr.documents.index', $employee))->assertOk()->assertSee('CNIC Copy')->assertSee('This document type is inactive.')->assertDontSee('Passport Photo')->assertSee('0 of 4');
        $this->upload($employee, UploadedFile::fake()->image('again.jpg'))->assertNotFound();
        $this->upload($employee, UploadedFile::fake()->image('photo.jpg'), $this->typeId('Passport Photo'))->assertNotFound();
    }

    public function test_a_login_is_created_once_and_linked_with_the_chosen_role(): void
    {
        $employee = $this->employee();
        $teacher = $this->employee(2);
        $this->get(route('facultyhr.index', ['search' => 'E-1']))->assertOk()->assertSeeInOrder(['Employee Documents', 'Create Login'])->assertSee('id="employee-login-'.$employee->id.'"', false)->assertDontSee('Admission Test');

        $this->post(route('facultyhr.login.store', $employee), ['role' => 'employee'] + self::PASSWORD)->assertSessionHasNoErrors()->assertSessionHas('success');
        $user = User::where('email', $employee->email)->firstOrFail();
        $this->assertSame($user->id, $employee->fresh()->user_id);
        $this->assertSame(['employee'], $user->roles()->pluck('slug')->all());
        $this->assertTrue($user->is_active);
        $this->assertNotNull($user->email_verified_at);
        $this->assertTrue(Hash::check('EmployeePass123!', $user->password));
        $this->assertDatabaseHas('activity_log', ['event' => 'user_created', 'subject_id' => $user->id]);
        $this->get(route('facultyhr.index', ['search' => 'E-1']))->assertOk()->assertSee('Employee Documents')->assertDontSee('Create Login');

        $this->post(route('facultyhr.login.store', $employee), ['role' => 'employee'] + self::PASSWORD)->assertSessionHasErrors('email');
        $this->post(route('facultyhr.login.store', $teacher), ['role' => 'teacher'] + self::PASSWORD)->assertSessionHasNoErrors();
        $this->assertTrue(User::findOrFail($teacher->fresh()->user_id)->hasRole('teacher'));

        $this->post(route('logout'));
        $this->post(route('login.store'), ['email' => $employee->email, 'password' => 'EmployeePass123!'])->assertSessionHasNoErrors();
        $this->assertAuthenticatedAs($user);
        $this->get(route('dashboard'))->assertOk();
    }

    public function test_a_login_is_refused_for_other_roles_weak_passwords_and_used_emails(): void
    {
        $employee = $this->employee();
        $store = route('facultyhr.login.store', $employee);
        foreach (['super-admin', 'administrator', 'student', ''] as $role) {
            $this->post($store, ['role' => $role] + self::PASSWORD)->assertSessionHasErrors('role');
        }
        $this->post($store, ['role' => 'employee', 'password' => 'EmployeePass123!', 'password_confirmation' => 'different'])->assertSessionHasErrors('password');
        Role::where('slug', 'teacher')->update(['is_active' => false]);
        $this->assertSame(['employee' => 'Employee'], app(LoginAccounts::class)->roleOptions(['employee', 'teacher']));
        $this->post($store, ['role' => 'teacher'] + self::PASSWORD)->assertSessionHasErrors('role');

        User::factory()->create(['email' => $employee->email])->delete();
        $this->from(route('facultyhr.index'))->followingRedirects()->post($store, ['role' => 'employee', '_login_employee' => $employee->id] + self::PASSWORD)
            ->assertOk()->assertSee('An account already uses this email address.')->assertSee('bootstrap.Modal.getOrCreateInstance', false);
        $this->assertNull($employee->fresh()->user_id);
    }

    public function test_the_directory_query_count_does_not_grow_with_employees(): void
    {
        $count = function (): int {
            DB::flushQueryLog();
            DB::enableQueryLog();
            $this->get(route('facultyhr.index'))->assertOk();
            DB::disableQueryLog();

            return count(DB::getQueryLog());
        };
        $this->employee();
        $count();
        $one = $count();
        foreach (range(2, 9) as $number) {
            $this->employee($number);
        }
        $this->assertSame($one, $count());
    }

    public function test_the_picture_is_saved_separately_from_the_employee_form(): void
    {
        Storage::fake('media');
        $employee = $this->employee(1, ['status' => 'on_leave']);
        [$edit, $url] = [route('facultyhr.edit', $employee), route('facultyhr.photo.store', $employee)];

        $this->get($edit)->assertOk()->assertSee('assets/img/user.jpg')->assertSee('Edit Employee Picture')->assertSee($url)
            ->assertSeeInOrder(['Employee 1</h3>', 'e1@example.test</p>', 'On Leave'], false)
            ->assertDontSee('name="photo"', false);

        $this->postJson($url)->assertUnprocessable()->assertJsonValidationErrors('photo');
        $this->postJson($url, ['photo' => UploadedFile::fake()->create('notes.pdf', 10, 'application/pdf')])->assertJsonValidationErrors('photo');
        $this->postJson($url, ['photo' => UploadedFile::fake()->image('big.jpg')->size(2049)])->assertJsonValidationErrors('photo');

        $first = $this->postJson($url, ['photo' => UploadedFile::fake()->image('one.jpg')])->assertOk()->json('photo_url');
        $second = $this->postJson($url, ['photo' => UploadedFile::fake()->image('two.png')])->assertOk()->json('photo_url');
        $this->assertNotSame($first, $second);
        $this->assertSame([basename($second)], Storage::disk('media')->allFiles());
        $this->assertSame([$second, 1], [$employee->fresh()->photo_url, $employee->media()->count()]);
        $this->get($edit)->assertSee($second);

        // A rejected file and the employee form both leave the picture alone.
        $this->postJson($url, ['photo' => 'text'])->assertJsonValidationErrors('photo');
        $this->put(route('facultyhr.update', $employee), ['department' => 'Nursing', 'remove_photo' => 1, 'photo' => UploadedFile::fake()->image('three.jpg')] + $employee->only(['employee_code', 'name', 'email', 'status', 'employment_type']))
            ->assertSessionHasNoErrors()->assertRedirect(route('facultyhr.index'));
        $this->assertSame(['Nursing', $second], [$employee->fresh()->department, $employee->fresh()->photo_url]);
        $this->assertSame([basename($second)], Storage::disk('media')->allFiles());

        $this->deleteJson(route('facultyhr.photo.destroy', $employee))->assertOk()->assertJson(['photo_url' => null]);
        $this->assertSame([null, []], [$employee->fresh()->photo_url, Storage::disk('media')->allFiles()]);
    }

    public function test_the_picture_needs_the_employees_permission(): void
    {
        Storage::fake('media');
        $url = route('facultyhr.photo.store', $this->employee());
        $this->actingAs($this->user('admissions-only', ['students']));
        $this->postJson($url, ['photo' => UploadedFile::fake()->image('one.jpg')])->assertForbidden();
        $this->deleteJson($url)->assertForbidden();
        auth()->logout();
        $this->postJson($url)->assertUnauthorized();
        $this->assertSame([], Storage::disk('media')->allFiles());
    }
}

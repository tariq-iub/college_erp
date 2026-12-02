<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Modules\Admissions\Models\Student;
use Modules\Admissions\Models\StudentDocument;
use Modules\DataLibrary\Models\StudentDocumentType;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class StudentDocumentsTest extends TestCase {
    use RefreshDatabase;
    private function admin(): User {
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role); return $user;
    }
    private function student(string $cnic = 'TEST-DOC'): Student {
        return Student::create(['first_name' => 'Ayesha', 'last_name' => 'Khan', 'father_name' => 'Parent', 'cnic' => $cnic, 'dob' => '2000-01-01', 'gender' => 'Female']);
    }
    public function test_directory_and_document_type_crud(): void {
        $this->seed(MenuSeeder::class); $this->actingAs($this->admin()); $student = $this->student();
        $this->assertSame('data-library', Menu::where('slug', 'student-document-types')->firstOrFail()->parent->slug);
        $this->get(route('students.index'))->assertOk()->assertSee(route('students.show', $student))->assertSee(route('students.documents.index', $student))->assertSee(route('students.test-marks', $student));
        $this->get(route('student-document-types.index'))->assertOk()->assertSee('CNIC Front');
        $this->post(route('student-document-types.store'), ['title' => 'Transcript', 'is_active' => 1])->assertRedirect();
        $type = StudentDocumentType::where('title', 'Transcript')->firstOrFail();
        $this->put(route('student-document-types.update', $type), ['title' => 'Transcript Copy', 'is_active' => 1])->assertRedirect();
        $this->delete(route('student-document-types.destroy', $type))->assertRedirect(); $this->assertSoftDeleted($type);
        $this->post(route('student-document-types.restore', $type->id))->assertRedirect(); $this->assertNotSoftDeleted($type);
    }
    public function test_upload_replace_private_access_and_validation(): void {
        Storage::fake('local'); $this->actingAs($this->admin()); $student = $this->student(); $other = $this->student('OTHER-DOC');
        $type = StudentDocumentType::where('title', 'CNIC Front')->firstOrFail();
        $this->get(route('students.documents.index', $student))->assertOk()->assertSee('Required to Upload');
        $this->post(route('students.documents.store', [$student, $type]), ['document' => UploadedFile::fake()->create('bad.txt', 1, 'text/plain')])->assertSessionHasErrors('document');
        $this->post(route('students.documents.store', [$student, $type]), ['document' => UploadedFile::fake()->image('identity.jpg')])->assertRedirect();
        $document = StudentDocument::where('student_id', $student->id)->firstOrFail(); $oldPath = $document->path;
        Storage::disk('local')->assertExists($oldPath);
        $this->get(route('students.documents.index', $student))->assertOk()->assertSee(route('students.documents.show', [$student, $document]));
        $this->get(route('students.documents.show', [$student, $document]))->assertOk()->assertHeader('X-Content-Type-Options', 'nosniff');
        $this->get(route('students.documents.show', [$other, $document]))->assertNotFound();
        $this->post(route('students.documents.store', [$student, $type]), ['document' => UploadedFile::fake()->image('replacement.png')])->assertRedirect();
        $this->assertSame(1, StudentDocument::where('student_id', $student->id)->count());
        Storage::disk('local')->assertMissing($oldPath); Storage::disk('local')->assertExists($document->fresh()->path);
        auth()->logout(); $this->get(route('students.documents.show', [$student, $document]))->assertRedirect(route('login'));
    }
    public function test_student_access_does_not_grant_document_type_management(): void {
        $this->seed(MenuSeeder::class);
        $role = Role::create(['name' => 'Registrar', 'slug' => 'registrar', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'students')->firstOrFail());
        $user = User::factory()->create(); $user->roles()->attach($role);
        $student = $this->student();
        $this->actingAs($user)->get(route('students.documents.index', $student))->assertOk();
        $this->get(route('student-document-types.index'))->assertForbidden();
    }
}

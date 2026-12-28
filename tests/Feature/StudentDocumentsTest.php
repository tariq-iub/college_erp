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
    public function test_directory_shows_the_created_time_under_the_date(): void {
        $this->actingAs($this->admin()); $student = $this->student();
        $student->forceFill(['created_at' => '2026-11-05 14:37:00'])->save();
        $this->get(route('students.index'))->assertOk()->assertSee('<span class="d-block">05-11-2026</span>', false)->assertSeeInOrder(['05-11-2026', '14:37']);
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
    public function test_document_order_is_saved_and_used_in_the_student_checklist(): void {
        $this->actingAs($this->admin());
        $student = $this->student();
        $original = StudentDocumentType::orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $reordered = array_reverse($original);
        $this->postJson(route('student-document-types.reorder'), ['page' => 1, 'ids' => $reordered, 'expected_ids' => $original])->assertOk();
        $this->assertSame($reordered, StudentDocumentType::orderBy('sort_order')->orderBy('id')->pluck('id')->all());
        $titles = StudentDocumentType::orderBy('sort_order')->pluck('title')->all();
        $this->get(route('students.documents.index', $student))->assertOk()->assertSeeInOrder($titles);
        $this->postJson(route('student-document-types.reorder'), ['page' => 1, 'ids' => $original, 'expected_ids' => $original])->assertUnprocessable();
        $this->assertSame($reordered, StudentDocumentType::orderBy('sort_order')->pluck('id')->all());
        $this->get(route('student-document-types.index', ['search' => 'CNIC']))->assertSee('Clear search and hide deleted records to reorder.')->assertDontSee('document-type-reorder.js');
    }
    public function test_reordering_a_page_preserves_other_pages(): void {
        $this->actingAs($this->admin());
        foreach (range(6, 23) as $number) StudentDocumentType::create(['title' => 'Document '.$number, 'sort_order' => $number, 'is_active' => true]);
        $original = StudentDocumentType::orderBy('sort_order')->orderBy('id')->pluck('id')->all();
        $page = array_slice($original, 15);
        $this->postJson(route('student-document-types.reorder'), ['page' => 2, 'ids' => array_reverse($page), 'expected_ids' => $page])->assertOk();
        $expected = array_merge(array_slice($original, 0, 15), array_reverse($page));
        $this->assertSame($expected, StudentDocumentType::orderBy('sort_order')->orderBy('id')->pluck('id')->all());
        $this->postJson(route('student-document-types.reorder'), ['page' => 2, 'ids' => [999999], 'expected_ids' => [999999]])->assertUnprocessable();
    }
    public function test_multiple_admission_results_can_be_created_edited_and_are_student_scoped(): void {
        $this->actingAs($this->admin());
        $student = $this->student(); $other = $this->student('OTHER-TEST');
        $payload = ['academic_session_id' => 1, 'session_program_id' => 1, 'test_title' => 'First Test', 'obtained_marks' => 75, 'total_marks' => 100, 'status' => 'pending'];
        $this->post(route('students.test-marks.store', $student), $payload)->assertRedirect();
        $payload['test_title'] = 'Second Test';
        $this->post(route('students.test-marks.store', $student), $payload)->assertRedirect();
        $this->assertSame(2, $student->admissionTests()->count());
        $test = $student->admissionTests()->where('test_title', 'First Test')->firstOrFail();
        $this->assertSame('75.00', $test->percentage);
        $this->get(route('students.test-marks', $student))->assertOk()->assertSee('First Test')->assertSee('Second Test');
        $this->get(route('students.test-marks', ['student' => $student->id, 'edit' => $test->id]))->assertOk()->assertSee('Update Test Result');
        $payload['test_title'] = 'Updated Test';
        $this->put(route('students.test-marks.result.update', [$other, $test]), $payload)->assertNotFound();
        $this->delete(route('students.test-marks.result.destroy', [$other, $test]))->assertNotFound();
        $this->put(route('students.test-marks.result.update', [$student, $test]), $payload)->assertRedirect();
        $this->assertSame('Updated Test', $test->fresh()->test_title);
        $this->delete(route('students.test-marks.result.destroy', [$student, $test]))->assertRedirect();
        $this->assertSoftDeleted($test);
    }
    public function test_student_directory_shows_individual_document_galleries_and_latest_test(): void {
        Storage::fake('local');
        $this->actingAs($this->admin());
        $student = $this->student(); $other = $this->student('OTHER-GALLERY');
        $types = StudentDocumentType::orderBy('id')->take(2)->get();
        $this->post(route('students.documents.store', [$student, $types[0]]), ['document' => UploadedFile::fake()->image('identity.jpg')])->assertRedirect();
        $this->post(route('students.documents.store', [$student, $types[1]]), ['document' => UploadedFile::fake()->create('domicile.pdf', 5, 'application/pdf')])->assertRedirect();
        $this->post(route('students.documents.store', [$other, $types[0]]), ['document' => UploadedFile::fake()->image('other.jpg')])->assertRedirect();
        $student->admissionTests()->create(['academic_session_id' => 1, 'test_title' => 'Old Test', 'test_date' => '2026-01-01', 'obtained_marks' => 40, 'total_marks' => 100]);
        $student->admissionTests()->create(['academic_session_id' => 1, 'test_title' => 'Recent Test', 'test_date' => '2026-02-01', 'obtained_marks' => 78, 'total_marks' => 100]);
        $response = $this->get(route('students.index'))->assertOk()->assertSee('2/5')->assertSee('1/5')->assertSee('78/100')->assertDontSee('40/100')
            ->assertSee('data-fancybox="student-docs-'.$student->id.'"', false)->assertSee('data-fancybox="student-docs-'.$other->id.'"', false)->assertSee('data-type="iframe"', false);
        foreach (StudentDocument::where('student_id', $student->id)->get() as $document) $response->assertSee(route('students.documents.show', [$student, $document]));
        $document = StudentDocument::where('student_id', $student->id)->firstOrFail();
        $this->get(route('students.documents.show', [$other, $document]))->assertNotFound();
    }
}

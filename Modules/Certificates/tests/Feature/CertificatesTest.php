<?php

namespace Modules\Certificates\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\Certificates\Models\Certificate;
use Modules\Certificates\Models\CertificateType;
use Modules\Certificates\Models\ClearanceDepartment;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class CertificatesTest extends TestCase
{
    use RefreshDatabase;

    private User $office;

    private User $pupil;

    private ProgramEnrollment $registration;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        $role = Role::create(['name' => 'Office', 'slug' => 'office', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['certificates', 'student-clearance', 'certificate-types'])->pluck('id'));
        $this->office = User::factory()->create(['is_active' => true]);
        $this->office->roles()->attach($role);
        $this->pupil = User::factory()->create(['is_active' => true]);
        $this->pupil->roles()->attach(Role::where('slug', 'student')->firstOrFail());
        $student = Student::firstOrFail();
        $student->forceFill(['user_id' => $this->pupil->id, 'first_name' => 'Sana', 'last_name' => '{{cnic}}', 'father_name' => 'Tariq', 'cnic' => '35202-1234567-2', 'gender' => 'Female'])->save();
        $this->registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'CRT-1', 'enrollment_date' => '2027-01-01', 'status' => 'active']);
    }

    private function type(string $name): CertificateType
    {
        return CertificateType::where('name', $name)->firstOrFail();
    }

    private function issue(CertificateType $type)
    {
        return $this->actingAs($this->office)->post(route('certificates.issued.store', $this->registration), ['type_id' => $type->id]);
    }

    public function test_a_student_requests_a_certificate_and_the_office_issues_it(): void
    {
        $type = $this->type('Bonafide Certificate');
        $data = ['type_id' => $type->id, 'registration_id' => $this->registration->id, 'purpose' => 'Passport'];
        $this->actingAs($this->pupil)->get(route('student.certificates.index'))->assertOk()->assertSee('Send Request');
        $this->post(route('student.certificates.store'), $data)->assertSessionHasNoErrors();
        $this->post(route('student.certificates.store'), $data)->assertSessionHasErrors('type_id');
        $other = ProgramEnrollment::where('student_id', '!=', $this->registration->student_id)->value('id') ?? 999999;
        $this->post(route('student.certificates.store'), ['registration_id' => $other] + $data)->assertSessionHasErrors('registration_id');
        $certificate = Certificate::firstOrFail();
        $this->get(route('certificates.issued.show', $certificate))->assertForbidden();

        $this->actingAs($this->office)->get(route('certificates.issued.index', ['search' => 'Sana']))->assertOk()->assertSee('Bonafide Certificate');
        $this->get(route('certificates.issued.print', $certificate))->assertNotFound();
        $this->post(route('certificates.issued.issue', $certificate))->assertSessionHasNoErrors();
        $certificate->refresh();
        $this->assertSame('CERT-2027-0001', $certificate->number);
        // Braces in a student's own details stay as they are.
        $this->assertStringContainsString('Sana {{cnic}}, daughter of Tariq, CNIC 35202-1234567-2,', $certificate->body);
        $this->assertStringContainsString('She is enrolled', $certificate->body);
        $this->post(route('certificates.issued.issue', $certificate))->assertSessionHasErrors('certificate');
        $type->update(['body' => 'Changed']);
        $this->get(route('certificates.issued.print', $certificate))->assertOk()->assertSee('bonafide student')->assertDontSee('DUPLICATE');
        $this->actingAs($this->pupil)->get(route('student.certificates.index'))->assertSee('CERT-2027-0001');

        $this->issue($type)->assertSessionHasNoErrors();
        $duplicate = Certificate::latest('id')->first();
        $this->assertTrue($duplicate->is_duplicate);
        $this->post(route('certificates.issued.revoke', $duplicate), ['reason' => 'Wrong'])->assertSessionHasNoErrors();
        $this->get(route('certificates.issued.print', $duplicate))->assertNotFound();
        $this->get(route('certificates.issued.show', $duplicate))->assertOk()->assertSee('Cancelled');
    }

    public function test_requirements_block_a_certificate_until_they_are_met(): void
    {
        $ledger = app(StudentLedgerService::class);
        $ledger->ensureStudentAccount($this->registration);
        $ledger->postFeeCharge($this->registration, 5000, '2027-01-02', 'Fee', null);
        $migration = $this->type('Migration Certificate (NOC)');
        $this->registration->update(['registration_no' => 'UNI-9']);
        $this->issue($this->type('Course Completion Certificate'))->assertSessionHasErrors('certificate');
        $this->issue($migration)->assertSessionHasErrors('certificate');
        $this->assertDatabaseCount('certificates', 0);
        $this->get(route('certificates.students.show', $this->registration))->assertOk()->assertSee('Not Cleared');
        $this->get(route('certificates.issued.create', $this->registration))->assertOk()->assertSee('Clearance is missing from');

        $ledger->postDiscount($this->registration, 5000, '2027-01-03', 'Waiver', null);
        foreach (ClearanceDepartment::all() as $department) $this->put(route('certificates.students.clear', [$this->registration, $department]))->assertSessionHasNoErrors();
        $this->issue($migration)->assertSessionHasNoErrors();
        $this->delete(route('certificates.students.undo', [$this->registration, ClearanceDepartment::first()]))->assertSessionHasNoErrors();
        $this->issue($migration)->assertSessionHasErrors('certificate');
    }

    public function test_missing_details_and_unknown_placeholders_are_refused(): void
    {
        $this->issue($this->type('Migration Certificate (NOC)'))->assertSessionHasErrors('certificate');
        $type = CertificateType::create(['name' => 'Number', 'body' => 'No. {{registration_no}}']);
        $this->issue($type)->assertSessionHasErrors(['certificate' => 'The certificate needs details that are not recorded: university registration number.']);
        $form = ['name' => 'New', 'body' => 'For {{nobody}}', 'is_active' => 1];
        $this->post(route('certificates.types.store'), $form)->assertSessionHasErrors('body');
        $this->post(route('certificates.types.store'), ['body' => 'For {{ name }}'] + $form)->assertSessionHasNoErrors();
        $this->put(route('certificates.types.update', $type), ['name' => 'Number', 'body' => 'x'])->assertSessionHasNoErrors();
        $this->assertFalse($type->refresh()->is_active);
        $this->get(route('certificates.types.index'))->assertOk();
        $this->get(route('certificates.types.edit', $type))->assertOk()->assertSee('{{father_name}}', false);
        $this->post(route('certificates.types.departments.store'), ['department' => 'Sports'])->assertSessionHasNoErrors();
    }

    public function test_requests_can_be_rejected_and_id_cards_print_for_active_students(): void
    {
        $this->actingAs($this->pupil)->post(route('student.certificates.store'), ['type_id' => $this->type('Character Certificate')->id, 'registration_id' => $this->registration->id, 'purpose' => 'Job']);
        $certificate = Certificate::firstOrFail();
        $this->actingAs($this->office)->get(route('certificates.issued.show', $certificate))->assertOk();
        $this->post(route('certificates.issued.reject', $certificate), ['reason' => 'Visit the office'])->assertSessionHasNoErrors();
        $this->actingAs($this->pupil)->get(route('student.certificates.index'))->assertSee('Visit the office');

        $this->actingAs($this->office)->get(route('certificates.students.index', ['search' => 'CRT-1', 'program_id' => $this->registration->session_program_id]))->assertOk()->assertSee('CRT-1');
        $this->get(route('certificates.students.card', $this->registration))->assertOk()->assertSee('CRT-1');
        $this->get(route('certificates.students.program-cards', $this->registration->session_program_id))->assertOk()->assertSee('CRT-1');
        $this->registration->update(['status' => 'dropped']);
        $this->get(route('certificates.students.card', $this->registration))->assertNotFound();
    }
}

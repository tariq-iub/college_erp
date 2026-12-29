<?php

namespace Modules\Admissions\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\AdmissionApplication;
use Modules\Admissions\Models\AdmissionInquiry;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class AdmissionWorkflowTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $offering;

    private Student $student;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['admission-applications', 'admission-inquiries', 'student-registration', 'student-ledgers'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        $this->offering = SessionProgram::firstOrFail();
        $this->offering->update(['allowed_seats' => 1]);
        $this->student = Student::orderBy('id')->firstOrFail();
        Student::query()->update(['status' => 'active']);
    }

    private function apply(?Student $student = null): AdmissionApplication
    {
        $this->post(route('admission-applications.store'), ['student_id' => ($student ?? $this->student)->id, 'session_program_id' => $this->offering->id])->assertSessionHasNoErrors();

        return AdmissionApplication::latest('id')->firstOrFail();
    }

    private function step(string $step, AdmissionApplication $application, array $data = [])
    {
        return $this->post(route("admission-applications.$step", $application), $data);
    }

    private function offer(AdmissionApplication $application)
    {
        return $this->step('offer', $application, ['offer_expires_on' => today()->addWeek()->toDateString()]);
    }

    private function accepted(?Student $student = null): AdmissionApplication
    {
        $application = $this->apply($student);
        $this->offer($application)->assertSessionHasNoErrors();
        $this->step('accept', $application)->assertSessionHasNoErrors()->assertSessionHas('success');

        return $application->fresh();
    }

    private function seats(): int
    {
        return app(RegistrationFinance::class)->occupiedSeats([$this->offering->id])[$this->offering->id];
    }

    public function test_paying_the_challan_confirms_the_admission(): void
    {
        $application = $this->apply();
        $this->step('accept', $application)->assertSessionHasErrors('application');
        $this->offer($application);
        $this->assertSame(0, $this->seats());
        $this->step('accept', $application);
        $application->refresh();
        $registration = ProgramEnrollment::findOrFail($application->registration_id);
        $this->assertSame(['fee_pending', 'pending', null, 1], [$application->status, $registration->status, $registration->college_roll_number, $this->seats()]);
        $this->get(route('admission-applications.show', $application))->assertOk()->assertSee('Confirm Without Payment')->assertSee('Open Student Ledger');
        $this->get(route('finance.ledgers.index'))->assertOk();
        $this->get(route('finance.ledgers.show', $registration))->assertOk();

        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($registration, 5000, '2026-12-01', 'Admission Fee', auth()->id());
        $challan = $ledger->generateChallan($registration, 5000, '2026-12-31', 'Admission Fee');
        $this->assertSame('pending', $registration->fresh()->status);
        $this->post(route('finance.ledgers.challans.pay', [$registration, $challan]))->assertSessionHas('success');

        $application->refresh();
        $this->assertSame(['confirmed', 'active', 1], [$application->status, $registration->fresh()->status, $this->seats()]);
        $this->assertSame('Challan '.$challan->challan_no, $application->confirmed_through);
        foreach (['admission-applications.show' => $application, 'registrations.show' => $registration, 'admission-applications.index' => ['status' => 'confirmed', 'search' => $this->student->cnic]] as $name => $parameters) {
            $this->get(route($name, $parameters))->assertOk()->assertSee('Admission Application');
        }
        $this->step('close', $application, ['outcome' => 'withdrawn', 'reason' => 'Late'])->assertSessionHasErrors('outcome');
    }

    public function test_payments_for_existing_registrations_change_nothing_else(): void
    {
        $registration = ProgramEnrollment::create(['student_id' => $this->student->id, 'session_program_id' => $this->offering->id, 'college_roll_number' => 'OLD-1', 'enrollment_date' => '2026-01-01', 'status' => 'frozen']);
        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($registration, 100, '2026-12-01', 'Fee', null);
        $ledger->markChallanPaid($registration, $ledger->generateChallan($registration, 100, '2026-12-31', 'Fee'), null);
        $this->assertSame('frozen', $registration->fresh()->status);
    }

    public function test_an_inquiry_becomes_an_application_with_one_student_record(): void
    {
        $this->offering->academicSession->update(['is_active' => true]);
        $inquiry = AdmissionInquiry::create(['session_id' => $this->offering->academic_session_id, 'student_name' => 'Sara Ahmed Khan', 'father_name' => 'Ahmed Khan', 'cnic' => '31303-7654321-2', 'contact_number' => '0300-7654321']);
        $inquiry->programs()->attach($this->offering->program_id);
        $this->get(route('admission-inquiries.show', $inquiry))->assertOk()->assertSee('Start Application');
        $this->get(route('admission-applications.create', ['inquiry' => $inquiry->id]))->assertOk()->assertSee('value="Sara"', false)->assertSee('value="Ahmed Khan"', false)->assertDontSee('(Interested)')
            ->assertSee('<option value="'.$this->offering->id.'" data-program="'.e($this->offering->program->title).'" data-session="'.e($this->offering->academicSession->name).'" data-university="'.e($this->offering->university->name).'" selected', false);

        $data = ['admission_inquiry_id' => $inquiry->id, 'session_program_id' => $this->offering->id];
        $this->post(route('admission-applications.store'), $data)->assertSessionHasErrors(['first_name', 'dob', 'gender']);
        $details = $data + ['first_name' => 'Sara', 'last_name' => 'Ahmed Khan', 'father_name' => 'Ahmed Khan', 'cnic' => $inquiry->cnic, 'dob' => '2007-05-01', 'gender' => 'Female', 'contact_no' => $inquiry->contact_number];
        $this->post(route('admission-applications.store'), $details)->assertSessionHasNoErrors();
        $application = AdmissionApplication::firstOrFail();
        $this->assertSame([$inquiry->id, 'draft'], [$application->admission_inquiry_id, $application->student->status]);

        // The profile must be complete before an offer, and the same applicant is not created twice.
        $this->offer($application)->assertSessionHasErrors('application');
        $students = Student::count();
        $this->get(route('admission-applications.create', ['inquiry' => $inquiry->id]))->assertOk()->assertSee('already has a student record');
        $this->post(route('admission-applications.store'), $data)->assertSessionHasErrors('session_program_id');
        $second = SessionProgram::whereKeyNot($this->offering->id)->firstOrFail();
        $this->post(route('admission-applications.store'), ['session_program_id' => $second->id] + $data)->assertSessionHasNoErrors();
        $this->assertSame([$students, 2], [Student::count(), $inquiry->applications()->count()]);
        $this->get(route('admission-inquiries.index'))->assertOk()->assertSee('Application: Applied');

        $application->student->delete();
        $this->post(route('admission-applications.store'), $data)->assertSessionHasErrors('admission_inquiry_id');
        $this->get(route('admission-applications.show', $application))->assertOk();
    }

    public function test_accepting_needs_a_valid_offer_and_a_free_seat(): void
    {
        $other = Student::whereKeyNot($this->student->id)->firstOrFail();
        $first = $this->apply();
        $second = $this->apply($other);
        $this->offer($first);
        $this->offer($second);
        $this->travel(10)->days();
        $this->step('accept', $first)->assertSessionHasErrors('application');
        $this->get(route('admission-applications.show', $first))->assertSee('Offer Expired');
        $this->offer($first);
        $this->offer($second);
        $this->step('accept', $first)->assertSessionHasNoErrors();
        $this->step('accept', $second)->assertSessionHasErrors('session_program_id');
        $this->assertSame(['offered', null, 1], [$second->fresh()->status, $second->fresh()->registration_id, $this->seats()]);
    }

    public function test_withdrawal_releases_the_seat_and_allows_a_new_application(): void
    {
        $application = $this->accepted();
        $registration = ProgramEnrollment::findOrFail($application->registration_id);
        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($registration, 5000, '2026-12-01', 'Admission Fee', null);
        $challan = $ledger->generateChallan($registration, 5000, '2026-12-31', 'Admission Fee');

        $this->step('close', $application, ['outcome' => 'rejected', 'reason' => 'x'])->assertSessionHasErrors('outcome');
        $this->assertSame(['pending', 'unpaid'], [$registration->fresh()->status, $challan->fresh()->status]);
        $response = $this->step('close', $application, ['outcome' => 'withdrawn', 'reason' => 'Joined elsewhere'])->assertSessionHasNoErrors();
        $this->assertStringContainsString('remains on the student ledger', session('success'));
        $this->assertSame(['withdrawn', 'dropped', 'cancelled', 0], [$application->fresh()->status, $registration->fresh()->status, $challan->fresh()->status, $this->seats()]);

        $again = $this->accepted();
        $this->assertSame([$registration->id, 'pending'], [$again->registration_id, $registration->fresh()->status]);
        $this->step('confirm', $again)->assertSessionHasErrors('confirmation_reason');
        $this->step('confirm', $again, ['confirmation_reason' => 'Full scholarship'])->assertSessionHasNoErrors();
        $this->assertSame(['confirmed', 'active', 'withdrawn'], [$again->fresh()->status, $registration->fresh()->status, $application->fresh()->status]);
        $this->post(route('admission-applications.store'), ['student_id' => $this->student->id, 'session_program_id' => $this->offering->id])->assertSessionHasErrors('session_program_id');
    }

    public function test_a_pending_registration_is_controlled_by_its_application(): void
    {
        $application = $this->accepted();
        $registration = ProgramEnrollment::findOrFail($application->registration_id);
        $url = route('registrations.update', $registration);
        $data = ['student_id' => $this->student->id, 'session_program_id' => $this->offering->id, 'registration_date' => '2026-12-01', 'status' => 'pending'];

        $this->get(route('registrations.edit', $registration))->assertOk()->assertSee('value="pending"', false)->assertDontSee('value="active"', false);
        $this->put($url, ['status' => 'active'] + $data)->assertSessionHasErrors('status');
        $this->put($url, ['session_program_id' => SessionProgram::whereKeyNot($this->offering->id)->value('id')] + $data)->assertSessionHasErrors('session_program_id');
        $this->put($url, $data)->assertSessionHasNoErrors();
        $this->put($url, $data + ['college_roll_number' => 'NEW-1'])->assertSessionHasNoErrors();
        $this->assertSame(['pending', 'NEW-1'], [$registration->fresh()->status, $registration->fresh()->college_roll_number]);
        $this->delete(route('registrations.destroy', $registration))->assertSessionHas('error');
        $this->assertNotSoftDeleted($registration);

        // Direct registration works as before and cannot create a pending record.
        $new = ['student_id' => Student::whereKeyNot($this->student->id)->value('id'), 'session_program_id' => SessionProgram::whereKeyNot($this->offering->id)->value('id'), 'registration_date' => '2026-12-01', 'college_roll_number' => 'D-1'];
        $this->post(route('registrations.store'), $new + ['status' => 'pending'])->assertSessionHasErrors('status');
        $this->post(route('registrations.store'), ['college_roll_number' => ''] + $new + ['status' => 'active'])->assertSessionHasErrors('college_roll_number');
        $this->post(route('registrations.store'), $new + ['status' => 'active'])->assertSessionHasNoErrors();
    }

    public function test_applications_need_their_menu(): void
    {
        $application = $this->accepted();
        $this->actingAs(User::factory()->create());
        $this->get(route('admission-applications.index'))->assertForbidden();
        foreach (['offer', 'accept', 'confirm', 'close'] as $step) {
            $this->step($step, $application)->assertForbidden();
        }
        $this->assertSame(0, FeeChallan::count());
    }
}

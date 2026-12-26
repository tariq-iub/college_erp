<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LedgerAccount;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class StudentLedgerTest extends TestCase
{
    use RefreshDatabase;
    private function registration(): ProgramEnrollment {
        $this->seed(DemoSeeder::class); $this->seed(MenuSeeder::class);
        $role = Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]);
        $user = User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
        return ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'L-01', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
    }
    public function test_double_entry_partial_challan_and_idempotent_payment(): void {
        $registration = $this->registration(); $service = app(StudentLedgerService::class);
        $account = LedgerAccount::where('student_registration_id', $registration->id)->firstOrFail();
        $charge = $service->postFeeCharge($registration, 50000, '2026-12-01', 'Tuition fee', auth()->id());
        $service->postDiscount($registration, 5000, '2026-12-02', 'Scholarship', auth()->id());
        $this->assertSame(45000, $service->balance($account));
        foreach (JournalEntry::with('lines')->get() as $entry) $this->assertSame($entry->lines->sum('debit'), $entry->lines->sum('credit'));
        $challan = $service->generateChallan($registration, 30000, now()->addDays(5)->toDateString(), 'Partial fee');
        $this->assertSame(45000, $service->balance($account)); $this->assertSame('unpaid', $challan->status);
        $this->get(route('challans.print', $challan))->assertOk()->assertSee('Partial fee')->assertSee('30,000.00');
        $service->markChallanPaid($registration, $challan, auth()->id());
        $this->assertSame(15000, $service->balance($account)); $this->assertSame('paid', $challan->fresh()->status); $this->assertNotNull($challan->fresh()->journal_entry_id);
        $this->get(route('finance.ledgers.index'))->assertOk()->assertSee('50,000')->assertSee('35,000')->assertSee('15,000');
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('Tuition fee')->assertSee('Scholarship')->assertSee('15,000');
        try { $service->markChallanPaid($registration, $challan, auth()->id()); $this->fail('Duplicate payment was accepted.'); } catch (ValidationException $e) { $this->assertSame(15000, $service->balance($account)); }
        $this->assertCount(3, JournalEntry::all());
        try { $charge->update(['narration' => 'Changed']); $this->fail('Posted entry was changed.'); } catch (\LogicException $e) { $this->assertSame('Tuition fee', $charge->fresh()->narration); }
        try { $charge->lines()->create(['ledger_account_id' => $account->id, 'debit' => 1, 'credit' => 0]); $this->fail('Posted entry accepted an extra line.'); } catch (\LogicException $e) { $this->assertCount(2, $charge->lines); }
        try { \Illuminate\Support\Facades\DB::table('journal_lines')->where('id', $charge->lines->first()->id)->update(['debit' => 42]); $this->fail('Database allowed a posted line to change.'); } catch (\Illuminate\Database\QueryException $e) { $this->assertSame(50000, $charge->lines->first()->fresh()->debit); }
        try { $service->postFeeCharge($registration, 4.5, '2026-12-01', 'Invalid amount', auth()->id()); $this->fail('A fractional amount was accepted.'); } catch (ValidationException $e) { $this->assertCount(3, JournalEntry::all()); }
    }
    public function test_ledger_pages_and_validation_preserve_legacy_isolation(): void {
        $registration = $this->registration(); $service = app(StudentLedgerService::class);
        $this->get(route('finance.ledgers.index'))->assertOk()->assertSee('L-01');
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('Ledger Statement');
        $this->post(route('finance.ledgers.charges.store', $registration), ['amount' => '1.5', 'entry_date' => now()->toDateString(), 'narration' => 'Invalid'])->assertSessionHasErrors('amount');
        $this->post(route('finance.ledgers.charges.store', $registration), ['amount' => 1000, 'entry_date' => now()->toDateString(), 'narration' => 'Fee'])->assertSessionHasNoErrors();
        $this->post(route('finance.ledgers.challans.store', $registration), ['amount' => 1001, 'due_date' => now()->addDay()->toDateString(), 'narration' => 'Excess'])->assertSessionHasErrors('amount');
        $challan = $service->generateChallan($registration, 600, now()->addDay()->toDateString(), 'Part fee');
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('payments.store'));
        $this->delete(route('challans.destroy', $challan))->assertSessionHas('error');
        $this->post(route('finance.ledgers.challans.cancel', [$registration, $challan]))->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $challan->fresh()->status);
        $this->get(route('challans.index', ['status' => 'cancelled']))->assertOk()->assertSee('status-inactive', false)->assertSee('Cancelled');
        $this->post(route('finance.ledgers.challans.pay', [$registration, $challan]))->assertSessionHasErrors('challan');
    }
    public function test_challan_due_date_defaults_to_seven_days_and_retains_old_input(): void {
        $this->travelTo(\Carbon\Carbon::parse('2026-12-10 12:00:00'));
        $registration = $this->registration();
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('id="challan-modal-date" name="due_date" type="date" value="2026-12-17"', false);
        $this->withSession(['_old_input' => ['due_date' => '2026-12-21']])->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('id="challan-modal-date" name="due_date" type="date" value="2026-12-21"', false);
    }
    public function test_program_template_posts_each_head_and_rejects_invalid_or_changed_templates(): void {
        $registration = $this->registration();
        $service = app(StudentLedgerService::class);
        $template = FeeTemplate::create(['title' => 'Ledger Template', 'is_active' => true]);
        $first = FeeHead::create(['title' => 'Ledger Admission Fee', 'is_active' => true]);
        $second = FeeHead::create(['title' => 'Ledger Tuition Fee', 'is_active' => true]);
        $template->heads()->create(['fee_head_id' => $first->id, 'amount' => 5000, 'sort_order' => 1]);
        $head = $template->heads()->create(['fee_head_id' => $second->id, 'amount' => 35000, 'sort_order' => 2]);
        $registration->sessionProgram->program->update(['fee_template_id' => $template->id]);
        $template->load('heads.feeHead');
        $fingerprint = $service->templateFingerprint($template);
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('Program Fee Template')->assertSee('Custom Fee Charge')->assertSee('Ledger Admission Fee')->assertSee('40,000')->assertSee('modal-dialog modal-lg', false);
        $this->post(route('finance.ledgers.charges.template', $registration), ['entry_date' => '2026-12-01', 'template_fingerprint' => $fingerprint])->assertSessionHasNoErrors();
        $this->assertSame(40000, $service->balance($registration->ledgerAccount));
        $this->assertDatabaseHas('journal_entries', ['narration' => 'Ledger Admission Fee', 'entry_date' => '2026-12-01 00:00:00']);
        $this->assertDatabaseHas('journal_entries', ['narration' => 'Ledger Tuition Fee']);
        $this->assertCount(2, JournalEntry::all());
        $head->update(['amount' => '35000.50']);
        $this->post(route('finance.ledgers.charges.template', $registration), ['entry_date' => '2026-12-01', 'template_fingerprint' => $fingerprint])->assertSessionHasErrors('template');
        $template->load('heads.feeHead');
        $this->post(route('finance.ledgers.charges.template', $registration), ['entry_date' => '2026-12-01', 'template_fingerprint' => $service->templateFingerprint($template)])->assertSessionHasErrors('template');
        $this->assertCount(2, JournalEntry::all());
        $this->get(route('finance.ledgers.show', $registration))->assertSee('positive whole amount')->assertSee('35,000.50');
        $head->update(['amount' => 35000]);
        $template->load('heads.feeHead');
        $attempts = 0;
        $failingService = \Mockery::mock(StudentLedgerService::class)->makePartial();
        $failingService->shouldReceive('postFeeCharge')->twice()->andReturnUsing(function (...$arguments) use (&$attempts, $service) {
            if (++$attempts === 2) throw new \RuntimeException('Simulated posting failure');
            return $service->postFeeCharge(...$arguments);
        });
        try {
            $failingService->postTemplateCharges($registration, '2026-12-01', auth()->id(), $service->templateFingerprint($template), 2);
            $this->fail('The second posting should fail.');
        } catch (\RuntimeException $exception) {
            $this->assertSame('Simulated posting failure', $exception->getMessage());
        }
        $this->assertCount(2, JournalEntry::all());
        $this->assertSame(40000, $service->balance($registration->ledgerAccount));
    }

    public function test_missing_template_is_disabled_and_manual_charge_still_works(): void {
        $registration = $this->registration();
        $registration->sessionProgram->program->update(['fee_template_id' => null]);
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('Use the Custom Fee Charge tab.')->assertSee('form="template-charge-form" disabled', false);
        $this->post(route('finance.ledgers.charges.template', $registration), ['entry_date' => '2026-12-01', 'template_fingerprint' => app(StudentLedgerService::class)->templateFingerprint(null)])->assertSessionHasErrors('template');
        $this->post(route('finance.ledgers.charges.store', $registration), ['entry_date' => '2026-12-01', 'amount' => 300, 'narration' => 'Manual charge'])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('journal_entries', ['narration' => 'Manual charge']);
    }
    public function test_challan_numbers_follow_yearly_sequence_and_appear_on_the_voucher(): void {
        $this->travelTo(now()->setDate(2026, 12, 1));
        $registration = $this->registration();
        $service = app(StudentLedgerService::class);
        $service->postFeeCharge($registration, 1000, '2026-12-01', 'Fee', auth()->id());
        $first = $service->generateChallan($registration, 100, '2026-12-10', 'First');
        $this->assertSame('20260001', $first->challan_no);
        $first->delete();
        $second = $service->generateChallan($registration, 100, '2026-12-10', 'Second');
        $this->assertSame('20260002', $second->challan_no);
        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('20260002')->assertSee('Student Profile')->assertSee('Financial Summary')->assertDontSee('This ledger shows entries posted here.');
        $this->get(route('finance.ledgers.show', $registration))->assertSee('bg-warning-subtle text-warning-emphasis', false);
        $this->get(route('challans.print', $second))->assertOk()->assertSee('20260002');
        $this->get(route('challans.download-pdf', $second))->assertOk()->assertHeader('content-type', 'application/pdf');
        $second->update(['challan_no' => '20260010']);
        $this->assertSame('20260011', $service->generateChallan($registration, 100, '2026-12-10', 'After existing number')->challan_no);
        $this->travelTo(now()->setDate(2027, 1, 1));
        $this->assertSame('20270001', $service->generateChallan($registration, 100, '2027-01-10', 'New year')->challan_no);
    }
    public function test_existing_paid_installment_challans_remain_protected(): void {
        $registration = $this->registration();
        $package = $registration->feePackage()->create(['gross_amount' => 1000, 'discount_amount' => 0, 'net_amount' => 1000, 'paid_amount' => 0, 'status' => 'unpaid']);
        $installment = $package->installments()->create(['installment_no' => 1, 'title' => 'Legacy Installment', 'due_date' => now()->addDays(10), 'amount' => 1000, 'paid_amount' => 0, 'status' => 'challan_generated']);
        $challan = $registration->challans()->create(['challan_no' => 'LEGACY-001', 'issue_date' => now()->toDateString(), 'due_date' => now()->addDays(10)->toDateString(), 'subtotal' => 1000, 'total_amount' => 1000, 'paid_amount' => 400, 'status' => 'partial']);
        $challan->items()->create(['fee_installment_id' => $installment->id, 'description' => 'Legacy Installment', 'amount' => 1000]);
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('challans.create'));
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('challans.store'));
        $this->get(route('challans.index'))->assertOk()->assertDontSee('Generate Challan')->assertSee('Partial');
        $this->assertFalse(\Illuminate\Support\Facades\Route::has('payments.index'));
        $this->get(route('challans.show', $challan))->assertOk()->assertDontSee('Record Payment');
        $this->delete(route('challans.destroy', $challan))->assertSessionHas('error');
        $this->delete(route('registrations.destroy', $registration))->assertSessionHas('error');
    }
    public function test_historical_payment_records_remain_protected_when_the_legacy_table_exists(): void {
        $registration = $this->registration();
        $challan = $registration->challans()->create(['challan_no'=>'OLD-RECEIPT','issue_date'=>now()->toDateString(),'due_date'=>now()->toDateString(),'total_amount'=>1000,'paid_amount'=>0,'status'=>'unpaid']);
        \Illuminate\Support\Facades\Schema::create('fee_payments', function (\Illuminate\Database\Schema\Blueprint $table) { $table->id(); $table->unsignedBigInteger('fee_challan_id'); $table->unsignedBigInteger('program_enrollment_id'); $table->softDeletes(); });
        \Illuminate\Support\Facades\DB::table('fee_payments')->insert(['fee_challan_id'=>$challan->id,'program_enrollment_id'=>$registration->id]);
        $this->delete(route('challans.destroy',$challan))->assertSessionHas('error');
        $this->delete(route('registrations.destroy',$registration))->assertSessionHas('error');
        $this->assertDatabaseCount('fee_payments',1);
    }
    public function test_paginated_statement_carries_forward_prior_balance(): void {
        $registration = $this->registration(); $service = app(StudentLedgerService::class);
        foreach (range(1, 22) as $number) $service->postFeeCharge($registration, 100, '2026-12-01', 'Fee '.$number, auth()->id());
        $response = $this->get(route('finance.ledgers.show', ['registration' => $registration, 'statement_page' => 2]));
        $this->assertSame(1500, $response->viewData('opening'));
        $response->assertOk()->assertSee('Fee 21')->assertSee('2,100')->assertSee('2,200');
    }
    public function test_outstanding_challans_cannot_overpay_and_permissions_are_enforced(): void {
        $registration = $this->registration(); $service = app(StudentLedgerService::class);
        $service->postFeeCharge($registration, 1000, '2026-12-01', 'Fee', auth()->id());
        $first = $service->generateChallan($registration, 700, now()->addDay()->toDateString(), 'First');
        $second = $service->generateChallan($registration, 700, now()->addDay()->toDateString(), 'Second');
        $service->markChallanPaid($registration, $first, auth()->id());
        $this->post(route('finance.ledgers.challans.pay', [$registration, $second]))->assertSessionHasErrors('challan');
        $this->assertSame('unpaid', $second->fresh()->status);
        $this->assertSame(300, $service->balance($registration->ledgerAccount));
        $this->actingAs(User::factory()->create())->get(route('finance.ledgers.index'))->assertForbidden();
        $this->post(route('finance.ledgers.charges.store', $registration), ['amount' => 1, 'entry_date' => now()->toDateString(), 'narration' => 'Unauthorized'])->assertForbidden();
    }
    public function test_directory_uses_footer_count_and_preserves_pagination(): void {
        $registration = $this->registration();
        $registration->update(['registration_no' => 'REG-123', 'roll_no' => 'UNI-456']);
        $notice = 'Balances include journal entries posted to Student Ledgers. Existing fee packages and payments are not automatically imported.';
        $response = $this->get(route('finance.ledgers.index'));
        $response->assertOk()->assertSeeInOrder(['Student Ledger Directory', $notice, 'card-footer', 'Showing 1 to 1 of 1 Results'], false)->assertDontSee('1 Registration')
            ->assertSee('class="text-info small mb-0"', false)->assertDontSee('alert alert-info', false)->assertSee('aria-current="page"', false)
            ->assertSeeInOrder(['L-01', 'Reg: REG-123', 'Uni Roll: UNI-456'])->assertSee('ti ti-file-text');
        foreach (range(1, 20) as $number) {
            $student = Student::create(['first_name' => 'Ledger', 'last_name' => 'Student '.$number, 'father_name' => 'Parent', 'cnic' => 'COUNT-'.$number, 'dob' => '2000-01-01', 'gender' => 'Other']);
            ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => $registration->session_program_id, 'college_roll_number' => 'COUNT-'.$number, 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        }
        $offering = $registration->sessionProgram;
        $this->get(route('finance.ledgers.index', ['page' => 2, 'program_id' => $offering->program_id, 'session_id' => $offering->academic_session_id, 'balance_status' => 'cleared']))
            ->assertOk()->assertSee('Showing 16 to 21 of 21 Results')->assertDontSee('21 Registrations')->assertSee('page=1')->assertSee('program_id='.$offering->program_id)->assertSee('session_id='.$offering->academic_session_id)->assertSee('balance_status=cleared');
    }
    public function test_directory_filters_by_identity_program_session_and_posted_balance(): void {
        $pending = $this->registration();
        $students = Student::orderBy('id')->get(); $offerings = SessionProgram::orderBy('id')->get();
        $cleared = ProgramEnrollment::create(['student_id' => $students[1]->id, 'session_program_id' => $offerings[1]->id, 'college_roll_number' => 'CLEAR-002', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        $empty = ProgramEnrollment::create(['student_id' => $students[2]->id, 'session_program_id' => $offerings[2]->id, 'college_roll_number' => 'EMPTY-003', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        $empty->ledgerAccount()->delete();
        $service = app(StudentLedgerService::class);
        $service->postFeeCharge($pending, 500, '2026-12-01', 'Pending fee', auth()->id());
        $service->postFeeCharge($cleared, 200, '2026-12-01', 'Cleared fee', auth()->id());
        $service->postDiscount($cleared, 200, '2026-12-02', 'Waiver', auth()->id());

        $this->get(route('finance.ledgers.index', ['balance_status' => 'pending']))->assertOk()->assertSee('L-01')->assertDontSee('CLEAR-002')->assertDontSee('EMPTY-003');
        $this->get(route('finance.ledgers.index', ['balance_status' => 'cleared']))->assertOk()->assertDontSee('L-01')->assertSee('CLEAR-002')->assertSee('EMPTY-003');
        $this->get(route('finance.ledgers.index', ['search' => $students[1]->cnic]))->assertOk()->assertSee('CLEAR-002')->assertDontSee('L-01');
        $this->get(route('finance.ledgers.index', ['program_id' => $offerings[1]->program_id, 'session_id' => $offerings[1]->academic_session_id, 'balance_status' => 'cleared']))->assertOk()->assertSee('CLEAR-002')->assertDontSee('EMPTY-003')->assertDontSee('L-01');
        $this->get(route('finance.ledgers.index', ['program_id' => $offerings[1]->program_id, 'session_id' => $offerings[2]->academic_session_id]))->assertOk()->assertSee('No Registrations Found');
    }
}

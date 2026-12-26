<?php

namespace Modules\FinanceAccounting\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Contracts\FeeClearance;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LateFineRule;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\SemesterBill;
use Modules\FinanceAccounting\Models\SemesterFee;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SemesterBillingTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $program;

    private FeeHead $tuition;

    private FeeHead $library;

    /** @var array<int, ProgramEnrollment> */
    private array $students;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-10 09:00:00');
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', ['semester-fees', 'semester-billing', 'fee-clearance', 'student-ledgers', 'challans', 'student-semesters'])->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        $this->program = SessionProgram::orderBy('id')->firstOrFail();
        $this->program->program->update(['duration' => 3, 'duration_unit' => 'semester']);
        $this->program->sessionProgramCourses()->delete();
        $this->tuition = FeeHead::create(['title' => 'Tuition X', 'is_active' => true]);
        $this->library = FeeHead::create(['title' => 'Library X', 'is_active' => true]);
        $this->students = Student::orderBy('id')->take(2)->get()->map(fn ($student) => ProgramEnrollment::create([
            'student_id' => $student->id, 'session_program_id' => $this->program->id, 'college_roll_number' => 'BILL-'.$student->id, 'enrollment_date' => '2026-01-01', 'status' => 'active',
        ]))->all();
        foreach ($this->students as $student) $this->startSemester($student, 1);
        foreach ([1, 2] as $semester) {
            foreach ([[$this->tuition, 5000], [$this->library, 1000]] as [$head, $amount]) {
                SemesterFee::create(['session_program_id' => $this->program->id, 'semester_number' => $semester, 'fee_head_id' => $head->id, 'amount' => $amount]);
            }
        }
    }

    private function startSemester(ProgramEnrollment $student, int $number): StudentSemester
    {
        return StudentSemester::create(['registration_id' => $student->id, 'semester_number' => $number, 'status' => 'current', 'started_on' => '2026-09-01']);
    }

    private function semester(ProgramEnrollment $student): StudentSemester
    {
        return StudentSemester::where('registration_id', $student->id)->latest('id')->firstOrFail();
    }

    private function bill(array $students, array $data = [])
    {
        $url = route('finance.semester-billing.show', [$this->program->id, 1]);
        $fingerprint = $this->get($url)->assertOk()->viewData('fingerprint');

        return $this->from($url)->post(route('finance.semester-billing.store', [$this->program->id, 1]), $data + [
            'action' => 'bill', 'fingerprint' => $fingerprint, 'entry_date' => '2026-12-10', 'due_date' => '2026-12-20', 'with_arrears' => '1',
            'students' => collect($students)->mapWithKeys(fn ($student) => [$student->id => $this->semester($student)->id])->all(),
        ]);
    }

    private function balance(ProgramEnrollment $student): int
    {
        return app(StudentLedgerService::class)->balances([$student->id])[$student->id] ?? 0;
    }

    public function test_fee_plans_are_saved_copied_and_validated(): void
    {
        $this->get(route('finance.semester-fees.index'))->assertOk()->assertSee('12,000');
        $this->get(route('finance.semester-fees.edit', $this->program->id))->assertOk()->assertSee('Semester 3')->assertDontSee('Semester 4');

        $url = route('finance.semester-fees.update', $this->program->id);
        $this->put($url, ['fees' => [$this->tuition->id => [1 => '100.5']]])->assertSessionHasErrors("fees.{$this->tuition->id}.1");
        $this->put($url, ['fees' => [$this->tuition->id => [4 => '100']]])->assertSessionHasErrors('fees');
        $this->assertSame(4, SemesterFee::count());
        $this->put($url, ['fees' => [$this->tuition->id => [1 => '7000', 2 => '', 3 => '0']]])->assertSessionHasNoErrors();
        $this->assertSame(1, SemesterFee::count());
        $this->assertDatabaseHas('activity_log', ['event' => 'semester_fees.saved']);

        $copy = route('finance.semester-fees.copy', $this->program->id);
        $this->program->program->update(['fee_template_id' => null]);
        $this->post($copy, ['source_id' => 0])->assertSessionHasErrors('source_id');
        $template = FeeTemplate::create(['title' => 'Template', 'is_active' => true]);
        $template->heads()->create(['fee_head_id' => $this->library->id, 'amount' => 900, 'sort_order' => 1]);
        $this->program->program->update(['fee_template_id' => $template->id]);
        $this->post($copy, ['source_id' => 0])->assertSessionHasNoErrors();
        $this->assertSame([900, 900, 900], SemesterFee::orderBy('semester_number')->pluck('amount')->all());
    }

    public function test_a_class_is_billed_once_with_challans(): void
    {
        [$first, $second] = $this->students;
        app(StudentLedgerService::class)->postFeeCharge($first, 500, '2026-01-01', 'Old Fee', auth()->id());
        $this->get(route('finance.semester-billing.index'))->assertOk()->assertSee('Semester 1: 0 / 2');
        $this->get(route('finance.semester-billing.show', [$this->program->id, 1]))->assertSee('charged by hand');

        $this->bill($this->students)->assertSessionHas('success', '2 students billed. 2 challans generated.')->assertSessionMissing('error');
        $this->assertSame([6500, 6000], [$this->balance($first), $this->balance($second)]);
        $challan = $first->challans()->with('items')->firstOrFail();
        $this->assertSame([6500, 1], [$challan->ledger_amount, $challan->semester_number]);
        $this->assertSame(['Library X' => 1000, 'Tuition X' => 5000, 'Previous Balance' => 500], $challan->items->pluck('amount', 'description')->map(fn ($amount) => (int) $amount)->all());
        $this->assertSame(4, JournalEntry::where('semester_number', 1)->count());
        $this->get(route('challans.print', $challan))->assertOk()->assertSee('Semester 1')->assertSee('Previous Balance');
        $this->get(route('finance.ledgers.show', $first))->assertOk()->assertSee('Balance by Semester')->assertSee('Not Linked to a Semester');

        $this->bill($this->students)->assertSessionHas('error')->assertSessionMissing('success');
        $this->assertSame(2, SemesterBill::count());
        $this->assertSame(6500, $this->balance($first));
        $this->get(route('finance.semester-billing.index'))->assertSee('Semester 1: 2 / 2');
    }

    public function test_changed_fees_and_changed_students_are_refused(): void
    {
        [$first, $second] = $this->students;
        $this->bill([$first], ['fingerprint' => str_repeat('a', 64)])->assertSessionHas('error');
        $this->bill([$first], ['students' => [$first->id => 9999]])->assertSessionHas('error');
        $this->bill([$first], ['students' => [9999 => 1]])->assertSessionHasErrors('students');
        $second->update(['status' => 'frozen']);
        $this->bill([$first, $second])->assertSessionHas('success', '1 student billed. 1 challan generated.')->assertSessionHas('error');
        $this->assertSame(0, $this->balance($second));
    }

    public function test_challans_do_not_repeat_amounts_on_other_unpaid_challans(): void
    {
        [$first] = $this->students;
        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($first, 500, '2026-01-01', 'Old Fee', auth()->id());
        $ledger->generateChallan($first, 500, '2026-12-15', 'Old Fee');
        $this->bill([$first], ['action' => 'charge'])->assertSessionHas('success', '1 student billed.');
        $this->bill([$first], ['action' => 'challan'])->assertSessionHas('success', '1 challan generated.');
        $this->assertSame([500, 6000], $first->challans()->orderBy('id')->pluck('ledger_amount')->all());
        foreach ($first->challans()->get() as $challan) $ledger->markChallanPaid($first, $challan, auth()->id());
        $this->assertSame(0, $this->balance($first));
        $this->bill([$first], ['action' => 'challan'])->assertSessionHas('error');
    }

    public function test_an_unpaid_bill_can_be_reversed_and_billed_again(): void
    {
        [$first] = $this->students;
        $this->bill([$first]);
        $bill = SemesterBill::firstOrFail();
        $this->get(route('finance.semester-billing.reversal', $bill))->assertOk()->assertSee('will be cancelled');
        $this->post(route('finance.semester-billing.reverse', $bill), [])->assertSessionHasErrors('reason');
        $this->post(route('finance.semester-billing.reverse', $bill), ['reason' => 'Wrong fee'])->assertSessionHasNoErrors();
        $this->assertSame(0, $this->balance($first));
        $this->assertSame('cancelled', $first->challans()->firstOrFail()->status);
        $this->assertSame([], app(StudentLedgerService::class)->semesterBalances($first->ledgerAccount));
        $this->post(route('finance.semester-billing.reverse', $bill), ['reason' => 'Again'])->assertSessionHasErrors('bill');
        $this->get(route('finance.semester-billing.show', [$this->program->id, 1]))->assertDontSee('charged by hand;');

        $this->bill([$first])->assertSessionHas('success', '1 student billed. 1 challan generated.');
        $bill = SemesterBill::active()->firstOrFail();
        app(StudentLedgerService::class)->markChallanPaid($first, $bill->challan, auth()->id());
        $this->post(route('finance.semester-billing.reverse', $bill), ['reason' => 'Paid'])->assertSessionHasErrors('bill');
    }

    public function test_payments_record_the_deposit_and_charge_the_late_fine(): void
    {
        [$first, $second] = $this->students;
        $this->put(route('finance.semester-fees.fines'), ['rules' => [['days_late' => 1, 'amount' => 500], ['days_late' => 6, 'amount' => 1000], ['days_late' => '', 'amount' => '']]])->assertSessionHasNoErrors();
        $this->put(route('finance.semester-fees.fines'), ['rules' => [['days_late' => 1, 'amount' => '']]])->assertSessionHasErrors();
        $this->assertSame(2, LateFineRule::count());
        $this->bill($this->students);
        [$one, $two] = FeeChallan::orderBy('id')->get()->all();
        $bank = Bank::create(['bank_name' => 'Deposit Bank', 'account_title' => 'College', 'account_number' => '123', 'branch_code' => '01', 'is_active' => true]);
        $this->travelTo('2026-12-30 09:00:00');

        $this->get(route('finance.ledgers.challans.payment', [$second, $one]))->assertNotFound();
        $this->get(route('finance.ledgers.challans.payment', [$first, $one]))->assertOk()->assertSee('Deposit Bank');
        $this->get(route('challans.print', ['challan' => $one, 'include_fine' => 1]))->assertOk()->assertSee('From 21-12-2026')->assertDontSee('Up to 10th');
        $url = route('finance.ledgers.challans.pay', [$first, $one]);
        $this->post($url, ['deposited_on' => '2026-12-31'])->assertSessionHasErrors('deposited_on');
        $this->post($url, ['deposited_on' => '2026-12-01'])->assertSessionHasErrors('deposited_on');
        $this->post($url, ['deposit_slip_no' => 'S-1'])->assertSessionHasErrors('bank_id');
        $this->post($url, ['waive_fine' => '1'])->assertSessionHasErrors('fine_waiver_reason');
        $this->post($url, ['deposited_on' => '2026-12-22', 'bank_id' => $bank->id, 'deposit_slip_no' => 'S-1'])->assertSessionHasNoErrors()->assertRedirect(route('finance.ledgers.show', $first));

        $one->refresh();
        $this->assertSame(['paid', 500, 6500, 'S-1', '2026-12-22'], [$one->status, (int) $one->fine_amount, (int) $one->paid_amount, $one->deposit_slip_no, $one->deposited_on->toDateString()]);
        $this->assertSame(0, $this->balance($first));
        $this->assertDatabaseHas('journal_entries', ['narration' => 'Late Fine for '.$one->challan_no, 'entry_date' => '2026-12-22 00:00:00', 'semester_number' => 1]);
        $this->get(route('challans.show', $one))->assertOk()->assertSee('Deposit Bank')->assertSee('S-1');

        $url = route('finance.ledgers.challans.pay', [$second, $two]);
        $this->post($url, ['bank_id' => $bank->id, 'deposit_slip_no' => 'S-1'])->assertSessionHasErrors('deposit_slip_no');
        $this->post($url, ['waive_fine' => '1', 'fine_waiver_reason' => 'Bank closed'])->assertSessionHasNoErrors();
        $this->assertSame([0, 'Bank closed'], [(int) $two->refresh()->fine_amount, $two->fine_waiver_reason]);
        $this->assertDatabaseHas('activity_log', ['event' => 'challan.paid']);
    }

    public function test_payments_settle_the_oldest_semester_first(): void
    {
        [$first] = $this->students;
        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($first, 300, '2026-01-01', 'Old', auth()->id());
        $ledger->postFeeCharge($first, 1000, '2026-02-01', 'One', auth()->id(), 1);
        $ledger->postFeeCharge($first, 1000, '2026-09-01', 'Two', auth()->id(), 2);
        $ledger->markChallanPaid($first, $ledger->generateChallan($first, 800, '2026-12-20', 'Part'), auth()->id());
        $this->assertSame([0 => 0, 1 => 500, 2 => 1000], array_map(fn ($item) => $item->outstanding, $ledger->semesterBalances($first->ledgerAccount)));
    }

    public function test_clearance_warns_by_default_and_can_block_with_overrides(): void
    {
        [$first, $second] = $this->students;
        $clearance = app(FeeClearance::class);
        $this->bill($this->students);
        $this->assertSame([6000, 0], [$clearance->check([$first->id])[$first->id]->balance, $clearance->check([$first->id])[$first->id]->arrears]);
        $this->travelTo('2026-12-21 09:00:00');
        $this->assertSame([6000, false], [$clearance->check([$first->id])[$first->id]->arrears, $clearance->check([$first->id])[$first->id]->blocked]);
        $this->get(route('finance.clearance.index'))->assertOk()->assertSee('BILL-'.$first->student_id)->assertSee('Warning');
        $this->get(route('finance.clearance.index', ['search' => 'nobody at all']))->assertOk()->assertSee('No Students With Unpaid Fees');

        $promote = fn ($student) => $this->post(route('student-semesters.apply', $this->program), ['action' => 'promote', 'date' => '2026-12-21', 'students' => [$student->id => $this->semester($student)->id]]);
        $promote($second)->assertSessionHasNoErrors()->assertSessionHas('success', fn ($message) => str_contains($message, 'unpaid fees'));

        $this->put(route('finance.clearance.policy'), ['action' => 'block'])->assertSessionHasNoErrors();
        $promote($first)->assertSessionHasErrors('students');
        $this->assertSame(1, $this->semester($first)->semester_number);
        $this->get(route('student-semesters.show', $this->program))->assertOk()->assertSee('Unpaid Fees');

        $grant = route('finance.clearance.grant', $first->id);
        $this->post($grant, ['valid_until' => '2026-12-20', 'reason' => 'Late'])->assertSessionHasErrors('valid_until');
        $this->post($grant, ['valid_until' => '2026-12-25', 'reason' => 'Installments agreed'])->assertSessionHasNoErrors();
        $this->get(route('finance.clearance.show', $first->id))->assertOk()->assertSee('Installments agreed');
        $override = \Modules\FinanceAccounting\Models\FeeClearanceOverride::firstOrFail();
        $this->assertFalse($clearance->check([$first->id])[$first->id]->blocked);
        $this->travelTo('2026-12-26 09:00:00');
        $this->assertTrue($clearance->check([$first->id])[$first->id]->blocked);
        $this->travelTo('2026-12-22 09:00:00');
        $this->delete(route('finance.clearance.revoke', [$first->id, $override->id]))->assertSessionHasNoErrors();
        $this->assertTrue($clearance->check([$first->id])[$first->id]->blocked);
        $this->post($grant, ['valid_until' => '2026-12-25', 'reason' => 'Agreed again']);
        $promote($first)->assertSessionHasNoErrors();
        $this->assertSame(2, $this->semester($first)->semester_number);
    }

    public function test_a_billed_semester_cannot_be_undone(): void
    {
        [$first] = $this->students;
        $this->bill([$first]);
        $undo = fn () => $this->delete(route('student-semesters.undo', [$first->id, $this->semester($first)->id]));
        $undo()->assertSessionHasErrors('students');
        $this->post(route('finance.semester-billing.reverse', SemesterBill::firstOrFail()), ['reason' => 'Undo']);
        $undo()->assertSessionHasNoErrors();
        $this->assertSame(0, StudentSemester::where('registration_id', $first->id)->count());
    }

    public function test_challan_numbers_continue_beyond_four_digits(): void
    {
        [$first] = $this->students;
        $ledger = app(StudentLedgerService::class);
        $ledger->postFeeCharge($first, 1000, '2026-12-01', 'Fee', auth()->id());
        $ledger->generateChallan($first, 100, '2026-12-20', 'Fee')->update(['challan_no' => '20269999']);
        $this->assertSame('202610000', $ledger->generateChallan($first, 100, '2026-12-20', 'Fee')->challan_no);
        $this->assertSame('202610001', $ledger->generateChallan($first, 100, '2026-12-20', 'Fee')->challan_no);
    }

    public function test_each_screen_needs_its_own_menu(): void
    {
        $this->actingAs(User::factory()->create());
        foreach ([route('finance.semester-fees.index'), route('finance.semester-billing.index'), route('finance.clearance.index')] as $url) $this->get($url)->assertForbidden();
        $this->put(route('finance.clearance.policy'), ['action' => 'block'])->assertForbidden();
    }
}

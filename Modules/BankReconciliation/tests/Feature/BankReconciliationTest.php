<?php

namespace Modules\BankReconciliation\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Validation\ValidationException;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\BankReconciliation\Models\BankStatement;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Modules\FinanceAccounting\Contracts\PayrollLedger;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class BankReconciliationTest extends TestCase
{
    use RefreshDatabase;

    private Bank $bank;

    private FeeChallan $challan;

    private int $cheque;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        $role = Role::create(['name' => 'Cashier', 'slug' => 'cashier', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', 'bank-reconciliation')->value('id'));
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);
        $this->actingAs($user);

        $this->bank = Bank::create(['bank_name' => 'Test Bank', 'branch_code' => '1', 'account_title' => 'College', 'account_number' => '111', 'is_active' => true]);
        $registration = ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'BNK-1', 'enrollment_date' => '2027-01-01', 'status' => 'active']);
        $ledger = app(StudentLedgerService::class);
        $ledger->ensureStudentAccount($registration);
        $ledger->postFeeCharge($registration, 25000, '2027-01-02', 'Fee', null);
        $this->challan = $ledger->generateChallan($registration, 25000, '2027-01-20', 'Fee');
        $ledger->markChallanPaid($registration, $this->challan, null, ['deposited_on' => '2027-01-10', 'bank_id' => $this->bank->id, 'deposit_slip_no' => 'SLIP-0077']);
        $payroll = app(PayrollLedger::class);
        $payroll->accrue(1, '2027-01-31', 'Salaries', 10000, 0, null);
        $this->cheque = $payroll->pay(1, false, '2027-01-12', 'Salaries paid', 9000, $this->bank->id, null, null);
    }

    private function statement(float $closing = 15850.5, float $opening = 0): BankStatement
    {
        $this->post(route('bank-reconciliation.store'), ['bank_id' => $this->bank->id, 'starts_on' => '2027-01-01', 'ends_on' => '2027-01-31', 'opening_balance' => $opening, 'closing_balance' => $closing])->assertSessionHasNoErrors();

        return BankStatement::latest('id')->firstOrFail();
    }

    private function import(BankStatement $statement, string $csv)
    {
        return $this->post(route('bank-reconciliation.import', $statement), ['file' => UploadedFile::fake()->createWithContent('statement.csv', $csv)]);
    }

    public function test_a_statement_is_imported_matched_and_closed(): void
    {
        $statement = $this->statement();
        $this->import($statement, "Date,Description,Reference,Debit,Credit\n11-01-2027,Deposit,slip 77,,\"25,000.00\"\n14-01-2027,Cheque,,9000,\n15-01-2027,Service charges,,150,\n16-01-2027,Rounding,,,0.50\n")->assertSessionHasNoErrors();
        $this->import($statement, "Date,Description,Amount\n11-01-2027,Deposit,5\n")->assertSessionHasErrors('file');
        $this->post(route('bank-reconciliation.close', $statement))->assertSessionHasErrors('statement');
        $this->post(route('bank-reconciliation.auto-match', $statement))->assertSessionHas('success', '1 line matched.');
    }

    public function test_every_line_is_settled_before_closing_and_matches_protect_payments(): void
    {
        $statement = $this->statement();
        $this->import($statement, "Date;Description;Reference;Debit;Credit\n2027-01-11;Deposit;SLIP0077;;25000\n2027-01-14;Cheque;;9000;\n2027-01-15;Service charges;;150;\n2027-01-16;Rounding;;;0.50\n")->assertSessionHasNoErrors();
        $this->get(route('bank-reconciliation.show', $statement))->assertOk()->assertSee('Post as Bank Charge')->assertSee($this->challan->challan_no);
        $this->post(route('bank-reconciliation.auto-match', $statement))->assertSessionHas('success', '2 lines matched.');
        $lines = $statement->lines()->get();
        $this->post(route('bank-reconciliation.lines.match', [$statement, $lines[2]]), ['keys' => ['challan-'.$this->challan->id]])->assertSessionHasErrors('keys');
        $this->post(route('bank-reconciliation.lines.post', [$statement, $lines[3]]))->assertSessionHasErrors('line');
        $this->post(route('bank-reconciliation.lines.post', [$statement, $lines[2]]))->assertSessionHasNoErrors();
        $this->assertSame(['BANK-CHARGES' => 150], $this->charges());
        $this->put(route('bank-reconciliation.lines.note', [$statement, $lines[3]]), ['note' => 'Bank rounding'])->assertSessionHasNoErrors();
        try {
            app(PayrollLedger::class)->reverse($this->cheque, 'Wrong', null);
            $this->fail('A matched payment was reversed.');
        } catch (ValidationException) {
        }
        $this->post(route('bank-reconciliation.close', $statement))->assertSessionHasNoErrors();
        $this->delete(route('bank-reconciliation.lines.unmatch', [$statement, $lines[0]]))->assertSessionHasErrors('statement');
        $this->get(route('bank-reconciliation.index'))->assertOk()->assertSee('Reconciled');

        // The next statement continues from this one, and only the last can be reopened.
        $next = ['bank_id' => $this->bank->id, 'starts_on' => '2027-02-01', 'ends_on' => '2027-02-10', 'closing_balance' => 0];
        $this->travelTo('2027-02-10 09:00:00');
        $this->post(route('bank-reconciliation.store'), $next + ['opening_balance' => 1])->assertSessionHasErrors('opening_balance');
        $this->post(route('bank-reconciliation.store'), ['starts_on' => '2027-01-31'] + $next + ['opening_balance' => 15850.5])->assertSessionHasErrors('starts_on');
        $this->post(route('bank-reconciliation.store'), $next + ['opening_balance' => 15850.5])->assertSessionHasNoErrors();
        $this->post(route('bank-reconciliation.reopen', $statement), ['reason' => 'Fix'])->assertSessionHasErrors('statement');
        $this->delete(route('bank-reconciliation.destroy', BankStatement::latest('id')->first()))->assertSessionHasNoErrors();
        $this->post(route('bank-reconciliation.reopen', $statement), ['reason' => 'Fix'])->assertSessionHasNoErrors();
        $this->delete(route('bank-reconciliation.lines.unmatch', [$statement, $lines[2]]))->assertSessionHasNoErrors();
        $this->assertSame([], $this->charges());
        $this->delete(route('bank-reconciliation.lines.unmatch', [$statement, $lines[1]]))->assertSessionHasNoErrors();
        app(PayrollLedger::class)->reverse($this->cheque, 'Wrong', null);
        $this->assertFalse(app(BankTransactions::class)->forBank($this->bank->id)->has('posting-'.$this->cheque));
    }

    public function test_one_line_can_cover_several_transactions_and_unclear_lines_are_left_for_a_person(): void
    {
        app(BankTransactions::class)->postAdjustment($this->bank->id, '2027-01-12', -9000, 'Same amount', null);
        $statement = $this->statement(7000);
        $this->post(route('bank-reconciliation.lines.store', $statement), ['date' => '2027-01-13', 'description' => 'Cheque', 'direction' => 'out', 'amount' => 9000])->assertSessionHasNoErrors();
        $this->post(route('bank-reconciliation.lines.store', $statement), ['date' => '2027-01-13', 'description' => 'Together', 'direction' => 'in', 'amount' => 16000])->assertSessionHasNoErrors();
        $this->post(route('bank-reconciliation.lines.store', $statement), ['date' => '2027-02-13', 'description' => 'Late', 'direction' => 'in', 'amount' => 1])->assertSessionHasErrors('date');
        $this->post(route('bank-reconciliation.auto-match', $statement))->assertSessionHas('error');
        $line = $statement->lines()->where('amount', 16000)->firstOrFail();
        $this->post(route('bank-reconciliation.lines.match', [$statement, $line]), ['keys' => ['challan-'.$this->challan->id, 'posting-'.$this->cheque]])->assertSessionHasNoErrors();
        $this->delete(route('bank-reconciliation.destroy', $statement))->assertSessionHasErrors('statement');
        $this->delete(route('bank-reconciliation.lines.clear', $statement))->assertSessionHas('success', '1 line removed.');
    }

    public function test_an_import_with_a_problem_adds_nothing(): void
    {
        $statement = $this->statement();
        $this->import($statement, "Date,Description,Debit,Credit\n11-01-2027,Good,,5\n31-02-2027,Bad date,,5\n11-03-2027,Outside,,5\n12-01-2027,No amount,,\n")->assertSessionHasErrors('file');
        $this->assertDatabaseCount('bank_statement_lines', 0);
        $this->get(route('bank-reconciliation.format'))->assertOk();
    }

    private function charges(): array
    {
        return \DB::table('journal_lines as l')->join('ledger_accounts as a', 'a.id', '=', 'l.ledger_account_id')->where('a.code', 'BANK-CHARGES')->groupBy('a.code')->selectRaw('a.code, SUM(l.debit) - SUM(l.credit) AS balance')->pluck('balance', 'code')->map(fn ($value) => (int) $value)->filter()->all();
    }
}

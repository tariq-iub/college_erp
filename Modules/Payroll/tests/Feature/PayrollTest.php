<?php

namespace Modules\Payroll\Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\FacultyHR\Models\Employee;
use Modules\FinanceAccounting\Models\Bank;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Payroll\Models\PayrollRun;
use Modules\Payroll\Models\SalaryComponent;
use Tests\TestCase;

class PayrollTest extends TestCase
{
    use RefreshDatabase;

    private User $clerk;

    private User $approver;

    private Employee $first;

    private Employee $second;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        $this->clerk = $this->user('clerk', ['payroll', 'salary-structures']);
        $this->approver = $this->user('approver', ['payroll', 'payroll-approval']);
        $this->first = $this->employee('EMP-1', 'Amna Test', '2020-01-01');
        $this->second = $this->employee('EMP-2', 'Bilal Test', '2027-01-16');
    }

    private function user(string $slug, array $menus): User
    {
        $role = Role::firstOrCreate(['slug' => $slug], ['name' => ucfirst($slug), 'is_active' => true]);
        $role->menus()->syncWithoutDetaching(Menu::whereIn('slug', $menus)->pluck('id'));
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);

        return $user;
    }

    private function employee(string $code, string $name, string $joined): Employee
    {
        return Employee::create(['employee_code' => $code, 'name' => $name, 'email' => strtolower($code).'@example.test', 'joining_date' => $joined, 'status' => 'active', 'employment_type' => 'permanent', 'basic_salary' => 31000]);
    }

    private function salary(Employee $employee, int $basic, array $items = [], string $from = '2027-01-01')
    {
        return $this->actingAs($this->clerk)->put(route('payroll.salaries.update', $employee), ['effective_from' => $from, 'basic' => $basic, 'items' => $items]);
    }

    private function componentId(string $name): int
    {
        return SalaryComponent::where('name', $name)->value('id');
    }

    private function prepare(): PayrollRun
    {
        $this->actingAs($this->clerk)->post(route('payroll.runs.store'), ['month' => '2027-01'])->assertSessionHasNoErrors();

        return PayrollRun::firstOrFail();
    }

    /** @return array<string, int> Balances of system accounts: debits are positive. */
    private function balances(): array
    {
        return \DB::table('journal_lines as l')->join('ledger_accounts as a', 'a.id', '=', 'l.ledger_account_id')->groupBy('a.code')->selectRaw('a.code, SUM(l.debit) - SUM(l.credit) AS balance')->pluck('balance', 'code')->map(fn ($value) => (int) $value)->filter()->sortKeys()->all();
    }

    public function test_payroll_is_prepared_approved_paid_and_reversed_with_balanced_entries(): void
    {
        $this->salary($this->first, 40000, [$this->componentId('House Rent Allowance') => 10000, $this->componentId('Income Tax') => 5000])->assertSessionHasNoErrors();
        $this->salary($this->second, 31000)->assertSessionHasNoErrors();
        $run = $this->prepare();
        [$a, $b] = $run->payslips->all();
        $this->assertSame([50000, 5000, 45000], [$a->gross, $a->deductions, $a->net]);
        // Joined on the 16th, so 15 of 31 days are not paid.
        $this->assertSame([15.0, 15000, 16000], [$b->unpaid_days, $b->unpaid_amount, $b->net]);
        $this->get(route('payroll.runs.show', $run))->assertOk()->assertSee('Amna Test')->assertDontSee('Approve Payroll');
        $this->post(route('payroll.approval.store', $run))->assertForbidden();

        $this->actingAs($this->approver)->post(route('payroll.approval.store', $run))->assertSessionHasNoErrors();
        $this->assertSame(['PAYROLL-DEDUCTIONS' => -5000, 'SALARY-EXPENSE' => 66000, 'SALARY-PAYABLE' => -61000], $this->balances());
        $this->actingAs($this->clerk)->put(route('payroll.runs.payslips.update', [$run, $a]), ['basic' => 1, 'unpaid_days' => 0])->assertSessionHasErrors('payroll');
        $this->delete(route('payroll.runs.destroy', $run))->assertSessionHasErrors('payroll');

        $bank = Bank::create(['bank_name' => 'Test Bank', 'branch_code' => '1', 'account_title' => 'College', 'account_number' => '111', 'is_active' => true]);
        $pay = ['paid_on' => '2027-01-31', 'bank_id' => $bank->id, 'reference' => 'CHQ-1'];
        $this->actingAs($this->approver)->post(route('payroll.approval.pay', $run), $pay + ['payslips' => [$a->id]])->assertSessionHasNoErrors();
        $this->post(route('payroll.approval.pay', $run), $pay + ['payslips' => [$a->id, $b->id]])->assertSessionHasErrors('payslips');
        $this->post(route('payroll.approval.deductions', $run), ['amount' => 5001] + $pay)->assertSessionHasErrors('amount');
        $this->post(route('payroll.approval.deductions', $run), ['amount' => 5000] + $pay)->assertSessionHasNoErrors();
        $this->assertSame(['BANK-CASH' => -50000, 'SALARY-EXPENSE' => 66000, 'SALARY-PAYABLE' => -16000], $this->balances());
        $this->delete(route('payroll.approval.destroy', $run), ['reason' => 'Mistake'])->assertSessionHasErrors('payroll');
        $this->get(route('payroll.runs.show', $run))->assertOk()->assertSee('CHQ-1');

        foreach ($run->payments()->get() as $payment) $this->delete(route('payroll.approval.reverse', [$run, $payment]), ['reason' => 'Wrong bank'])->assertSessionHasNoErrors();
        $this->assertNull($a->refresh()->payment_id);
        $this->delete(route('payroll.approval.destroy', $run), ['reason' => 'Mistake'])->assertSessionHasNoErrors();
        $this->assertSame([], $this->balances());
        $this->assertNull($run->refresh()->approved_at);
    }

    public function test_salary_changes_apply_from_their_month_and_missing_employees_can_be_added(): void
    {
        $this->salary($this->first, 40000, [], '2026-06-01');
        $this->salary($this->first, 50000, [], '2027-02-01');
        $this->salary($this->first, 1, [], '2026-12-01')->assertSessionHasErrors('effective_from');
        $run = $this->prepare();
        $this->assertSame([40000], $run->payslips->pluck('basic')->all());
        $this->post(route('payroll.runs.store'), ['month' => '2027-01'])->assertSessionHasErrors('month');
        $this->post(route('payroll.runs.store'), ['month' => '2027-02'])->assertSessionHasErrors('month');
        $this->get(route('payroll.runs.show', $run))->assertSee('No salary is set for Bilal Test');

        $this->salary($this->second, 31000);
        $this->post(route('payroll.runs.missing', $run))->assertSessionHas('success');
        $slip = $run->payslips()->where('employee_id', $this->second->id)->firstOrFail();
        $update = fn (array $data) => $this->put(route('payroll.runs.payslips.update', [$run, $slip]), $data + ['basic' => 31000, 'unpaid_days' => 0]);
        $update(['items' => [['name' => 'Fine', 'kind' => 'deduction', 'amount' => 31001]]])->assertSessionHasErrors('payroll');
        $update(['unpaid_days' => 1, 'items' => [['name' => 'Bonus', 'kind' => 'allowance', 'amount' => 3100], ['name' => '', 'kind' => 'allowance', 'amount' => '']]])->assertSessionHasNoErrors();
        $this->assertSame([33000, 33000], [$slip->refresh()->gross, $slip->net]);
        $csv = $this->get(route('payroll.runs.register', $run))->streamedContent();
        $this->assertStringContainsString('Bonus', $csv);
        $this->get(route('payroll.runs.payslips.edit', [$run, $slip]))->assertOk()->assertSee('value="Bonus"', false);
        $this->delete(route('payroll.runs.destroy', $run))->assertSessionHasNoErrors();
        $this->assertDatabaseCount('payslips', 0);
    }

    public function test_staff_see_only_their_own_approved_payslips(): void
    {
        $teacher = $this->user('teacher', []);
        $this->first->update(['user_id' => $teacher->id]);
        $this->salary($this->first, 40000);
        $this->salary($this->second, 31000);
        $run = $this->prepare();
        [$own, $other] = $run->payslips->all();
        $this->actingAs($teacher)->get(route('payroll.my.index'))->assertOk()->assertSee('No Payslips Yet');
        $this->get(route('payroll.my.pdf', $own))->assertNotFound();
        $this->actingAs($this->approver)->post(route('payroll.approval.store', $run))->assertSessionHasNoErrors();
        $this->get(route('payroll.runs.payslips.print', [$run, $own]))->assertOk()->assertSee('Net Pay');
        $this->actingAs($teacher)->get(route('payroll.my.index'))->assertSee('January 2027');
        $this->get(route('payroll.my.pdf', $own))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('payroll.my.pdf', $other))->assertNotFound();
        $this->get(route('payroll.runs.index'))->assertForbidden();
    }

    public function test_salary_screens_and_components_work(): void
    {
        $this->actingAs($this->clerk)->get(route('payroll.salaries.index', ['search' => 'amna']))->assertOk()->assertSee('Amna Test')->assertDontSee('Bilal Test');
        $this->get(route('payroll.salaries.edit', $this->first))->assertOk()->assertSee('value="31000"', false);
        $this->post(route('payroll.salaries.components.store'), ['name' => 'Loan', 'kind' => 'deduction'])->assertSessionHasNoErrors();
        $loan = $this->componentId('Loan');
        $this->salary($this->first, 1000, [$loan => 100]);
        $this->patch(route('payroll.salaries.components.toggle', $loan))->assertSessionHas('success');
        $this->assertSame(0, $this->prepare()->payslips->first()->deductions);
        $this->get(route('payroll.runs.index'))->assertOk()->assertSee('January 2027');
    }
}

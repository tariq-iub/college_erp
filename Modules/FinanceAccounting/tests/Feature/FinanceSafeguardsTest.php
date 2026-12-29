<?php

namespace Modules\FinanceAccounting\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\JournalEntry;
use Modules\FinanceAccounting\Models\LedgerAccount;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class FinanceSafeguardsTest extends TestCase
{
    use RefreshDatabase;

    private function registration(string $menu): ProgramEnrollment
    {
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::where('slug', $menu)->firstOrFail());
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);

        return ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'F-01', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
    }

    public function test_challans_require_the_challan_menu(): void
    {
        $registration = $this->registration('challans');
        $challan = $registration->challans()->create(['challan_no' => 'CH-1', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-10', 'subtotal' => 100, 'total_amount' => 100, 'paid_amount' => 0, 'status' => 'unpaid']);
        $allowed = auth()->user();

        $this->actingAs(User::factory()->create());
        foreach (['challans.index', 'challans.show', 'challans.print', 'challans.download-pdf'] as $name) {
            $this->get(route($name, $name === 'challans.index' ? [] : $challan))->assertForbidden();
        }
        $this->delete(route('challans.destroy', $challan))->assertForbidden();
        $this->assertNotSoftDeleted($challan);

        $this->actingAs($allowed)->get(route('challans.index'))->assertOk();
        $this->get(route('challans.print', $challan))->assertOk();
    }

    public function test_repeating_a_fee_template_requires_an_up_to_date_confirmation(): void
    {
        $registration = $this->registration('student-ledgers');
        $service = app(StudentLedgerService::class);
        $template = FeeTemplate::create(['title' => 'Semester Fees', 'is_active' => true]);
        foreach (['Tuition X' => 5000, 'Library X' => 1000] as $title => $amount) {
            $template->heads()->create(['fee_head_id' => FeeHead::create(['title' => $title, 'is_active' => true])->id, 'amount' => $amount, 'sort_order' => 1]);
        }
        $registration->sessionProgram->program->update(['fee_template_id' => $template->id]);
        $url = route('finance.ledgers.charges.template', $registration);
        $data = ['entry_date' => '2026-12-01', 'template_fingerprint' => $service->templateFingerprint($template->load('heads.feeHead'))];

        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertDontSee('name="confirm_repeat"', false);
        $this->post($url, $data)->assertSessionHasNoErrors();
        $this->post($url, $data)->assertSessionHasErrors('confirm_repeat');
        $this->assertSame(2, JournalEntry::count());

        $this->get(route('finance.ledgers.show', $registration))->assertOk()->assertSee('name="confirm_repeat" value="2"', false);
        $this->post($url, $data + ['confirm_repeat' => 2])->assertSessionHasNoErrors();
        $this->post($url, $data + ['confirm_repeat' => 2])->assertSessionHasErrors('confirm_repeat');
        $this->assertSame(12000, $service->balance($registration->ledgerAccount));
    }

    public function test_registration_contract_reports_activity(): void
    {
        $registration = $this->registration('student-ledgers');
        $finance = app(RegistrationFinance::class);
        $this->assertFalse($finance->hasFinancialActivity($registration->id));
        $this->assertTrue($finance->hasRegistrations([$registration->session_program_id]));
        $this->assertFalse($finance->hasRegistrations([]));

        $challan = $registration->challans()->create(['challan_no' => 'CH-2', 'issue_date' => '2026-12-01', 'due_date' => '2026-12-10', 'subtotal' => 100, 'total_amount' => 100, 'paid_amount' => 0, 'status' => 'unpaid']);
        $challan->delete();
        $this->assertTrue($finance->hasFinancialActivity($registration->id));

        $registration->delete();
        $this->assertTrue($finance->hasRegistrations([$registration->session_program_id]));
    }

    public function test_the_dashboard_reports_only_posted_income_and_expenditure(): void
    {
        $this->registration('student-ledgers');
        $accounts = LedgerAccount::whereIn('code', ['BANK-CASH', 'FEE-REVENUE', 'SALARY-EXPENSE'])->pluck('id', 'code');
        $post = function (string $number, string $debit, string $credit, int $amount, bool $posted = true) use ($accounts) {
            $entry = JournalEntry::create(['entry_number' => $number, 'entry_date' => '2026-12-05', 'narration' => 'Test', 'entry_type' => 'manual']);
            $entry->lines()->createMany([['ledger_account_id' => $accounts[$debit], 'debit' => $amount, 'credit' => 0], ['ledger_account_id' => $accounts[$credit], 'debit' => 0, 'credit' => $amount]]);
            $posted && DB::table('journal_entries')->where('id', $entry->id)->update(['posted_at' => now()]);
        };
        $post('D-1', 'BANK-CASH', 'FEE-REVENUE', 9000);
        $post('D-2', 'SALARY-EXPENSE', 'BANK-CASH', 4000);
        $post('D-3', 'BANK-CASH', 'FEE-REVENUE', 500, false);

        $daily = app('dashboard.FinanceAccounting')->read('revenue', auth()->id(), ['from' => '2026-12-01', 'to' => '2026-12-31'])['daily'];
        $this->assertEquals(['2026-12-05' => ['income' => 9000, 'expense' => 4000]], $daily);
    }
}

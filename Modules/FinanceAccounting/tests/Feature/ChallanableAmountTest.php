<?php

namespace Modules\FinanceAccounting\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Models\FeeChallan;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class ChallanableAmountTest extends TestCase
{
    use RefreshDatabase;

    private ProgramEnrollment $registration;

    private StudentLedgerService $ledger;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $user = User::factory()->create();
        $user->roles()->attach(Role::firstOrCreate(['slug' => config('rbac.super_admin_slug')], ['name' => 'Super Admin', 'is_active' => true]));
        $this->actingAs($user);
        $this->ledger = app(StudentLedgerService::class);
        $this->registration = $this->register(0, 'C-01');
        $this->ledger->postFeeCharge($this->registration, 52000, '2026-12-01', 'Fee', $user->id);
    }

    private function register(int $offering, string $roll): ProgramEnrollment
    {
        return ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::orderBy('id')->skip($offering)->firstOrFail()->id, 'college_roll_number' => $roll, 'enrollment_date' => '2026-12-01', 'status' => 'active']);
    }

    private function generate(int $amount)
    {
        return $this->post(route('finance.ledgers.challans.store', $this->registration), ['amount' => $amount, 'due_date' => now()->addWeek()->toDateString(), 'narration' => 'Fee']);
    }

    /** The amount offered by the form, its limit, and the service must agree. */
    private function assertOffers(int $amount)
    {
        $page = $this->get(route('finance.ledgers.show', $this->registration))->assertOk()->assertSee('max="'.$amount.'" value="'.$amount.'"', false);
        $this->assertSame($amount, $this->ledger->challanable($this->registration)->remaining);

        return $page;
    }

    public function test_an_unpaid_challan_is_taken_off_until_it_is_cancelled(): void
    {
        $this->assertOffers(52000)->assertDontSee('already on unpaid challans');
        $this->generate(30000)->assertSessionHasNoErrors();
        $this->assertOffers(22000)->assertSee('already on unpaid challans');
        $this->generate(22001)->assertSessionHasErrors('amount');
        $this->assertSame(1, FeeChallan::count());

        $this->generate(22000)->assertSessionHasNoErrors();
        $this->assertOffers(0)->assertSee('Unpaid challans cover the full balance.');
        $this->generate(1)->assertSessionHasErrors(['amount' => 'Unpaid challans already cover the pending balance. Cancel one before generating another.']);

        foreach (FeeChallan::all() as $challan) $this->post(route('finance.ledgers.challans.cancel', [$this->registration, $challan]))->assertSessionHas('success');
        $this->assertOffers(52000)->assertDontSee('already on unpaid challans');
        $this->generate(52000)->assertSessionHasNoErrors();
    }

    public function test_a_deleted_challan_frees_its_amount(): void
    {
        $challan = $this->ledger->generateChallan($this->registration, 30000, now()->addWeek()->toDateString(), 'Fee');
        $this->assertOffers(22000);
        $challan->delete();
        $this->assertOffers(52000);
    }

    public function test_a_paid_challan_is_not_taken_off_twice(): void
    {
        $challan = $this->ledger->generateChallan($this->registration, 30000, now()->addWeek()->toDateString(), 'Fee');
        $this->ledger->markChallanPaid($this->registration, $challan, auth()->id());
        $this->assertOffers(22000)->assertDontSee('already on unpaid challans');
        $this->generate(22000)->assertSessionHasNoErrors();
        $this->assertOffers(0);
    }

    public function test_other_registrations_and_installment_challans_are_left_out(): void
    {
        $other = $this->register(1, 'C-02');
        $this->ledger->postFeeCharge($other, 9000, '2026-12-01', 'Fee', auth()->id());
        $this->ledger->generateChallan($other, 9000, now()->addWeek()->toDateString(), 'Fee');
        $this->registration->challans()->create(['challan_no' => 'OLD-1', 'issue_date' => now(), 'due_date' => now(), 'total_amount' => 5000, 'status' => 'unpaid']);
        $this->assertOffers(52000);
    }

    public function test_the_offer_never_goes_below_zero(): void
    {
        $this->ledger->generateChallan($this->registration, 50000, now()->addWeek()->toDateString(), 'Fee');
        $this->ledger->postDiscount($this->registration, 10000, '2026-12-02', 'Discount', auth()->id());
        $this->assertOffers(0);
    }
}

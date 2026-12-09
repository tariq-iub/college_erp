<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Models\StudentFeePackage;
use Tests\TestCase;

class FeeInstallmentTest extends TestCase
{
    use RefreshDatabase;

    private function package(string $total = '10000.00'): StudentFeePackage
    {
        $this->seed(DemoSeeder::class);
        $this->actingAs(User::factory()->create());
        $enrollment = ProgramEnrollment::create(['student_id' => Student::firstOrFail()->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'COL-1', 'enrollment_date' => '2026-12-01', 'status' => 'active']);
        return $enrollment->feePackage()->create(['gross_amount' => $total, 'discount_amount' => 0, 'net_amount' => $total, 'paid_amount' => 0, 'status' => 'unpaid']);
    }
    private function rows(array $amounts): array
    {
        return array_map(fn ($amount) => ['title' => 'Installment', 'due_date' => '2027-01-31', 'amount' => $amount], $amounts);
    }
    public function test_exact_whole_amounts_save_and_initial_split_has_no_decimals(): void
    {
        $package = $this->package();
        $this->get(route('installments.index', $package))->assertOk()->assertSee('Total Package Amount')->assertSee('step="1"', false)->assertSee('value="5000"', false);
        $this->post(route('installments.store', $package), ['installments' => $this->rows([3333, 3333, 3334])])->assertSessionHasNoErrors()->assertRedirect();
        $this->assertEquals(['3333.00', '3333.00', '3334.00'], $package->installments()->pluck('amount')->all());
    }
    public function test_rejects_fractional_zero_and_inexact_amounts(): void
    {
        $package = $this->package();
        $this->post(route('installments.store', $package), ['installments' => $this->rows(['3333.5', 6666])])->assertSessionHasErrors('installments.0.amount');
        $this->post(route('installments.store', $package), ['installments' => $this->rows([0, 10000])])->assertSessionHasErrors('installments.0.amount');
        $this->post(route('installments.store', $package), ['installments' => $this->rows([3333, 3333, 3333])])->assertSessionHas('error');
        $this->assertSame(0, $package->installments()->count());
    }
    public function test_server_initial_split_assigns_remainder_to_last_installment(): void
    {
        $package = $this->package('10001.00');
        $this->get(route('installments.index', $package))->assertOk()
            ->assertSee('value="5000"', false)->assertSee('value="5001"', false);
    }
    public function test_fractional_package_total_is_never_rounded_and_paid_schedule_is_protected(): void
    {
        $package = $this->package('10000.25');
        $this->get(route('installments.index', $package))->assertOk()->assertSee('positive whole number');
        $this->post(route('installments.store', $package), ['installments' => $this->rows([10000])])->assertSessionHas('error');
        $package->update(['net_amount' => '10000.00']);
        $installment = $package->installments()->create(['installment_no' => 1, 'title' => 'Existing', 'due_date' => '2027-01-31', 'amount' => 10000, 'paid_amount' => 100, 'status' => 'partial']);
        $this->post(route('installments.store', $package), ['installments' => $this->rows([10000])])->assertSessionHas('error');
        $this->assertFalse($installment->fresh()->trashed());
    }
}

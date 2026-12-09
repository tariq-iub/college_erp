<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\Admissions\Models\Student;
use Tests\TestCase;

class EnrollmentLedgerViewTest extends TestCase
{
    use RefreshDatabase;

    public function test_ledger_renders_empty_and_populated_states_with_existing_actions(): void
    {
        $this->seed(DemoSeeder::class);
        $enrollment = ProgramEnrollment::create([
            'student_id' => Student::where('cnic', 'DEMO-STUDENT-001')->firstOrFail()->id,
            'session_program_id' => SessionProgram::firstOrFail()->id,
            'registration_no' => 'REG-001', 'roll_no' => 'ROLL-001', 'college_roll_number' => 'COLLEGE-001',
            'enrollment_date' => '2026-11-01', 'status' => 'active',
        ]);
        $this->actingAs(User::factory()->create());
        $this->get(route('enrollments.show', $enrollment))->assertOk()
            ->assertSee('Ayesha Khan')->assertSee('No fee package has been assigned')
            ->assertSee('No Installments Found')->assertSee('No Challans Found');

        $package = $enrollment->feePackage()->create([
            'gross_amount' => 1000, 'discount_amount' => 100, 'net_amount' => 900,
            'paid_amount' => 200, 'status' => 'partial',
        ]);
        $package->installments()->create([
            'installment_no' => 1, 'title' => 'First Installment', 'due_date' => '2026-12-01',
            'amount' => 900, 'paid_amount' => 200, 'status' => 'partial',
        ]);
        $challan = $enrollment->challans()->create([
            'challan_no' => 'CH-001', 'issue_date' => '2026-11-01', 'due_date' => '2026-12-01',
            'total_amount' => 900, 'paid_amount' => 200, 'status' => 'partial',
        ]);

        $this->get(route('enrollments.show', $enrollment))->assertOk()
            ->assertSee('700.00')->assertSee('First Installment')->assertSee('CH-001')
            ->assertSee(route('installments.index', $package))
            ->assertSee(route('challans.print', $challan))
            ->assertSee(route('payments.create', ['challan_id' => $challan->id]));
    }
}

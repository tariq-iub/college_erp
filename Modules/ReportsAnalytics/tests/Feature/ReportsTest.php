<?php

namespace Modules\ReportsAnalytics\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Contracts\CourseRoster;
use Modules\Academics\Models\Course;
use Modules\Academics\Models\SessionProgram;
use Modules\Academics\Models\StudentSemester;
use Modules\Admissions\Models\Student;
use Modules\Examinations\Contracts\ResultFigures;
use Modules\FinanceAccounting\Models\Bank;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\FinanceAccounting\Services\StudentLedgerService;
use Modules\IdentityAccess\Models\Role;
use Modules\Teaching\Contracts\AttendanceFigures;
use Tests\TestCase;

class ReportsTest extends TestCase
{
    use RefreshDatabase;

    private ProgramEnrollment $registration;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class, DemoSeeder::class]);
        ProgramEnrollment::query()->update(['status' => 'pending']);
        $student = Student::firstOrFail();
        $student->forceFill(['first_name' => '=Sana', 'last_name' => 'Test', 'gender' => 'Female', 'cnic' => '35202-1234567-2'])->save();
        $this->registration = ProgramEnrollment::create(['student_id' => $student->id, 'session_program_id' => SessionProgram::firstOrFail()->id, 'college_roll_number' => 'RPT-1', 'enrollment_date' => '2027-01-01', 'status' => 'active']);
    }

    private function as(string $slug): static
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach(Role::where('slug', $slug)->firstOrFail());

        return $this->actingAs($user);
    }

    private function csv(string $route, array $query = []): string
    {
        return $this->get(route($route, $query + ['format' => 'csv']))->assertOk()->streamedContent();
    }

    public function test_existing_report_roles_gain_no_student_or_financial_details(): void
    {
        $this->as('report-viewer')->get(route('reports.index'))->assertOk()->assertSee('Your role has no reports yet');
        $this->get(route('academic-reports.registration-return'))->assertForbidden();
        $this->get(route('financial-reports.defaulters'))->assertForbidden();
        $this->as('finance-officer')->get(route('reports.index'))->assertOk()->assertSee('Trial Balance')->assertDontSee('Attendance Shortage');
        $this->get(route('academic-reports.strength'))->assertForbidden();
        $this->get(route('finance.index'))->assertOk()->assertSee('Owed by Students');
    }

    public function test_the_reports_page_shows_both_groups_side_by_side(): void
    {
        $page = $this->as('administrator')->get(route('reports.index'))->assertOk()->assertSeeInOrder(['Academic Reports', 'Financial Reports']);
        $this->assertSame(2, substr_count($page->getContent(), 'col-12 col-md-6'));
        foreach (['academic-reports.strength', 'academic-reports.registration-return', 'academic-reports.attendance', 'academic-reports.results', 'financial-reports.defaulters', 'financial-reports.collections', 'financial-reports.income', 'financial-reports.trial-balance'] as $route) {
            $page->assertSee('href="'.route($route).'" class="report-link"', false);
        }
        $this->as('finance-officer')->get(route('reports.index'))->assertSee('Financial Reports')->assertDontSee('col-12 col-md-6', false);
    }

    public function test_financial_reports_agree_with_the_ledger(): void
    {
        $bank = Bank::create(['bank_name' => 'Test Bank', 'branch_code' => '1', 'account_title' => 'College', 'account_number' => '111', 'is_active' => true]);
        $ledger = app(StudentLedgerService::class);
        $ledger->ensureStudentAccount($this->registration);
        $ledger->postFeeCharge($this->registration, 5000, '2027-01-02', 'Fee', null);
        $challan = $ledger->generateChallan($this->registration, 3000, '2027-01-20', 'Fee');
        $ledger->markChallanPaid($this->registration, $challan, null, ['deposited_on' => '2027-01-10', 'bank_id' => $bank->id, 'deposit_slip_no' => 'S-1']);
        $ledger->postDiscount($this->registration, 500, '2027-01-11', 'Merit', null);
        $this->as('administrator');
        foreach (['defaulters', 'collections', 'income', 'trial-balance'] as $report) $this->get(route('financial-reports.'.$report))->assertOk()->assertDontSee('Nothing to Show');
        $this->assertStringContainsString("RPT-1,\"'=Sana Test\"", $this->csv('financial-reports.defaulters'));
        $this->assertStringContainsString('1500,1500,No', $this->csv('financial-reports.defaulters'));
        $this->assertStringContainsString('Total,,,,,,,0,3000', $this->csv('financial-reports.collections'));
        $this->assertStringNotContainsString('Total', $this->csv('financial-reports.collections', ['from' => '2027-01-11']));
        $this->assertStringContainsString('Surplus,,4500', $this->csv('financial-reports.income', ['from' => '2027-01-01', 'to' => '2027-01-31']));
        $this->assertStringContainsString('Total,,,5000,5000', $this->csv('financial-reports.trial-balance'));
        $this->get(route('financial-reports.income', ['from' => '2027-02-01', 'to' => '2027-01-01']))->assertSessionHasErrors('to');
    }

    public function test_academic_reports_show_strength_returns_and_attendance_shortage(): void
    {
        $course = Course::create(['course_code' => 'RPT-101', 'title' => 'Reporting', 'theory_credits' => 3]);
        $semester = StudentSemester::create(['registration_id' => $this->registration->id, 'semester_number' => 1, 'started_on' => '2027-01-01']);
        $semester->courses()->create(['course_id' => $course->id, 'credit_hours' => 3, 'course_category' => 'core']);
        $taken = array_key_first(app(CourseRoster::class)->registeredCourses([$this->registration->id]));
        $this->mock(AttendanceFigures::class)->shouldReceive('forCourseRegistrations')->andReturn([$taken => (object) ['held' => 10, 'attended' => 7, 'percent' => 70]]);
        $program = ['program_id' => $this->registration->session_program_id];
        $this->as('administrator');
        $this->assertStringContainsString(',1,0,1,0,0,0,"Semester 1: 1"', $this->csv('academic-reports.strength', $program));
        $this->get(route('academic-reports.strength'))->assertOk();
        $this->assertStringContainsString('35202-1234567-2', $this->csv('academic-reports.registration-return', $program));
        $this->get(route('academic-reports.registration-return'))->assertOk()->assertSee('Select a program');
        $this->assertStringContainsString('"RPT-101 Reporting",10,7,70', $this->csv('academic-reports.attendance', $program));
        $this->assertStringNotContainsString('RPT-101', $this->csv('academic-reports.attendance', $program + ['below' => 70]));
        $this->get(route('academic-reports.results'))->assertOk();
    }

    public function test_exam_results_are_summarised_per_exam(): void
    {
        $this->mock(ResultFigures::class)->shouldReceive('published')->andReturn([(object) ['id' => 1, 'title' => 'Final', 'kind' => 'Regular', 'session_program_id' => $this->registration->session_program_id, 'semester_number' => 1, 'result_date' => '2027-01-20', 'students' => 4, 'passed' => 3, 'absences' => 1, 'average' => 61.5]]);
        $this->as('administrator');
        $this->assertStringContainsString(',1,4,3,1,75,61.5,1', $this->csv('academic-reports.results'));
        $this->get(route('academic-reports.results'))->assertOk()->assertSee('Final');
    }
}

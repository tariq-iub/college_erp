<?php

namespace Modules\FacultyHR\Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Database\Seeders\RoleMenuSeeder;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\FacultyHR\Contracts\EmployeeDirectory;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;
use Modules\FacultyHR\Models\LeaveType;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Modules\Payroll\Models\PayrollRun;
use Tests\TestCase;

class LeaveTest extends TestCase
{
    use RefreshDatabase;

    private User $office;

    private User $teacher;

    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2027-01-31 09:00:00');
        $this->seed([RoleSeeder::class, MenuSeeder::class, RoleMenuSeeder::class]);
        $this->office = $this->user('office', ['leave-requests', 'payroll', 'salary-structures']);
        $this->teacher = $this->user('own', ['my-leave']);
        $this->employee = Employee::create(['employee_code' => 'E-1', 'name' => 'Amna Test', 'email' => 'e1@example.test', 'joining_date' => '2020-01-01', 'status' => 'active', 'employment_type' => 'permanent', 'user_id' => $this->teacher->id]);
    }

    private function user(string $slug, array $menus): User
    {
        $role = Role::create(['slug' => $slug, 'name' => ucfirst($slug), 'is_active' => true]);
        $role->menus()->attach(Menu::whereIn('slug', $menus)->pluck('id'));
        $user = User::factory()->create(['is_active' => true]);
        $user->roles()->attach($role);

        return $user;
    }

    private function ask(string $type, string $from, string $to, array $more = [])
    {
        return $this->actingAs($this->teacher)->post(route('leave.my.store'), $more + ['leave_type_id' => LeaveType::where('name', $type)->value('id'), 'starts_on' => $from, 'ends_on' => $to, 'reason' => 'Family']);
    }

    public function test_an_employee_requests_leave_and_the_office_decides(): void
    {
        $this->actingAs($this->teacher)->get(route('leave.my.index'))->assertOk()->assertSee('12 Left, 0 Used');
        $this->ask('Casual Leave', '2027-01-04', '2027-01-13')->assertSessionHasNoErrors();
        $this->ask('Casual Leave', '2027-01-13', '2027-01-14')->assertSessionHasErrors('starts_on');
        $this->ask('Casual Leave', '2027-02-01', '2027-02-03')->assertSessionHasErrors('leave_type_id');
        $this->ask('Medical Leave', '2026-12-31', '2027-01-01')->assertSessionHasErrors('ends_on');
        $this->ask('Medical Leave', '2027-03-01', '2027-03-02', ['half_day' => 1])->assertSessionHasErrors('half_day');
        $this->ask('Medical Leave', '2027-03-01', '2027-03-01', ['half_day' => 1])->assertSessionHasNoErrors();
        [$long, $half] = LeaveRequest::orderBy('id')->get()->all();
        $this->assertSame([10.0, 0.5], [$long->days, $half->days]);
        $this->get(route('leave.requests.index'))->assertForbidden();
        $this->post(route('leave.requests.approve', $long))->assertForbidden();
        $this->delete(route('leave.my.destroy', $half))->assertSessionHasNoErrors();

        $this->actingAs($this->office)->get(route('leave.requests.index', ['search' => 'amna']))->assertOk()->assertSee('Casual Leave');
        $this->get(route('leave.requests.show', $long))->assertOk()->assertSee('Approve Leave');
        $this->post(route('leave.requests.approve', $long))->assertSessionHasNoErrors();
        $this->post(route('leave.requests.approve', $long))->assertSessionHasErrors('leave');
        $this->actingAs($this->teacher)->get(route('leave.my.index'))->assertSee('2 Left, 10 Used');
        $this->delete(route('leave.my.destroy', $long))->assertSessionHasErrors('leave');
        $this->actingAs($this->office)->post(route('leave.requests.refuse', $long), ['note' => 'Recalled'])->assertSessionHasNoErrors();
        $this->assertSame('cancelled', $long->refresh()->status);
    }

    public function test_nobody_decides_their_own_leave_or_touches_leave_of_others(): void
    {
        $this->employee->update(['user_id' => $this->office->id]);
        $this->actingAs($this->office)->post(route('leave.requests.store'), ['employee_id' => $this->employee->id, 'leave_type_id' => LeaveType::first()->id, 'starts_on' => '2027-01-05', 'ends_on' => '2027-01-05', 'reason' => 'x'])->assertSessionHasNoErrors();
        $leave = LeaveRequest::firstOrFail();
        $this->post(route('leave.requests.approve', $leave))->assertSessionHasErrors('leave');
        $this->ask('Casual Leave', '2027-01-04', '2027-01-04')->assertForbidden();
        Employee::create(['employee_code' => 'E-2', 'name' => 'Other', 'email' => 'e2@example.test', 'status' => 'active', 'employment_type' => 'permanent', 'user_id' => $this->teacher->id]);
        $this->delete(route('leave.my.destroy', $leave))->assertNotFound();
        $this->assertSame('pending', $leave->refresh()->status);
    }

    public function test_approved_unpaid_leave_reduces_the_salary_of_each_month(): void
    {
        $this->ask('Unpaid Leave', '2027-01-30', '2027-02-02')->assertSessionHasNoErrors();
        $this->ask('Casual Leave', '2027-01-05', '2027-01-06')->assertSessionHasNoErrors();
        $directory = app(EmployeeDirectory::class);
        $this->assertSame([], $directory->unpaidLeaveDays([$this->employee->id], '2027-01-01', '2027-01-31'));
        $this->actingAs($this->office);
        foreach (LeaveRequest::all() as $leave) $this->post(route('leave.requests.approve', $leave))->assertSessionHasNoErrors();
        $this->assertSame([$this->employee->id => 2.0], $directory->unpaidLeaveDays([$this->employee->id], '2027-01-01', '2027-01-31'));
        $this->assertSame([$this->employee->id => 2.0], $directory->unpaidLeaveDays([$this->employee->id], '2027-02-01', '2027-02-28'));

        $this->put(route('payroll.salaries.update', $this->employee), ['effective_from' => '2027-01-01', 'basic' => 31000, 'items' => []])->assertSessionHasNoErrors();
        $this->post(route('payroll.runs.store'), ['month' => '2027-01'])->assertSessionHasNoErrors();
        $run = PayrollRun::firstOrFail();
        $slip = $run->payslips->first();
        $this->assertSame([2.0, 2000, 29000, 'Unpaid leave: 2 days'], [$slip->unpaid_days, $slip->unpaid_amount, $slip->net, $slip->remarks]);
        $this->get(route('payroll.runs.show', $run))->assertOk()->assertDontSee('approved after these payslips');
        $slip->update(['unpaid_days' => 0]);
        $this->get(route('payroll.runs.show', $run))->assertOk()->assertSee('approved after these payslips');

        // A type that becomes paid later does not change leave already decided.
        $type = LeaveType::where('name', 'Unpaid Leave')->firstOrFail();
        $this->put(route('leave.requests.types.update', $type), ['name' => 'Unpaid Leave', 'is_paid' => 1, 'is_active' => 1])->assertSessionHasNoErrors();
        $this->assertSame([$this->employee->id => 2.0], $directory->unpaidLeaveDays([$this->employee->id], '2027-01-01', '2027-01-31'));
    }

    public function test_the_dashboard_counts_attendance_on_working_days(): void
    {
        $late = Employee::create(['employee_code' => 'E-2', 'name' => 'Bilal Test', 'email' => 'e2@example.test', 'joining_date' => '2020-01-01', 'status' => 'active', 'employment_type' => 'permanent']);
        Employee::create(['employee_code' => 'E-3', 'name' => 'New Test', 'email' => 'e3@example.test', 'joining_date' => '2027-01-20', 'status' => 'active', 'employment_type' => 'permanent']);
        foreach (['2027-01-04' => 'late', '2027-01-21' => 'present'] as $day => $status) {
            Attendance::create(['employee_id' => $late->id, 'date' => $day, 'check_in' => "$day 08:00:00", 'source' => 'web', 'status' => $status]);
        }
        LeaveRequest::create(['employee_id' => $this->employee->id, 'leave_type_id' => LeaveType::value('id'), 'starts_on' => '2027-01-04', 'ends_on' => '2027-01-05', 'days' => 2, 'reason' => 'Family', 'status' => 'approved', 'is_paid' => true]);

        $read = fn (bool $own) => app('dashboard.FacultyHR')->read('attendance', $this->teacher->id, ['from' => '2027-01-01', 'to' => '2027-01-31', 'own' => $own])['daily'];
        $this->assertEquals([
            '2027-01-04' => ['present' => 0, 'late' => 1, 'absent' => 0, 'leave' => 1],
            '2027-01-21' => ['present' => 1, 'late' => 0, 'absent' => 2, 'leave' => 0],
        ], $read(false));
        $this->assertEquals([
            '2027-01-04' => ['present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 1],
            '2027-01-21' => ['present' => 0, 'late' => 0, 'absent' => 1, 'leave' => 0],
        ], $read(true));
    }
}

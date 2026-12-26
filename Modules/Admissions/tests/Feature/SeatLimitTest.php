<?php

namespace Modules\Admissions\Tests\Feature;

use App\Models\User;
use Database\Seeders\DemoSeeder;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\Academics\Models\SessionProgram;
use Modules\Admissions\Models\Student;
use Modules\FinanceAccounting\Contracts\RegistrationFinance;
use Modules\FinanceAccounting\Models\ProgramEnrollment;
use Modules\IdentityAccess\Models\Menu;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class SeatLimitTest extends TestCase
{
    use RefreshDatabase;

    private SessionProgram $full;

    private SessionProgram $open;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed([DemoSeeder::class, MenuSeeder::class]);
        $role = Role::create(['name' => 'Tester', 'slug' => 'tester', 'is_active' => true]);
        $role->menus()->attach(Menu::where('route_pattern', 'like', 'registrations.%')->pluck('id'));
        $user = User::factory()->create();
        $user->roles()->attach($role);
        $this->actingAs($user);
        [$this->full, $this->open] = SessionProgram::orderBy('id')->take(2)->get();
        $this->full->update(['allowed_seats' => 1]);
    }

    private function data(int $student, array $changes = []): array
    {
        return $changes + ['student_id' => Student::orderBy('id')->skip($student)->firstOrFail()->id, 'session_program_id' => $this->full->id, 'college_roll_number' => "C-$student", 'registration_date' => '2026-12-01', 'status' => 'active'];
    }

    private function filled(): int
    {
        return app(RegistrationFinance::class)->occupiedSeats([$this->full->id])[$this->full->id];
    }

    public function test_a_full_program_accepts_no_more_registrations(): void
    {
        $store = route('registrations.store');
        $this->post($store, $this->data(0))->assertSessionHasNoErrors();
        $this->post($store, $this->data(1))->assertSessionHasErrors('session_program_id');
        $this->get(route('registrations.create'))->assertOk()->assertSee('data-seats="Full"', false);

        // A dropped registration can be recorded without a seat, but not reactivated.
        $this->post($store, $this->data(1, ['status' => 'dropped']))->assertSessionHasNoErrors();
        $dropped = ProgramEnrollment::where('status', 'dropped')->firstOrFail();
        $this->put(route('registrations.update', $dropped), $this->data(1))->assertSessionHasErrors('session_program_id');
        $this->assertSame('dropped', $dropped->fresh()->status);

        // Moving in from another program needs a seat too.
        $this->post($store, $this->data(2, ['session_program_id' => $this->open->id]))->assertSessionHasNoErrors();
        $other = ProgramEnrollment::where('session_program_id', $this->open->id)->firstOrFail();
        $this->put(route('registrations.update', $other), $this->data(2))->assertSessionHasErrors('session_program_id');
        $this->assertSame($this->open->id, $other->fresh()->session_program_id);
        $this->assertSame(1, $this->filled());

        // Dropping the first student frees the seat.
        $this->put(route('registrations.update', ProgramEnrollment::where('college_roll_number', 'C-0')->firstOrFail()), $this->data(0, ['status' => 'dropped']))->assertSessionHasNoErrors();
        $this->put(route('registrations.update', $dropped), $this->data(1))->assertSessionHasNoErrors();
    }

    public function test_restoring_a_registration_needs_a_free_seat(): void
    {
        $this->post(route('registrations.store'), $this->data(0));
        $first = ProgramEnrollment::firstOrFail();
        $this->delete(route('registrations.destroy', $first));
        $this->post(route('registrations.store'), $this->data(1))->assertSessionHasNoErrors();

        $this->post(route('registrations.restore', $first->id))->assertSessionHas('error');
        $this->assertSoftDeleted($first);
        $this->full->update(['allowed_seats' => 2]);
        $this->post(route('registrations.restore', $first->id))->assertSessionHas('success');
        $this->assertNotSoftDeleted($first);
    }

    public function test_registrations_in_an_overfilled_program_stay_editable(): void
    {
        foreach ([0, 1] as $student) {
            $data = $this->data($student);
            ProgramEnrollment::create(['enrollment_date' => $data['registration_date']] + $data);
        }
        $this->assertSame(2, $this->filled());
        $registration = ProgramEnrollment::firstOrFail();
        $this->put(route('registrations.update', $registration), $this->data(0, ['remarks' => 'Edited', 'status' => 'frozen']))->assertSessionHasNoErrors();
        $this->assertSame('Edited', $registration->fresh()->remarks);
    }

    public function test_programs_without_a_seat_limit_stay_open(): void
    {
        SessionProgram::whereKey($this->full->id)->update(['allowed_seats' => 0]);
        $this->post(route('registrations.store'), $this->data(0))->assertSessionHasNoErrors();
    }
}

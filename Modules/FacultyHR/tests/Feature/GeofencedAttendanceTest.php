<?php

namespace Modules\FacultyHR\Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Mockery\MockInterface;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Services\AttendanceService;
use Modules\Settings\Contracts\AttendanceGeofence;
use Tests\TestCase;

class GeofencedAttendanceTest extends TestCase
{
    use RefreshDatabase;

    private const DENIED = 'Attendance denied: You are currently 120m away from College.';
    private Employee $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->travelTo('2026-12-29 09:00:00');
        $user = User::factory()->create();
        $this->employee = Employee::create(['employee_code' => 'G01', 'name' => 'Employee', 'email' => 'geo@example.test', 'user_id' => $user->id, 'status' => 'active']);
        $this->actingAs($user);
    }

    /** Latitude 1 is on campus (7 m away); anything else is 120 m away. */
    private function geofence(bool $active = true): void
    {
        $this->mock(AttendanceGeofence::class, function (MockInterface $mock) use ($active) {
            $mock->shouldReceive('isActive')->andReturn($active);
            $mock->shouldReceive('verify')->andReturnUsing(fn (float $latitude) => $latitude === 1.0
                ? ['allowed' => true, 'distance_meters' => 7, 'allowed_radius' => 15, 'message' => '']
                : ['allowed' => false, 'distance_meters' => 120, 'allowed_radius' => 15, 'message' => self::DENIED]);
        });
    }

    public function test_check_in_and_out_on_campus_store_the_location(): void
    {
        $this->geofence();
        $this->postJson(route('attendance.self'), ['action' => 'in', 'latitude' => 1, 'longitude' => 2.1234567])->assertOk()->assertExactJson(['message' => 'Checked in successfully.']);
        $this->assertDatabaseHas('attendances', ['employee_id' => $this->employee->id, 'check_in_latitude' => 1, 'check_in_longitude' => 2.1234567, 'check_in_distance_meters' => 7, 'check_out_latitude' => null]);
        $this->travelTo('2026-12-29 17:00:00');
        $this->post(route('attendance.self'), ['action' => 'out', 'latitude' => 1, 'longitude' => 3])->assertRedirect()->assertSessionHas('success', 'Checked out successfully.');
        $this->assertDatabaseHas('attendances', ['check_in_longitude' => 2.1234567, 'check_out' => '2026-12-29 17:00:00', 'check_out_latitude' => 1, 'check_out_longitude' => 3, 'check_out_distance_meters' => 7]);
    }

    public function test_check_in_and_out_are_rejected_off_campus_or_without_coordinates(): void
    {
        $this->geofence();
        $off = ['latitude' => 5, 'longitude' => 5];
        $this->postJson(route('attendance.self'), ['action' => 'in'] + $off)->assertUnprocessable()->assertJsonValidationErrors(['attendance' => self::DENIED]);
        $this->post(route('attendance.self'), ['action' => 'in'] + $off)->assertRedirect()->assertSessionHasErrors(['attendance' => self::DENIED]);
        $this->post(route('attendance.self'), ['action' => 'in'])->assertSessionHasErrors(['latitude', 'longitude']);
        $this->postJson(route('attendance.self'), ['action' => 'in', 'latitude' => 91, 'longitude' => 'x'])->assertUnprocessable()->assertJsonValidationErrors(['latitude', 'longitude']);
        $this->assertDatabaseCount('attendances', 0);

        $this->postJson(route('attendance.self'), ['action' => 'in', 'latitude' => 1, 'longitude' => 1])->assertOk();
        $this->travelTo('2026-12-29 17:00:00');
        $this->postJson(route('attendance.self'), ['action' => 'out'] + $off)->assertUnprocessable();
        $this->postJson(route('attendance.self'), ['action' => 'out'])->assertUnprocessable();
        $this->assertNull(Attendance::first()->check_out);
    }

    public function test_attendance_works_without_an_active_geofence_or_the_new_columns(): void
    {
        $this->geofence(false);
        Schema::table('attendances', fn ($table) => $table->dropColumn(['check_in_latitude', 'check_in_longitude', 'check_in_distance_meters', 'check_out_latitude', 'check_out_longitude', 'check_out_distance_meters']));
        $this->post(route('attendance.self'), ['action' => 'in'])->assertSessionHas('success');
        $this->travelTo('2026-12-29 17:00:00');
        $this->post(route('attendance.self'), ['action' => 'out'])->assertSessionHas('success');
        app(AttendanceService::class)->recordPunch($this->employee, CarbonImmutable::parse('2026-12-29 08:00:00'), 'zkteco_usb');
        app(AttendanceService::class)->recordPunch($this->employee, CarbonImmutable::parse('2026-12-29 18:00:00'), 'zkteco_usb');
        $this->assertDatabaseHas('attendances', ['check_in' => '2026-12-29 08:00:00', 'check_out' => '2026-12-29 18:00:00']);
    }

    public function test_device_punches_ignore_the_geofence_and_never_keep_another_punchs_location(): void
    {
        $this->geofence();
        $service = app(AttendanceService::class);
        $this->postJson(route('attendance.self'), ['action' => 'in', 'latitude' => 1, 'longitude' => 2])->assertOk();
        $service->recordPunch($this->employee, CarbonImmutable::parse('2026-12-29 08:00:00'), 'zkteco_usb');
        $this->assertDatabaseHas('attendances', ['check_in' => '2026-12-29 08:00:00', 'check_in_latitude' => null, 'check_in_distance_meters' => null, 'check_out' => '2026-12-29 09:00:00', 'check_out_longitude' => 2, 'check_out_distance_meters' => 7]);
        $service->recordPunch($this->employee, CarbonImmutable::parse('2026-12-29 17:00:00'), 'zkteco_usb');
        $this->assertDatabaseHas('attendances', ['check_out' => '2026-12-29 17:00:00', 'check_out_longitude' => null, 'check_out_distance_meters' => null]);
    }

    public function test_the_header_dropdown_asks_for_a_location_only_while_the_geofence_is_active(): void
    {
        $this->geofence(false);
        $this->get(route('dashboard'))->assertOk()->assertSee('data-geofence-enabled="0"', false)->assertDontSee('geolocation.js');
        $this->geofence();
        $this->get(route('dashboard'))->assertOk()->assertSee('data-geofence-enabled="1"', false)->assertSee('geolocation.js');
    }
}

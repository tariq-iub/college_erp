<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Modules\FacultyHR\Models\BiometricDevice;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Services\AttendanceService;
use Modules\FacultyHR\Services\ZKTecoClient;
use Modules\FacultyHR\Services\ZKTecoSyncService;
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class EmployeeAttendanceTest extends TestCase
{
    use RefreshDatabase;

    public function test_network_sync_processes_punches_and_reports_unknown_ids(): void
    {
        $employee = Employee::create(['employee_code' => 'E03', 'name' => 'Network User', 'email' => 'network@example.test', 'biometric_id' => '003']);
        $device = BiometricDevice::create(['name' => 'Network', 'connection_type' => 'tcp_ip', 'ip_address' => '192.0.2.10', 'port' => 4370, 'is_active' => true]);
        $client = new class extends ZKTecoClient {
            public function readAttendance(BiometricDevice $device): array {
                return [(object) ['userId' => '003', 'recordedAt' => new \DateTimeImmutable('2026-12-01 08:00:00')], (object) ['userId' => 'unknown', 'recordedAt' => new \DateTimeImmutable('2026-12-01 09:00:00')]];
            }
        };
        $service = new ZKTecoSyncService(app(AttendanceService::class), $client);
        $this->assertSame(['processed' => 1, 'unmatched' => 1], $service->sync($device));
        $this->assertDatabaseHas('attendances', ['employee_id' => $employee->id, 'source' => 'zkteco_tcp', 'device_id' => $device->id]);
        $this->assertNotNull($device->fresh()->last_synced_at);
    }

    public function test_punches_are_idempotent_and_use_earliest_and_latest(): void
    {
        $employee = Employee::create(['employee_code' => 'E01', 'name' => 'Employee', 'email' => 'employee@example.test', 'biometric_id' => '001']);
        $service = app(AttendanceService::class);
        foreach (['17:00:00', '09:00:00', '17:00:00'] as $time) $service->recordPunch($employee, CarbonImmutable::parse('2026-12-02 '.$time), 'zkteco_usb');
        $this->assertDatabaseCount('attendances', 1);
        $this->assertDatabaseHas('attendances', ['employee_id' => $employee->id, 'check_in' => '2026-12-02 09:00:00', 'check_out' => '2026-12-02 17:00:00']);
    }

    public function test_self_service_matrix_and_usb_authentication(): void
    {
        $user = User::factory()->create();
        $role = Role::create(['name' => 'Super Admin', 'slug' => config('rbac.super_admin_slug'), 'is_active' => true]);
        $user->roles()->attach($role);
        $employee = Employee::create(['employee_code' => 'E02', 'name' => 'Example Employee', 'email' => 'employee2@example.test', 'biometric_id' => '002', 'user_id' => $user->id, 'status' => 'active']);
        $device = BiometricDevice::create(['name' => 'USB', 'connection_type' => 'usb', 'port' => 4370, 'is_active' => true]);
        $this->actingAs($user)->post(route('attendance.self'), ['action' => 'in'])->assertRedirect();
        $this->post(route('attendance.self'), ['action' => 'in'])->assertSessionHasErrors('attendance');
        $this->get(route('attendance.index', ['month' => 12, 'year' => 2026]))->assertOk()->assertSee('Example Employee');
        config(['services.attendance_usb_token' => str_repeat('x', 32)]);
        $payload = ['punches' => [['biometric_id' => '002', 'timestamp' => '2026-12-02 09:00:00', 'device_id' => $device->id]]];
        $this->postJson('/api/attendance/usb-sync', $payload)->assertUnauthorized();
        $this->withToken(str_repeat('x', 32))->postJson('/api/attendance/usb-sync', $payload)->assertOk()->assertJson(['processed' => 1, 'unmatched' => 0]);
        $this->post(route('attendance.import'), ['device_id' => $device->id, 'log' => UploadedFile::fake()->createWithContent('attlog.dat', "002\t2026-12-02 17:00:00\t1\n")])->assertRedirect()->assertSessionHasNoErrors();
        $this->assertDatabaseHas('attendances', ['employee_id' => $employee->id, 'check_out' => '2026-12-02 17:00:00']);
    }
}

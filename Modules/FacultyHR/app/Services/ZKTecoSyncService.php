<?php

namespace Modules\FacultyHR\Services;

use Carbon\CarbonImmutable;
use Modules\FacultyHR\Models\BiometricDevice;
use Modules\FacultyHR\Models\Employee;
use RuntimeException;

class ZKTecoSyncService
{
    public function __construct(private AttendanceService $attendance, private ZKTecoClient $client) {}

    public function sync(BiometricDevice $device): array
    {
        if (! $device->is_active || $device->connection_type !== 'tcp_ip') throw new RuntimeException('The device must be active and configured for network access.');
        $logs = $this->client->readAttendance($device);
        $processed = 0;
        $unmatched = 0;
        foreach ($logs as $log) {
            $employee = Employee::where('biometric_id', (string) $log->userId)->first();
            if (! $employee) { $unmatched++; continue; }
            $this->attendance->recordPunch($employee, CarbonImmutable::instance($log->recordedAt), 'zkteco_tcp', $device->id);
            $processed++;
        }
        $device->update(['last_synced_at' => now()]);
        return compact('processed', 'unmatched');
    }
}

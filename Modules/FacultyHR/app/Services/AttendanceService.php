<?php

namespace Modules\FacultyHR\Services;

use Carbon\CarbonImmutable;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;

class AttendanceService
{
    public function recordPunch(Employee $employee, CarbonImmutable $time, string $source, ?int $deviceId = null): Attendance
    {
        return DB::transaction(function () use ($employee, $time, $source, $deviceId) {
            Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
            $record = Attendance::where('employee_id', $employee->id)->whereDate('date', $time->toDateString())->first()
                ?? new Attendance(['employee_id' => $employee->id, 'date' => $time->toDateString()]);
            if (! $record->exists || ! $record->check_in) {
                $record->fill(['check_in' => $time, 'source' => $source, 'device_id' => $deviceId, 'status' => 'present']);
            } elseif ($time->lessThan($record->check_in)) {
                if (! $record->check_out || ! $record->check_out->greaterThan($record->check_in)) {
                    $record->check_out = $record->check_in;
                    $this->setLocation($record, 'check_out', $this->location($record, 'check_in'));
                }
                $this->setLocation($record, 'check_in', null);
                $record->check_in = $time;
                $record->source = $source;
                $record->device_id = $deviceId;
            } elseif ($time->greaterThan($record->check_in) && (! $record->check_out || $time->greaterThan($record->check_out))) {
                $record->check_out = $time;
                $this->setLocation($record, 'check_out', null);
            }
            $record->save();
            return $record;
        });
    }

    /** @param array{latitude: float, longitude: float, distance_meters: ?int}|null $location the verified position, when the campus geofence is active */
    public function webPunch(Employee $employee, string $action, ?array $location = null): Attendance
    {
        return DB::transaction(function () use ($employee, $action, $location) {
            Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
            $now = CarbonImmutable::now();
            $record = Attendance::where('employee_id', $employee->id)->whereDate('date', $now->toDateString())->first();
            if ($action === 'in' && $record?->check_in) throw ValidationException::withMessages(['attendance' => 'You have already checked in today.']);
            if ($action === 'out' && (! $record?->check_in || $record->check_out)) throw ValidationException::withMessages(['attendance' => 'Check in first and check out only once.']);
            if ($action === 'out' && $now->lessThanOrEqualTo($record->check_in)) throw ValidationException::withMessages(['attendance' => 'Check-out must be later than check-in.']);
            $record = $this->recordPunch($employee, $now, 'web');
            if ($location) {
                $this->setLocation($record, 'check_'.$action, $location);
                $record->save();
            }
            return $record;
        });
    }

    private function location(Attendance $record, string $punch): ?array
    {
        return $record->{$punch.'_latitude'} === null ? null : [
            'latitude' => $record->{$punch.'_latitude'},
            'longitude' => $record->{$punch.'_longitude'},
            'distance_meters' => $record->{$punch.'_distance_meters'},
        ];
    }

    /** A location belongs to one punch, so it is moved or cleared whenever a device punch replaces that time. */
    private function setLocation(Attendance $record, string $punch, ?array $location): void
    {
        if (! $location && ! $this->location($record, $punch)) return;
        foreach (['latitude', 'longitude', 'distance_meters'] as $field) $record->{$punch.'_'.$field} = $location[$field] ?? null;
    }
}

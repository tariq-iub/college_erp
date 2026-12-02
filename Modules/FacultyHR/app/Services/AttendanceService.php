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
                $record->check_out = $record->check_out && $record->check_out->greaterThan($record->check_in) ? $record->check_out : $record->check_in;
                $record->check_in = $time;
                $record->source = $source;
                $record->device_id = $deviceId;
            } elseif ($time->greaterThan($record->check_in) && (! $record->check_out || $time->greaterThan($record->check_out))) {
                $record->check_out = $time;
            }
            $record->save();
            return $record;
        });
    }

    public function webPunch(Employee $employee, string $action): Attendance
    {
        return DB::transaction(function () use ($employee, $action) {
            Employee::whereKey($employee->id)->lockForUpdate()->firstOrFail();
            $now = CarbonImmutable::now();
            $record = Attendance::where('employee_id', $employee->id)->whereDate('date', $now->toDateString())->first();
            if ($action === 'in' && $record?->check_in) throw ValidationException::withMessages(['attendance' => 'You have already checked in today.']);
            if ($action === 'out' && (! $record?->check_in || $record->check_out)) throw ValidationException::withMessages(['attendance' => 'Check in first and check out only once.']);
            if ($action === 'out' && $now->lessThanOrEqualTo($record->check_in)) throw ValidationException::withMessages(['attendance' => 'Check-out must be later than check-in.']);
            return $this->recordPunch($employee, $now, 'web');
        });
    }
}

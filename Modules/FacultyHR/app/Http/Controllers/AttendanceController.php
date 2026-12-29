<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\BiometricDevice;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Services\AttendanceService;
use Modules\FacultyHR\Services\ZKTecoSyncService;
use Modules\Settings\Contracts\AttendanceGeofence;
use Throwable;

class AttendanceController extends Controller
{
    public function index(Request $request)
    {
        $data = $request->validate(['month' => 'nullable|integer|between:1,12', 'year' => 'nullable|integer|between:1900,2100', 'employee_id' => 'nullable|integer', 'department' => 'nullable|string|max:255']);
        $date = CarbonImmutable::create((int) ($data['year'] ?? now()->year), (int) ($data['month'] ?? now()->month), 1)->startOfDay();
        $employees = Employee::query()->when($data['employee_id'] ?? null, fn ($q, $v) => $q->whereKey($v))->when($data['department'] ?? null, fn ($q, $v) => $q->where('department', $v))->orderBy('name')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $records = Attendance::whereIn('employee_id', $employees->pluck('id'))->whereDate('date', '>=', $date->toDateString())->whereDate('date', '<=', $date->endOfMonth()->toDateString())->get()->groupBy('employee_id');
        $departments = Employee::whereNotNull('department')->distinct()->orderBy('department')->pluck('department');
        $employeeOptions = Employee::orderBy('name')->get(['id', 'name', 'employee_code']);
        $devices = BiometricDevice::where('is_active', true)->where('connection_type', 'usb')->orderBy('name')->get();
        return view('facultyhr::attendance.index', compact('employees', 'records', 'date', 'departments', 'employeeOptions', 'devices'));
    }

    public function self(Request $request, AttendanceService $service, AttendanceGeofence $geofence)
    {
        $data = $request->validate(['action' => 'required|in:in,out']);
        $employee = Employee::where('user_id', $request->user()->id)->where('status', 'active')->firstOrFail();
        $service->webPunch($employee, $data['action'], $geofence->isActive() ? $this->verifiedLocation($request, $geofence) : null);
        $message = $data['action'] === 'in' ? 'Checked in successfully.' : 'Checked out successfully.';
        return $request->expectsJson() ? response()->json(['message' => $message]) : back()->with('success', $message);
    }

    /** @return array{latitude: float, longitude: float, distance_meters: ?int} */
    private function verifiedLocation(Request $request, AttendanceGeofence $geofence): array
    {
        $position = $request->validate(
            ['latitude' => 'required|numeric|between:-90,90', 'longitude' => 'required|numeric|between:-180,180'],
            ['latitude.required' => 'Your location is required to mark attendance. Please allow location access in your browser and try again.'],
        );
        $latitude = (float) $position['latitude'];
        $longitude = (float) $position['longitude'];
        $result = $geofence->verify($latitude, $longitude);
        if (! $result['allowed']) throw ValidationException::withMessages(['attendance' => $result['message']]);

        return ['latitude' => $latitude, 'longitude' => $longitude, 'distance_meters' => $result['distance_meters']];
    }

    public function sync(ZKTecoSyncService $service)
    {
        $success = 0; $errors = 0;
        foreach (BiometricDevice::where('is_active', true)->where('connection_type', 'tcp_ip')->get() as $device) {
            try { $service->sync($device); $success++; } catch (Throwable $e) { report($e); $errors++; }
        }
        return back()->with($errors ? 'error' : 'success', "Synced {$success} device(s); {$errors} failed.");
    }

    public function import(Request $request, AttendanceService $service)
    {
        $data = $request->validate(['device_id' => 'required|integer|exists:biometric_devices,id', 'log' => 'required|file|extensions:dat,txt,csv|max:5120']);
        $device = BiometricDevice::whereKey($data['device_id'])->where('connection_type', 'usb')->where('is_active', true)->firstOrFail();
        $lines = file($request->file('log')->getRealPath(), FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        $parsed = [];
        foreach ($lines as $line => $text) {
            if (! preg_match('/^\s*([^,;\s]+)[,;\s]+(\d{4}-\d{2}-\d{2})[ T,;]+(\d{2}:\d{2}:\d{2})/', $text, $match)) return back()->withErrors(['log' => 'Invalid attendance log at line '.($line + 1).'.']);
            try { $time = CarbonImmutable::createFromFormat('!Y-m-d H:i:s', $match[2].' '.$match[3]); } catch (Throwable) { return back()->withErrors(['log' => 'Invalid timestamp at line '.($line + 1).'.']); }
            if (! $time || $time->format('Y-m-d H:i:s') !== $match[2].' '.$match[3]) return back()->withErrors(['log' => 'Invalid timestamp at line '.($line + 1).'.']);
            $parsed[] = [$match[1], $time];
        }
        $processed = 0; $unmatched = 0;
        DB::transaction(function () use ($parsed, $service, $device, &$processed, &$unmatched) {
            foreach ($parsed as [$id, $time]) {
                $employee = Employee::where('biometric_id', $id)->first();
                if (! $employee) { $unmatched++; continue; }
                $service->recordPunch($employee, $time, 'zkteco_usb', $device->id); $processed++;
            }
            $device->update(['last_synced_at' => now()]);
        });
        return back()->with('success', "Imported {$processed} punch(es); {$unmatched} unmatched.");
    }
}

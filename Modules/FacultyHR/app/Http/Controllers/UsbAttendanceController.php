<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Carbon\CarbonImmutable;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\FacultyHR\Models\BiometricDevice;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Services\AttendanceService;

class UsbAttendanceController extends Controller
{
    public function __invoke(Request $request, AttendanceService $service)
    {
        $secret = config('services.attendance_usb_token');
        abort_unless(is_string($secret) && strlen($secret) >= 32 && is_string($request->bearerToken()) && hash_equals($secret, $request->bearerToken()), 401);
        $data = $request->validate(['punches' => 'required|array|min:1|max:500', 'punches.*.biometric_id' => 'required|string|max:50', 'punches.*.timestamp' => 'required|date_format:Y-m-d H:i:s', 'punches.*.device_id' => 'required|integer|exists:biometric_devices,id']);
        $ids = collect($data['punches'])->pluck('device_id')->unique();
        abort_unless(BiometricDevice::whereIn('id', $ids)->where('is_active', true)->where('connection_type', 'usb')->count() === $ids->count(), 422, 'All devices must be active USB devices.');
        $processed = 0; $unmatched = 0;
        DB::transaction(function () use ($data, $service, &$processed, &$unmatched) {
            foreach ($data['punches'] as $punch) {
                $employee = Employee::where('biometric_id', $punch['biometric_id'])->first();
                if (! $employee) { $unmatched++; continue; }
                $service->recordPunch($employee, CarbonImmutable::createFromFormat('!Y-m-d H:i:s', $punch['timestamp']), 'zkteco_usb', $punch['device_id']);
                $processed++;
            }
        });
        return response()->json(compact('processed', 'unmatched'));
    }
}

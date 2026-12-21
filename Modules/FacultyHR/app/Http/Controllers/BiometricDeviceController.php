<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FacultyHR\Models\BiometricDevice;

class BiometricDeviceController extends Controller
{
    public function index() { return view('facultyhr::attendance.devices', ['devices' => BiometricDevice::orderBy('name')->paginate((int) setting('rows_per_page', 15))->withQueryString()]); }
    public function store(Request $request) {
        $data = $request->validate(['name' => 'required|string|max:255', 'connection_type' => ['required', Rule::in(['tcp_ip', 'usb'])], 'ip_address' => 'nullable|required_if:connection_type,tcp_ip|ip', 'port' => 'required|integer|between:1,65535']);
        BiometricDevice::create($data + ['is_active' => true]);
        return back()->with('success', 'Device added.');
    }
    public function edit(BiometricDevice $device) { return view('facultyhr::attendance.device-edit', compact('device')); }
    public function update(Request $request, BiometricDevice $device) {
        $data = $request->validate(['name' => 'required|string|max:255', 'connection_type' => ['required', Rule::in(['tcp_ip', 'usb'])], 'ip_address' => 'nullable|required_if:connection_type,tcp_ip|ip', 'port' => 'required|integer|between:1,65535', 'is_active' => 'required|boolean']);
        $device->update($data);
        return redirect()->route('attendance.devices.index')->with('success', 'Device updated.');
    }
}

<?php

namespace Modules\Certificates\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Certificates\Models\CertificateType;
use Modules\Certificates\Models\ClearanceDepartment;
use Modules\Certificates\Services\CertificateService;

class CertificateTypeController extends Controller
{
    public function index(): View
    {
        return view('certificates::types.index', ['types' => CertificateType::orderBy('name')->get(), 'departments' => ClearanceDepartment::orderBy('name')->get()]);
    }

    public function form(?int $type = null): View
    {
        return view('certificates::types.form', ['type' => $type ? CertificateType::findOrFail($type) : new CertificateType(['is_active' => true, 'needs_fee_clearance' => true]), 'placeholders' => CertificateService::PLACEHOLDERS]);
    }

    public function save(Request $request, CertificateService $certificates, ?int $type = null): RedirectResponse
    {
        $type = $type ? CertificateType::findOrFail($type) : new CertificateType;
        $flags = ['needs_completion', 'needs_fee_clearance', 'needs_full_clearance', 'student_can_request', 'is_active'];
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('certificate_types')->ignore($type)],
            'body' => ['required', 'string', 'max:5000', function ($attribute, $value, $fail) use ($certificates) {
                $unknown = array_diff($certificates->placeholders($value), array_keys(CertificateService::PLACEHOLDERS));
                $left = preg_replace('/\{\{\s*[a-z_]+\s*\}\}/', '', $value);
                if ($unknown || str_contains($left, '{{') || str_contains($left, '}}')) $fail('Use only the placeholders listed on this page'.($unknown ? ', not '.implode(', ', $unknown) : '').'.');
            }],
        ] + array_fill_keys($flags, ['nullable', 'boolean']));
        foreach ($flags as $flag) $data[$flag] = $request->boolean($flag);
        $type->fill($data)->save();

        return redirect()->route('certificates.types.index')->with('success', 'Certificate type saved successfully.');
    }

    public function storeDepartment(Request $request): RedirectResponse
    {
        $data = $request->validate(['department' => ['required', 'string', 'max:100', Rule::unique('clearance_departments', 'name')]]);
        ClearanceDepartment::create(['name' => $data['department']]);

        return back()->with('success', 'Clearance department added successfully.');
    }

    public function toggleDepartment(int $department): RedirectResponse
    {
        $department = ClearanceDepartment::findOrFail($department);
        $department->update(['is_active' => ! $department->is_active]);

        return back()->with('success', $department->is_active ? 'Department activated.' : 'Department deactivated. Its clearance is no longer needed.');
    }
}

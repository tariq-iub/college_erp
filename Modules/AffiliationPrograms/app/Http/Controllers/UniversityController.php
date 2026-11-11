<?php

namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\AffiliationPrograms\Models\University;
use Modules\IdentityAccess\Services\AuditService;

class UniversityController extends Controller
{
    public function index()
    {
        return view('affiliation-programs::universities.index', [
            'universities' => University::orderBy('name')->paginate(20),
        ]);
    }

    public function create()
    {
        return $this->form(new University());
    }

    public function store(Request $request, AuditService $audit)
    {
        $data = $this->validateUniversity($request);
        DB::transaction(function () use ($data, $audit) {
            $university = University::create($data);
            $audit->log('university_created', 'University created.', $university, ['new' => $university->toArray()]);
        });
        return redirect()->route('universities.index')->with('success', 'University created.');
    }

    public function edit(University $university)
    {
        return $this->form($university);
    }

    public function update(Request $request, University $university, AuditService $audit)
    {
        $data = $this->validateUniversity($request, $university);
        DB::transaction(function () use ($data, $university, $audit) {
            $university = University::whereKey($university->id)->lockForUpdate()->firstOrFail();
            $old = $university->toArray();
            $university->update($data);
            $audit->log('university_updated', 'University updated.', $university, ['old' => $old, 'new' => $university->fresh()->toArray()]);
        });
        return redirect()->route('universities.index')->with('success', 'University updated.');
    }

    public function destroy(University $university, AuditService $audit)
    {
        DB::transaction(function () use ($university, $audit) {
            $university = University::whereKey($university->id)->lockForUpdate()->firstOrFail();
            $audit->log('university_deleted', 'University deleted.', $university, ['old' => $university->toArray()]);
            $university->delete();
        });
        return redirect()->route('universities.index')->with('success', 'University deleted.');
    }

    private function form(University $university)
    {
        return view('affiliation-programs::universities.form', compact('university'));
    }

    private function validateUniversity(Request $request, ?University $university = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:200', Rule::unique('universities')->ignore($university?->id)],
            'code' => ['nullable', 'alpha_dash:ascii', 'max:50', Rule::unique('universities')->ignore($university?->id)],
            'website' => ['nullable', 'url:http,https', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'address' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['required', 'boolean'],
        ]);
    }
}

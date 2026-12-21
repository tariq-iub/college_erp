<?php

namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\DataLibrary\Models\University;
use Modules\IdentityAccess\Services\AuditService;

class UniversityController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        return view('data-library::universities.index', [
            'universities' => University::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")->orWhere('city', 'like', "%{$search}%")->orWhere('country', 'like', "%{$search}%")))->orderBy('name')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString(),
        ]);
    }

    public function create()
    {
        return $this->form(new University());
    }

    public function restore(int $id, AuditService $audit)
    {
        DB::transaction(function () use ($id, $audit) {
            $university = University::onlyTrashed()->whereKey($id)->lockForUpdate()->firstOrFail();
            $university->restore();
            $audit->log('university_restored', 'University restored.', $university);
        });
        return back()->with('success', 'University restored.');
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
        return view('data-library::universities.form', compact('university'));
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

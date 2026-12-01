<?php

namespace Modules\FacultyHR\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Modules\FacultyHR\Models\Designation;

class DesignationController extends Controller
{
    public function restore(int $id)
    {
        Designation::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Designation restored successfully.');
    }
    public function index(Request $request)
    {
        $query = Designation::query();
        if ($request->boolean('show_deleted')) $query->withTrashed();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('code', 'like', "%{$search}%")
                    ->orWhere('scale', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_active', $request->status === 'active');
        }

        $designations = $query->orderBy('title')->paginate(15)->withQueryString();

        return view('facultyhr::designations.index', compact('designations'));
    }

    public function create()
    {
        return view('facultyhr::designations.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'code'        => ['nullable', 'string', 'max:50', 'unique:designations,code'],
            'scale' => ['nullable', 'integer', 'between:1,22'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Designation::create($validated);

        return redirect()
            ->route('facultyhr.designations.index')
            ->with('success', 'Designation created successfully.');
    }

    public function edit(Designation $designation)
    {
        return view('facultyhr::designations.edit', compact('designation'));
    }

    public function update(Request $request, Designation $designation)
    {
        $validated = $request->validate([
            'title'       => ['required', 'string', 'max:255'],
            'code'        => ['nullable', 'string', 'max:50', Rule::unique('designations', 'code')->ignore($designation->id)],
            'scale' => ['nullable', 'integer', 'between:1,22'],
            'description' => ['nullable', 'string', 'max:1000'],
            'is_active'   => ['nullable', 'boolean'],
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $designation->update($validated);

        return redirect()
            ->route('facultyhr.designations.index')
            ->with('success', 'Designation updated successfully.');
    }

    public function destroy(Designation $designation)
    {
        $designation->delete();

        return redirect()
            ->route('facultyhr.designations.index')
            ->with('success', 'Designation deleted successfully.');
    }
}

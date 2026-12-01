<?php
namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Services\AuditService;
use Modules\DataLibrary\Http\Requests\SaveInstitutionRequest;
use Modules\DataLibrary\Models\Institution;

class InstitutionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $institutions = Institution::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();
        return view('data-library::institutions.index', compact('institutions'));
    }

    public function create() { return view('data-library::institutions.form', ['institution' => new Institution]); }
    public function edit(Institution $institution) { return view('data-library::institutions.form', compact('institution')); }

    public function restore(int $id, AuditService $audit)
    {
        DB::transaction(function () use ($id, $audit) {
            $institution = Institution::onlyTrashed()->whereKey($id)->lockForUpdate()->firstOrFail();
            $institution->restore();
            $audit->log('institution_restored', 'Institution restored.', $institution);
        });
        return back()->with('success', 'Institution restored.');
    }

    public function store(SaveInstitutionRequest $request, AuditService $audit)
    {
        DB::transaction(function () use ($request, $audit) {
            $institution = Institution::create($request->validated());
            $audit->log('institution_created', 'Institution created.', $institution, ['new' => $institution->toArray()]);
        });
        return redirect()->route('institutions.index')->with('success', 'Institution created.');
    }

    public function update(SaveInstitutionRequest $request, Institution $institution, AuditService $audit)
    {
        DB::transaction(function () use ($request, $institution, $audit) {
            $old = $institution->toArray();
            $institution->update($request->validated());
            $audit->log('institution_updated', 'Institution updated.', $institution, ['old' => $old, 'new' => $institution->fresh()->toArray()]);
        });
        return redirect()->route('institutions.index')->with('success', 'Institution updated.');
    }
}

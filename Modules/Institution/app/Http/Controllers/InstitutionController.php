<?php
namespace Modules\Institution\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Institution\Http\Requests\SaveInstitutionRequest;
use Modules\Institution\Models\Institution;

class InstitutionController extends Controller
{
    public function index()
    {
        return view('institution::index', ['institutions' => Institution::orderBy('name')->paginate(20)]);
    }

    public function create() { return view('institution::form', ['institution' => new Institution]); }
    public function edit(Institution $institution) { return view('institution::form', compact('institution')); }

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

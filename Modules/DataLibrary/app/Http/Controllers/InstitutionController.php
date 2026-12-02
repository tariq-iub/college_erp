<?php
namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Arr;
use Illuminate\Validation\ValidationException;
use Modules\IdentityAccess\Services\AuditService;
use Modules\DataLibrary\Http\Requests\SaveInstitutionRequest;
use Modules\DataLibrary\Models\Institution;
use Throwable;

class InstitutionController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $institutions = Institution::with('media')->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('name', 'like', "%{$search}%")->orWhere('code', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")))->orderBy('name')->orderBy('id')->paginate(20)->withQueryString();
        $canCreate = Institution::withTrashed()->count() < max(1, (int) config('institution.max_count', 1));
        return view('data-library::institutions.index', compact('institutions', 'canCreate'));
    }

    public function create() {
        if (Institution::withTrashed()->count() >= max(1, (int) config('institution.max_count', 1))) {
            return redirect()->route('institutions.index')->with('error', 'The institution limit has been reached.');
        }
        return view('data-library::institutions.form', ['institution' => new Institution]);
    }
    public function edit(Institution $institution) { $institution->load('media'); return view('data-library::institutions.form', compact('institution')); }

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
        $newFile = null;
        try {
            DB::transaction(function () use ($request, $audit, &$newFile) {
                DB::table('institution_creation_lock')->where('id', 1)->lockForUpdate()->first();
                if (Institution::withTrashed()->count() >= max(1, (int) config('institution.max_count', 1))) {
                    throw ValidationException::withMessages(['institution' => 'The institution limit has been reached.']);
                }
                $institution = Institution::create(Arr::except($request->validated(), ['logo']));
                if ($request->hasFile('logo')) $newFile = $institution->addMedia($request->file('logo'))->file_name;
                $audit->log('institution_created', 'Institution created.', $institution, ['new' => $institution->toArray()]);
            });
        } catch (Throwable $exception) {
            if ($newFile) Storage::disk('media')->delete($newFile);
            throw $exception;
        }
        return redirect()->route('institutions.index')->with('success', 'Institution created.');
    }

    public function update(SaveInstitutionRequest $request, Institution $institution, AuditService $audit)
    {
        $newFile = null;
        $oldFiles = [];
        try {
            DB::transaction(function () use ($request, $institution, $audit, &$newFile, &$oldFiles) {
                $institution = Institution::whereKey($institution->id)->lockForUpdate()->firstOrFail();
                $old = $institution->toArray();
                $institution->update(Arr::except($request->validated(), ['logo']));
                if ($request->hasFile('logo')) {
                    $oldMedia = $institution->media()->get();
                    $newFile = $institution->addMedia($request->file('logo'))->file_name;
                    $oldFiles = $oldMedia->pluck('file_name')->all();
                    $institution->media()->whereIn('id', $oldMedia->modelKeys())->delete();
                }
                $audit->log('institution_updated', 'Institution updated.', $institution, ['old' => $old, 'new' => $institution->fresh()->toArray()]);
            });
        } catch (Throwable $exception) {
            if ($newFile) Storage::disk('media')->delete($newFile);
            throw $exception;
        }
        foreach ($oldFiles as $file) Storage::disk('media')->delete($file);
        return redirect()->route('institutions.index')->with('success', 'Institution updated.');
    }
}

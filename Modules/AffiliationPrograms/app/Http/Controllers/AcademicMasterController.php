<?php
namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\AffiliationPrograms\Models\CatalogProgram;
use Modules\AffiliationPrograms\Models\Faculty;
use Modules\AffiliationPrograms\Models\FeeHead;
use Modules\AffiliationPrograms\Models\FeeTemplate;
use Modules\AffiliationPrograms\Models\ProgramLevel;
use Modules\IdentityAccess\Services\AuditService;

class AcademicMasterController extends Controller
{
    private const TYPES = [
        'levels' => [ProgramLevel::class, 'Program levels'],
        'faculties' => [Faculty::class, 'Faculties'],
        'fee-heads' => [FeeHead::class, 'Fee heads'],
        'programs' => [CatalogProgram::class, 'Programs'],
    ];

    private function type(Request $request): array
    {
        $kind = $request->route('kind');
        abort_unless(isset(self::TYPES[$kind]), 404);
        return [$kind, ...self::TYPES[$kind]];
    }

    public function index(Request $request)
    {
        [$kind, $model, $title] = $this->type($request);
        $query = $model::query();
        if ($kind === 'programs') $query->with(['level', 'faculty', 'feeTemplate']);
        return view('affiliation-programs::masters.index', compact('kind', 'title') + ['items' => $query->orderBy($kind === 'levels' || $kind === 'faculties' ? 'name' : 'title')->paginate(20)]);
    }

    public function create(Request $request)
    {
        [$kind, $model, $title] = $this->type($request);
        return $this->form($kind, $title, new $model);
    }

    public function edit(Request $request, int $id)
    {
        [$kind, $model, $title] = $this->type($request);
        return $this->form($kind, $title, $model::findOrFail($id));
    }

    private function form(string $kind, string $title, $item)
    {
        return view('affiliation-programs::masters.form', compact('kind', 'title', 'item') + [
            'levels' => $kind === 'programs' ? ProgramLevel::orderBy('name')->get() : collect(),
            'faculties' => $kind === 'programs' ? Faculty::orderBy('name')->get() : collect(),
            'templates' => $kind === 'programs' ? FeeTemplate::where('is_active', true)->orWhere('id', $item->fee_template_id)->orderBy('title')->get() : collect(),
        ]);
    }

    public function store(Request $request, AuditService $audit)
    {
        [$kind, $model] = $this->type($request);
        $data = $request->validate($this->rules($kind));
        DB::transaction(function () use ($model, $data, $audit, $kind) {
            $item = $model::create($data);
            $audit->log('academic_master_created', 'Academic master record created.', $item, ['kind' => $kind, 'new' => $item->toArray()]);
        });
        return redirect()->route("academics.$kind.index")->with('success', 'Record created.');
    }

    public function update(Request $request, int $id, AuditService $audit)
    {
        [$kind, $model] = $this->type($request);
        $item = $model::findOrFail($id);
        $data = $request->validate($this->rules($kind, $id));
        DB::transaction(function () use ($item, $data, $audit, $kind) {
            $old = $item->toArray();
            $item->update($data);
            $audit->log('academic_master_updated', 'Academic master record updated.', $item, ['kind' => $kind, 'old' => $old, 'new' => $item->fresh()->toArray()]);
        });
        return redirect()->route("academics.$kind.index")->with('success', 'Record updated.');
    }

    public function destroy(Request $request, int $id, AuditService $audit)
    {
        [$kind, $model] = $this->type($request);
        $item = $model::findOrFail($id);
        if (($kind === 'fee-heads' && $item->templates()->exists()) || ($kind === 'levels' && CatalogProgram::where('program_level_id', $id)->exists())) {
            return back()->with('error', 'This record is in use and cannot be deleted.');
        }
        try {
            DB::transaction(function () use ($item, $audit, $kind) {
                $audit->log('academic_master_deleted', 'Academic master record deleted.', $item, ['kind' => $kind, 'old' => $item->toArray()]);
                $item->delete();
            });
        } catch (QueryException $exception) {
            if (!in_array($exception->errorInfo[0] ?? '', ['23000', '23503'], true)) throw $exception;
            return back()->with('error', 'This record is in use and cannot be deleted.');
        }
        return redirect()->route("academics.$kind.index")->with('success', 'Record deleted.');
    }

    private function rules(string $kind, ?int $id = null): array
    {
        return match ($kind) {
            'levels' => ['name' => ['required', 'string', 'max:255', Rule::unique('program_levels')->ignore($id)], 'bootstrap_class' => ['nullable', 'string', 'max:255', 'regex:/^[a-zA-Z0-9 _-]+$/']],
            'faculties' => ['name' => ['required', 'string', 'max:255', Rule::unique('faculties')->ignore($id)]],
            'fee-heads' => ['title' => ['required', 'string', 'max:255', Rule::unique('fee_heads')->ignore($id)], 'is_active' => ['required', 'boolean']],
            'programs' => [
                'title' => ['required', 'string', 'max:255'], 'code' => ['nullable', 'string', 'max:255', Rule::unique('programs')->ignore($id)],
                'program_level_id' => ['required', 'integer', 'exists:program_levels,id'], 'faculty_id' => ['nullable', 'integer', 'exists:faculties,id'],
                'fee_template_id' => ['nullable', 'integer', 'exists:fee_templates,id'], 'duration' => ['nullable', 'integer', 'min:1', 'required_with:duration_unit'],
                'duration_unit' => ['nullable', Rule::in(['semester', 'year']), 'required_with:duration'], 'is_active' => ['required', 'boolean'], 'remarks' => ['nullable', 'string'],
            ],
        };
    }
}

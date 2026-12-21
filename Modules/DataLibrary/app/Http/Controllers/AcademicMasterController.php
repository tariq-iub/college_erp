<?php
namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\Academics\Models\CatalogProgram;
use Modules\DataLibrary\Models\Faculty;
use Modules\DataLibrary\Models\FeeHead;
use Modules\DataLibrary\Models\FeeTemplate;
use Modules\DataLibrary\Models\ProgramLevel;
use Modules\IdentityAccess\Services\AuditService;

class AcademicMasterController extends Controller
{
    private const TYPES = [
        'levels' => [ProgramLevel::class, 'Program Levels'],
        'faculties' => [Faculty::class, 'Faculties'],
        'fee-heads' => [FeeHead::class, 'Fee Heads'],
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
        if ($request->boolean('show_deleted')) $query->withTrashed();
        $search = $request->query('search');
        $search = is_string($search) ? trim($search) : '';
        $column = in_array($kind, ['levels', 'faculties'], true) ? 'name' : 'title';
        if ($search !== '') $query->where(function ($query) use ($search, $column, $kind) {
            $query->where($column, 'like', "%{$search}%");
            if ($kind === 'programs') $query->orWhere('code', 'like', "%{$search}%");
        });
        if ($kind === 'programs') $query->with(['level', 'faculty', 'feeTemplate']);
        return view('data-library::masters.index', compact('kind', 'title') + ['items' => $query->orderBy($column)->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString()]);
    }

    public function restore(Request $request, int $id, AuditService $audit)
    {
        [$kind, $model] = $this->type($request);
        DB::transaction(function () use ($model, $id, $kind, $audit) {
            $item = $model::onlyTrashed()->whereKey($id)->lockForUpdate()->firstOrFail();
            $item->restore();
            $audit->log('academic_master_restored', 'Academic master record restored.', $item, ['kind' => $kind]);
        });
        return back()->with('success', 'Record restored.');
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
        return view('data-library::masters.form', compact('kind', 'title', 'item') + [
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

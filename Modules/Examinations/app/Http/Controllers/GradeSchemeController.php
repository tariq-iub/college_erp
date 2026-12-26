<?php

namespace Modules\Examinations\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Modules\Examinations\Models\GradeScheme;
use Modules\IdentityAccess\Services\AuditService;

class GradeSchemeController extends Controller
{
    /** A common starting point. Each university's own bands should be entered before use. */
    private const STARTER_BANDS = [['A', 85, 4, 1], ['A-', 80, 3.7, 1], ['B+', 75, 3.3, 1], ['B', 71, 3, 1], ['B-', 68, 2.7, 1], ['C+', 64, 2.3, 1], ['C', 61, 2, 1], ['C-', 58, 1.7, 1], ['D+', 54, 1.3, 1], ['D', 50, 1, 1], ['F', 0, 0, 0]];

    public function index(): View
    {
        return view('examinations::schemes.index', ['schemes' => GradeScheme::withCount(['bands', 'exams'])->orderBy('name')->paginate((int) setting('rows_per_page', 15))]);
    }

    public function create(Request $request): View
    {
        $source = $request->filled('copy') ? GradeScheme::with('bands')->findOrFail($request->integer('copy')) : null;
        $scheme = $source ? $source->replicate()->fill(['name' => '']) : new GradeScheme(['repeat_rule' => 'best']);
        $bands = $source ? $source->bands->map->only(['grade', 'min_percentage', 'grade_points', 'is_passing'])->all()
            : array_map(fn ($band) => array_combine(['grade', 'min_percentage', 'grade_points', 'is_passing'], $band), self::STARTER_BANDS);

        return view('examinations::schemes.form', ['scheme' => $scheme, 'bands' => $bands, 'locked' => false]);
    }

    public function store(Request $request, AuditService $audit): RedirectResponse
    {
        return $this->save($request, new GradeScheme, $audit);
    }

    public function edit(int $scheme): View
    {
        $scheme = GradeScheme::with('bands')->findOrFail($scheme);

        return view('examinations::schemes.form', ['scheme' => $scheme, 'bands' => $scheme->bands->map->only(['grade', 'min_percentage', 'grade_points', 'is_passing'])->all(), 'locked' => $this->isPublished($scheme)]);
    }

    public function update(Request $request, AuditService $audit, int $scheme): RedirectResponse
    {
        return $this->save($request, GradeScheme::findOrFail($scheme), $audit);
    }

    public function destroy(AuditService $audit, int $scheme): RedirectResponse
    {
        DB::transaction(function () use ($scheme, $audit) {
            $scheme = GradeScheme::whereKey($scheme)->lockForUpdate()->firstOrFail();
            if ($scheme->exams()->exists()) throw ValidationException::withMessages(['scheme' => 'This scheme is used by an exam, so it cannot be deleted.']);
            $scheme->delete();
            $audit->log('grade_scheme.deleted', 'Grade scheme deleted.', $scheme, ['name' => $scheme->name]);
        });

        return redirect()->route('examinations.schemes.index')->with('success', 'Grade scheme deleted successfully.');
    }

    private function save(Request $request, GradeScheme $scheme, AuditService $audit): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100', Rule::unique('grade_schemes')->ignore($scheme)],
            'final_pass_percentage' => ['nullable', 'numeric', 'decimal:0,2', 'between:0,100'], 'max_supply_courses' => ['nullable', 'integer', 'between:0,50'],
            'repeat_rule' => ['required', Rule::in(array_keys(GradeScheme::REPEAT_RULES))],
            'bands' => ['required', 'array', 'max:30'], 'bands.*.grade' => ['nullable', 'required_with:bands.*.min_percentage', 'string', 'max:10'],
            'bands.*.min_percentage' => ['nullable', 'required_with:bands.*.grade', 'numeric', 'decimal:0,2', 'between:0,100'],
            'bands.*.grade_points' => ['nullable', 'required_with:bands.*.grade', 'numeric', 'decimal:0,2', 'between:0,10'], 'bands.*.is_passing' => ['nullable', 'boolean'],
        ], [], ['bands.*.grade' => 'grade', 'bands.*.min_percentage' => 'minimum percentage', 'bands.*.grade_points' => 'grade points']);
        $bands = collect($data['bands'])->filter(fn ($band) => isset($band['grade']))
            ->map(fn ($band) => ['grade' => $band['grade'], 'min_percentage' => (float) $band['min_percentage'], 'grade_points' => (float) $band['grade_points'], 'is_passing' => (bool) ($band['is_passing'] ?? false)])->sortByDesc('min_percentage')->values();
        if ($bands->duplicates('min_percentage')->isNotEmpty() || $bands->map(fn ($band) => mb_strtolower($band['grade']))->duplicates()->isNotEmpty()) {
            throw ValidationException::withMessages(['bands' => 'Each grade needs its own name and minimum percentage.']);
        }
        $lowest = $bands->last();
        // Passing grades must all be above failing ones.
        if (! $lowest || $lowest['min_percentage'] != 0 || $lowest['is_passing'] || ! $bands->first()['is_passing'] || $bands->pluck('is_passing')->sliding(2)->contains(fn ($pair) => ! $pair->first() && $pair->last())) {
            throw ValidationException::withMessages(['bands' => 'The lowest grade must be a failing grade that starts at 0%, and passing grades must be above failing ones.']);
        }
        if ($bands->pluck('grade_points')->sliding(2)->contains(fn ($pair) => $pair->first() < $pair->last())) throw ValidationException::withMessages(['bands' => 'A higher grade cannot have fewer grade points than a lower one.']);

        DB::transaction(function () use ($scheme, $data, $bands, $audit) {
            if ($scheme->exists) GradeScheme::whereKey($scheme->id)->lockForUpdate()->firstOrFail();
            if ($scheme->exists && $this->isPublished($scheme)) throw ValidationException::withMessages(['scheme' => 'Results are published with this scheme, so it cannot change. Copy it instead.']);
            $scheme->fill(collect($data)->except('bands')->all() + ['final_pass_percentage' => null, 'max_supply_courses' => null])->save();
            $scheme->bands()->delete();
            $scheme->bands()->createMany($bands->all());
            $audit->log('grade_scheme.saved', 'Grade scheme saved.', $scheme, $scheme->only($scheme->getFillable()) + ['bands' => $bands->all()]);
        });

        return redirect()->route('examinations.schemes.index')->with('success', 'Grade scheme saved successfully.');
    }

    private function isPublished(GradeScheme $scheme): bool
    {
        return $scheme->exams()->whereNotNull('published_at')->exists();
    }
}

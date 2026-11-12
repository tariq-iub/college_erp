<?php

namespace Modules\AffiliationPrograms\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Modules\AffiliationPrograms\Models\Affiliation;
use Modules\AffiliationPrograms\Models\Program;
use Modules\AffiliationPrograms\Models\TemplateVersion;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Institution\Models\Institution;
use Modules\AffiliationPrograms\Services\CurriculumService;

class AffiliationProgramsController extends Controller
{
    public function index()
    {
        return view('affiliation-programs::index', [
            'institutions' => Institution::where('is_active', true)->orderBy('name')->get(),
            'affiliations' => Affiliation::with('institution')->orderBy('university_name')->get(),
            'programs' => Program::with(['affiliation.institution', 'versions' => fn($q) => $q->orderByDesc('version')])->orderBy('name')->get(),
        ]);
    }

    public function storeAffiliation(Request $r, AuditService $audit)
    {
        $data = $r->validate(['institution_id' => ['required', Rule::exists('institutions', 'id')->where('is_active', true)], 'university_name' => ['required', 'string', 'max:200'], 'code' => ['required', 'alpha_dash:ascii', 'max:50', Rule::unique('affiliations', 'code')->where('institution_id', $r->input('institution_id'))]]);
        DB::transaction(function () use ($data, $audit) {
            $a = Affiliation::create($data + ['is_active' => true]);
            $audit->log('affiliation_created', 'Affiliation created.', $a, ['new' => $a->toArray()]);
        });
        return redirect()->route('affiliation-programs.index')->with('success', 'Affiliation created.');
    }

    public function storeProgram(Request $r, AuditService $audit)
    {
        $data = $r->validate(['affiliation_id' => ['required', Rule::exists('affiliations', 'id')->where('is_active', true)], 'name' => ['required', 'string', 'max:200'], 'code' => ['required', 'alpha_dash:ascii', 'max:50', Rule::unique('affiliation_programs', 'code')->where('affiliation_id', $r->input('affiliation_id'))]]);
        DB::transaction(function () use ($data, $audit) {
            $p = Program::create($data + ['is_active' => true]);
            $audit->log('affiliation_program_created', 'Program created.', $p, ['new' => $p->toArray()]);
        });
        return redirect()->route('affiliation-programs.index')->with('success', 'Program created.');
    }

    private function versionRules(): array
    {
        return ['title' => ['required', 'string', 'max:200'], 'duration_months' => ['required', 'integer', 'min:1', 'max:1200'], 'term_count' => ['required', 'integer', 'min:1', 'max:100'], 'credit_hours' => ['required', 'integer', 'min:1', 'max:1000'], 'requirements' => ['nullable', 'string', 'max:10000']];
    }

    public function storeVersion(Request $r, AuditService $audit)
    {
        $data = $r->validate(['program_id' => ['required', Rule::exists('affiliation_programs', 'id')->where('is_active', true)]] + $this->versionRules());
        DB::transaction(function () use ($data, $audit) {
            $p = Program::whereKey($data['program_id'])->lockForUpdate()->firstOrFail();
            $v = new TemplateVersion(collect($data)->except('program_id')->all());
            $v->version = ($p->versions()->max('version') ?? 0) + 1;
            $p->versions()->save($v);
            $audit->log('program_template_created', 'Program template draft created.', $v, ['new' => $v->toArray()]);
        });
        return redirect()->route('affiliation-programs.index')->with('success', 'Template draft created.');
    }

    public function editVersion(TemplateVersion $version)
    {
        abort_if($version->published_at, 403, 'Published templates cannot be edited.');
        return view('affiliation-programs::edit', compact('version'));
    }

    public function updateVersion(Request $r, TemplateVersion $version, AuditService $audit)
    {
        $data = $r->validate($this->versionRules());
        DB::transaction(function () use ($version, $data, $audit) {
            $v = TemplateVersion::whereKey($version->id)->lockForUpdate()->firstOrFail();
            abort_if($v->published_at, 403, 'Published templates cannot be edited.');
            $old = $v->toArray();
            $v->update($data);
            $audit->log('program_template_updated', 'Program template draft updated.', $v, ['old' => $old, 'new' => $v->fresh()->toArray()]);
        });
        return redirect()->route('affiliation-programs.index')->with('success', 'Template draft updated.');
    }

    public function publishVersion(TemplateVersion $version, AuditService $audit, CurriculumService $curriculum)
    {
        DB::transaction(function () use ($version, $audit, $curriculum) {
            $v = TemplateVersion::whereKey($version->id)->lockForUpdate()->firstOrFail();
            if ($v->published_at) return;
            $curriculum->assertPublishable($v);
            $v->published_at = now();
            $v->save();
            $audit->log('program_template_published', 'Program template published.', $v, ['new' => $v->toArray()]);
        });
        return redirect()->route('affiliation-programs.index')->with('success', 'Template published.');
    }
}


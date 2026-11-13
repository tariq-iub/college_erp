<?php

namespace Modules\AcademicStructure\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Modules\AcademicStructure\Models\AcademicCohort;
use Modules\AcademicStructure\Models\AcademicYear;
use Modules\AcademicStructure\Models\AcademicSemesterSchedule;
use Modules\AffiliationPrograms\Models\CurriculumSemester;
use Modules\AffiliationPrograms\Models\TemplateVersion;
use Modules\AffiliationPrograms\Services\CurriculumService;
use Modules\IdentityAccess\Services\AuditService;
use Modules\Institution\Models\Institution;

class AcademicStructureController extends Controller
{
    public function index()
    {
        return view('academic-structure::index', [
            'institutions' => Institution::where('is_active', true)->orderBy('name')->get(),
            'years' => AcademicYear::with('institution')->orderByDesc('starts_on')->get(),
            'versions' => TemplateVersion::whereNotNull('published_at')->whereHas('semesters')->with('program.affiliation.institution')->orderBy('title')->get(),
            'cohorts' => AcademicCohort::with(['academicYear.institution', 'templateVersion.program.affiliation'])->orderByDesc('id')->paginate(20),
        ]);
    }

    public function storeYear(Request $r, AuditService $audit)
    {
        $data = $r->validate([
            'institution_id' => ['required', Rule::exists('institutions', 'id')->where('is_active', true)],
            'name' => ['required', 'string', 'max:100', Rule::unique('academic_years', 'name')->where('institution_id', $r->input('institution_id'))],
            'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on'],
        ]);
        DB::transaction(function () use ($data, $audit) {
            $year = AcademicYear::create($data);
            $audit->log('academic_year_created', 'Academic year created.', $year, ['new' => $year->toArray()]);
        });
        return redirect()->route('academic-structure.index')->with('success', 'Academic year created.');
    }

    public function storeCohort(Request $r, AuditService $audit, CurriculumService $curriculum)
    {
        $data = $r->validate([
            'academic_year_id' => ['required', 'integer', 'exists:academic_years,id'],
            'template_version_id' => ['required', 'integer', 'exists:program_template_versions,id'],
            'code' => ['required', 'alpha_dash:ascii', 'max:50', Rule::unique('academic_cohorts', 'code')->where('academic_year_id', $r->input('academic_year_id'))],
            'name' => ['required', 'string', 'max:200'],
        ]);
        DB::transaction(function () use ($data, $audit, $curriculum) {
            $year = AcademicYear::with('institution')->findOrFail($data['academic_year_id']);
            $v = TemplateVersion::with('program.affiliation.institution')->whereKey($data['template_version_id'])->lockForUpdate()->firstOrFail();
            if (!$v->published_at || !$v->program->is_active || !$v->program->affiliation->is_active || !$year->institution->is_active || $v->program->affiliation->institution_id !== $year->institution_id) throw ValidationException::withMessages(['template_version_id' => 'Choose an active program with a published template from the academic year’s institution.']);
            $curriculum->assertPublishable($v);
            $cohort = AcademicCohort::create($data);
            $audit->log('academic_cohort_created', 'Academic cohort created.', $cohort, ['new' => $cohort->toArray()]);
        });
        return redirect()->route('academic-structure.index')->with('success', 'Cohort created.');
    }

    public function showCohort(AcademicCohort $cohort)
    {
        $cohort->load(['academicYear.institution', 'templateVersion.program.affiliation', 'templateVersion.semesters.courses', 'schedules.academicYear', 'schedules.curriculumSemester.courses']);
        return view('academic-structure::cohort', ['cohort' => $cohort, 'years' => AcademicYear::where('institution_id', $cohort->academicYear->institution_id)->orderByDesc('starts_on')->get()]);
    }

    public function storeSemester(Request $r, AcademicCohort $cohort, AuditService $audit)
    {
        $data = $r->validate(['academic_year_id' => ['required', 'integer', 'exists:academic_years,id'], 'curriculum_semester_id' => ['required', 'integer', 'exists:curriculum_semesters,id'], 'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on']]);
        DB::transaction(function () use ($data, $cohort, $audit) {
            $cohort = AcademicCohort::with('academicYear')->whereKey($cohort->id)->lockForUpdate()->firstOrFail();
            $year = AcademicYear::findOrFail($data['academic_year_id']);
            $semester = CurriculumSemester::findOrFail($data['curriculum_semester_id']);
            if ($year->institution_id !== $cohort->academicYear->institution_id) throw ValidationException::withMessages(['academic_year_id' => 'Choose an academic year from the cohort’s institution.']);
            if ($semester->template_version_id !== $cohort->template_version_id) throw ValidationException::withMessages(['curriculum_semester_id' => 'Choose a semester from the cohort’s template version.']);
            if ($data['starts_on'] < $year->starts_on->format('Y-m-d') || $data['ends_on'] > $year->ends_on->format('Y-m-d')) throw ValidationException::withMessages(['starts_on' => 'Semester dates must fall within the selected academic year.']);
            if ($cohort->schedules()->where('curriculum_semester_id', $semester->id)->exists()) throw ValidationException::withMessages(['curriculum_semester_id' => 'This curriculum semester is already scheduled for the cohort.']);
            $schedule = $cohort->schedules()->create($data);
            $audit->log('academic_semester_scheduled', 'Academic semester scheduled.', $schedule, ['new' => $schedule->toArray()]);
        });
        return redirect()->route('academic-structure.cohorts.show', $cohort)->with('success', 'Semester scheduled.');
    }

    public function updateSemester(Request $r, AcademicCohort $cohort, AcademicSemesterSchedule $schedule, AuditService $audit)
    {
        abort_unless($schedule->academic_cohort_id === $cohort->id, 404);
        $data = $r->validate(['academic_year_id' => ['required', 'integer', 'exists:academic_years,id'], 'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on']]);
        DB::transaction(function () use ($data, $cohort, $schedule, $audit) {
            $cohort = AcademicCohort::with('academicYear')->whereKey($cohort->id)->lockForUpdate()->firstOrFail();
            $schedule = $cohort->schedules()->whereKey($schedule->id)->lockForUpdate()->firstOrFail();
            $year = AcademicYear::findOrFail($data['academic_year_id']);
            if ($year->institution_id !== $cohort->academicYear->institution_id) throw ValidationException::withMessages(['academic_year_id' => 'Choose an academic year from the cohort’s institution.']);
            if ($data['starts_on'] < $year->starts_on->format('Y-m-d') || $data['ends_on'] > $year->ends_on->format('Y-m-d')) throw ValidationException::withMessages(['starts_on' => 'Semester dates must fall within the selected academic year.']);
            $old = $schedule->toArray();
            $schedule->update($data);
            $audit->log('academic_semester_updated', 'Academic semester schedule updated.', $schedule, ['old' => $old, 'new' => $schedule->fresh()->toArray()]);
        });
        return redirect()->route('academic-structure.cohorts.show', $cohort)->with('success', 'Semester schedule updated.');
    }
}

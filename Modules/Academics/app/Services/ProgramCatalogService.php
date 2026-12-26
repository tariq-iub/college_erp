<?php

namespace Modules\Academics\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\CatalogProgram;
use Modules\Academics\Models\SessionProgram;

class ProgramCatalogService implements ProgramCatalog
{
    public function programsForSession(int $sessionId): Collection
    {
        return DB::table('academic_sessions as s')
            ->join('session_programs as sp', 's.id', '=', 'sp.academic_session_id')
            ->join('programs as p', 'p.id', '=', 'sp.program_id')
            ->where('s.id', $sessionId)
            ->where('s.is_active', 1)
            ->where('p.is_active', 1)
            ->select('p.id', 'p.code', 'p.title')
            ->distinct()
            ->orderBy('p.id')
            ->get();
    }

    public function programLabels(array $programIds): array
    {
        return CatalogProgram::withTrashed()->whereIn('id', $programIds)->get(['id', 'code', 'title'])
            ->mapWithKeys(fn (CatalogProgram $program) => [$program->id => $program->code ?: $program->title])
            ->all();
    }

    public function offerings(): Collection
    {
        return SessionProgram::withTrashed()->with(['program', 'university', 'academicSession' => fn ($query) => $query->withTrashed()])->latest('id')->get()
            ->mapWithKeys(fn (SessionProgram $offering) => [$offering->id => (object) [
                'id' => $offering->id,
                'program_id' => $offering->program_id,
                'program' => $offering->program?->title ?? 'Unknown Program',
                'session_id' => $offering->academic_session_id,
                'session' => $offering->academicSession?->name ?? 'Unknown Session',
                'university' => $offering->university?->name,
                'allowed_seats' => (int) $offering->allowed_seats,
                'fee_template_id' => $offering->program?->fee_template_id,
                'is_open' => ! $offering->trashed() && $offering->is_active
                    && $offering->program && ! $offering->program->trashed() && $offering->program->is_active
                    && $offering->academicSession && ! $offering->academicSession->trashed() && $offering->academicSession->is_active,
            ]])->toBase();
    }

    public function semesterCount(int $sessionProgramId): int
    {
        return SessionProgram::withTrashed()->findOrFail($sessionProgramId)->semesterLimit();
    }

    public function lockSeatLimit(int $sessionProgramId): ?int
    {
        return SessionProgram::withTrashed()->whereKey($sessionProgramId)->lockForUpdate()->firstOrFail()->allowed_seats ?: null;
    }

    public function sessionNames(array $sessionIds): array
    {
        return AcademicSession::withTrashed()->whereIn('id', $sessionIds)->pluck('name', 'id')->all();
    }
}

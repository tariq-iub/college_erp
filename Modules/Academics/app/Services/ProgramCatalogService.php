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

    public function lockSeatLimit(int $sessionProgramId): ?int
    {
        return SessionProgram::withTrashed()->whereKey($sessionProgramId)->lockForUpdate()->firstOrFail()->allowed_seats ?: null;
    }

    public function sessionNames(array $sessionIds): array
    {
        return AcademicSession::withTrashed()->whereIn('id', $sessionIds)->pluck('name', 'id')->all();
    }
}

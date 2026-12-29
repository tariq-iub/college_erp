<?php

namespace Modules\Academics\Services;

use App\Contracts\DashboardSource;
use Modules\Academics\Contracts\ProgramCatalog;
use Modules\Academics\Models\AcademicSession;
use Modules\Academics\Models\SessionProgram;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'plan') {
            $plan = SessionProgram::with(['program', 'academicSession', 'sessionProgramCourses.course'])->find($context['plan']);

            return [
                'program' => $plan?->program?->title, 'session' => $plan?->academicSession?->name,
                'courses' => $plan?->sessionProgramCourses->map(fn ($item) => [
                    'semester' => $item->semester_number, 'title' => $item->course?->title,
                    'credits' => $item->course?->credit_hours,
                ])->all() ?? [],
            ];
        }
        if ($panel === 'session') {
            $session = $this->sessions()->first(['id', 'name', 'start_date', 'end_date']);

            return ['session' => $session ? [
                'name' => $session->name, 'from' => $session->start_date?->toDateString(), 'to' => $session->end_date?->toDateString(),
            ] : null];
        }
        if ($panel === 'events') {
            $events = [];
            foreach (['start_date' => 'Begins', 'end_date' => 'Ends'] as $column => $verb) {
                foreach (AcademicSession::where('is_active', true)->whereDate($column, '>=', $context['from'])->whereDate($column, '<=', $context['to'])->get(['name', $column]) as $session) {
                    $events[] = ['date' => $session->$column->toDateString(), 'title' => $session->name.' '.$verb, 'type' => 'academic'];
                }
            }

            return ['events' => $events];
        }
        $sessions = $this->sessions()->pluck('name');
        if ($panel === 'teaching') {
            $plans = SessionProgram::whereIn('id', $context['offeringIds'])->where('is_active', true)
                ->whereHas('academicSession', fn ($query) => $query->where('is_active', true))
                ->with(['program', 'academicSession'])->withCount('sessionProgramCourses')->get();

            return [
                'current' => $sessions->first(), 'sessions' => $sessions->count(), 'programs' => $plans->count(),
                'planned' => $plans->sum('session_program_courses_count'),
                'plans' => $plans->map(fn ($plan) => [
                    $plan->program?->title, $plan->academicSession?->name, $plan->session_program_courses_count,
                ])->all(),
            ];
        }
        $offers = app(ProgramCatalog::class)->offerings()->where('is_open', true);

        return ['sessions' => $sessions->count(), 'current' => $sessions->first(), 'offers' => $offers->all()];
    }

    /** Active sessions: the one marked current first, then the latest that has started. */
    private function sessions()
    {
        return AcademicSession::where('is_active', true)->orderByDesc('is_current')
            ->orderByRaw('case when start_date <= ? then 0 else 1 end', [today()->toDateString()])->latest('start_date');
    }
}

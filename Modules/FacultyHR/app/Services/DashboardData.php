<?php

namespace Modules\FacultyHR\Services;

use App\Contracts\DashboardSource;
use Illuminate\Support\Carbon;
use Modules\FacultyHR\Models\Attendance;
use Modules\FacultyHR\Models\Employee;
use Modules\FacultyHR\Models\LeaveRequest;

final class DashboardData implements DashboardSource
{
    public function read(string $panel, int $userId, array $context): array
    {
        if ($panel === 'attendance' && ! $context['own']) {
            return ['daily' => $this->attendance($context['from'], $context['to'])];
        }
        $staff = Employee::where('user_id', $userId)->first();

        return match ($panel) {
            'attendance' => ['daily' => $staff ? $this->attendance($context['from'], $context['to'], $staff->id) : []],
            'headcount' => ['staff' => Employee::where('status', 'active')->count()],
            'events' => ['events' => $staff ? $this->leaveEvents($staff->id, $context['from'], $context['to']) : []],
            'leave' => ['balances' => $staff ? array_map(fn ($type) => (array) $type, app(LeaveService::class)->balances($staff->id, today()->year)) : [], 'leaves' => $staff ? $this->leaves($staff->id) : []],
            default => ['department' => $staff?->department, 'staffCode' => $staff?->employee_code, 'staffName' => $staff?->name],
        };
    }

    /**
     * Attendance by day for one employee, or for all who are not inactive.
     *
     * Only days on which someone was recorded count as working days, because holidays are not kept
     * anywhere. On a working day, an employee without a record or approved leave is absent.
     *
     * @return array<string, array{present: int, late: int, absent: int, leave: int}>
     */
    private function attendance(string $from, string $to, ?int $employeeId = null): array
    {
        $staff = Employee::where('status', '!=', 'inactive')->when($employeeId, fn ($query) => $query->whereKey($employeeId));
        $joined = (clone $staff)->pluck('joining_date', 'id');
        $between = fn ($query) => $query->where('attendances.date', '>=', $from)->where('attendances.date', '<=', $to.' 23:59:59');
        $onLeave = "exists (select 1 from leave_requests l where l.employee_id = attendances.employee_id and l.status = 'approved' and date(l.starts_on) <= date(attendances.date) and date(l.ends_on) >= date(attendances.date))";
        $marked = Attendance::whereIn('employee_id', (clone $staff)->select('id'))->tap($between)
            ->selectRaw("date(attendances.date) as day, sum(case when status = 'absent' then 0 else 1 end) as attended, sum(case when status = 'late' then 1 else 0 end) as late, sum(case when status <> 'absent' and $onLeave then 1 else 0 end) as leave_attended")
            ->groupByRaw('date(attendances.date)')->toBase()->get()->keyBy('day');
        $workingDays = $employeeId ? Attendance::query()->tap($between)->selectRaw('date(attendances.date) as day')->distinct()->toBase()->pluck('day') : $marked->keys();

        $leave = [];
        $requests = LeaveRequest::where('status', 'approved')->whereIn('employee_id', (clone $staff)->select('id'))->whereDate('starts_on', '<=', $to)->whereDate('ends_on', '>=', $from)->get(['starts_on', 'ends_on']);
        foreach ($requests as $request) {
            for ($day = $request->starts_on->copy(); $day->lte($request->ends_on); $day->addDay()) {
                $leave[$day->toDateString()] = ($leave[$day->toDateString()] ?? 0) + 1;
            }
        }

        $daily = [];
        foreach ($workingDays as $day) {
            $attended = (int) ($marked[$day]->attended ?? 0);
            $away = max(0, ($leave[$day] ?? 0) - (int) ($marked[$day]->leave_attended ?? 0));
            $expected = $joined->filter(fn ($date) => $date === null || $date->toDateString() <= $day)->count();
            // An employee who has not checked in yet today is not absent.
            if ($expected === 0 || ($employeeId && $day === today()->toDateString() && ! $attended && ! $away)) {
                continue;
            }
            $late = (int) ($marked[$day]->late ?? 0);
            $daily[$day] = ['present' => $attended - $late, 'late' => $late, 'absent' => max(0, $expected - $attended - $away), 'leave' => $away];
        }

        return $daily;
    }

    private function leaves(int $employeeId): array
    {
        return LeaveRequest::with('type')->where('employee_id', $employeeId)->latest('starts_on')->latest('id')->limit(4)->get()->map(fn ($request) => [
            'type' => $request->type?->name ?? 'Leave', 'from' => $request->starts_on->toDateString(), 'to' => $request->ends_on->toDateString(),
            'days' => $request->days, 'status' => LeaveRequest::STATUSES[$request->status] ?? $request->status, 'approved' => $request->badge(),
        ])->all();
    }

    private function leaveEvents(int $employeeId, string $from, string $to): array
    {
        $events = [];
        $requests = LeaveRequest::with('type')->where('employee_id', $employeeId)->where('status', 'approved')->whereDate('starts_on', '<=', $to)->whereDate('ends_on', '>=', $from)->get();
        foreach ($requests as $request) {
            $last = $request->ends_on->min(Carbon::parse($to));
            for ($day = $request->starts_on->max(Carbon::parse($from))->copy(); $day->lte($last); $day->addDay()) {
                $events[] = ['date' => $day->toDateString(), 'title' => 'My '.($request->type?->name ?? 'Leave'), 'type' => 'leave'];
            }
        }

        return $events;
    }
}

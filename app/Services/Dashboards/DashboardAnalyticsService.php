<?php

namespace App\Services\Dashboards;

use App\Contracts\DashboardSource;
use App\Models\Announcement;
use App\Models\User;
use App\Services\AnnouncementService;
use Carbon\CarbonImmutable;

/**
 * Charts, attendance months, the calendar, and the noticeboard shared by the role dashboards.
 *
 * Modules supply plain totals through DashboardSource; this class only arranges them for display.
 */
final class DashboardAnalyticsService
{
    private User $user;

    private CarbonImmutable $today;

    /** @var array<string, CarbonImmutable> Months chosen on the page, keyed by widget. */
    private array $months = [];

    private ?array $session = null;

    /** @param  array<string, mixed>  $view  Requested months (Y-m) keyed by staff, students, or calendar. */
    public function for(User $user, array $view): static
    {
        $this->user = $user;
        $this->today = CarbonImmutable::today();
        $this->session = null;
        foreach (['staff', 'students', 'calendar'] as $widget) {
            $month = $view[$widget] ?? null;
            $valid = is_string($month) && preg_match('/^20\d\d-(0[1-9]|1[0-2])$/', $month);
            $this->months[$widget] = $valid ? CarbonImmutable::createFromFormat('!Y-m', $month) : $this->today->startOfMonth();
            if ($widget !== 'calendar') {
                $this->months[$widget] = $this->months[$widget]->min($this->today->startOfMonth());
            }
        }

        return $this;
    }

    public function read(string $source, string $panel = 'summary', array $context = []): array
    {
        /** @var DashboardSource $reader */
        $reader = app('dashboard.'.$source);

        return $reader->read($panel, $this->user->id, $context);
    }

    /** @return array{name: string, from: string, to: string} The running session, or the last six months when none has started. */
    public function session(): array
    {
        if ($this->session) {
            return $this->session;
        }
        $session = $this->read('Academics', 'session')['session'];
        $started = $session && $session['from'] && $session['from'] <= $this->today->toDateString();
        $from = $started ? CarbonImmutable::parse($session['from'])->startOfMonth() : $this->today->startOfMonth()->subMonths(5);
        $to = $started && $session['to'] ? CarbonImmutable::parse($session['to'])->min($this->today) : $this->today;
        // A chart stays readable up to a year.
        $from = $from->max($to->startOfMonth()->subMonths(11));

        return $this->session = ['name' => $started ? $session['name'] : 'Last 6 Months', 'from' => $from->toDateString(), 'to' => $to->toDateString()];
    }

    /** New registrations a month, with the running total. */
    public function growth(): array
    {
        $session = $this->session();
        $data = $this->read('FinanceAccounting', 'growth', $session);
        $total = $data['before'];
        $new = $this->byMonth($session, fn (string $month) => $this->sumMonth($data['daily'], $month));
        $running = array_map(function ($count) use (&$total) {
            return $total += $count;
        }, array_values($new));

        return [
            'session' => $session['name'], 'empty' => $total === 0, 'total' => $total, 'added' => array_sum($new),
            'chart' => ['labels' => array_keys($new), 'series' => [
                ['name' => 'New Registrations', 'kind' => 'bar', 'color' => 'teal', 'data' => array_values($new)],
                ['name' => 'Total Registrations', 'kind' => 'line', 'color' => 'indigo', 'data' => $running],
            ]],
        ];
    }

    public function demographics(): array
    {
        $data = $this->read('Admissions', 'demographics', $this->read('Settings'));
        $students = array_sum($data['gender']);
        $known = $data['local'] + $data['others'];
        $gender = [];
        foreach (['Male' => 'indigo', 'Female' => 'teal', 'Other' => 'amber'] as $name => $color) {
            $count = $data['gender'][$name] ?? 0;
            $gender[] = ['name' => $name, 'color' => $color, 'count' => $count, 'percent' => $this->percent($count, $students)];
        }

        return ['students' => $students, 'gender' => $gender, 'known' => $known, 'localPercent' => $this->percent($data['local'], $known),
            'othersPercent' => $this->percent($data['others'], $known)] + $data;
    }

    /** Income and expenditure from the posted ledger, for this month by day and for the session by month. */
    public function revenue(): array
    {
        $session = $this->session();
        $month = $this->today->startOfMonth();
        $previous = $month->subMonth();
        $daily = $this->read('FinanceAccounting', 'revenue', [
            'from' => min($session['from'], $previous->toDateString()), 'to' => $this->today->toDateString(),
        ])['daily'];

        $days = [];
        for ($day = $month; $day->lte($this->today); $day = $day->addDay()) {
            $days[$day->format('j M')] = $daily[$day->toDateString()] ?? [];
        }
        $months = $this->byMonth($session, fn (string $key) => [
            'income' => $this->sumMonth($daily, $key, 'income'), 'expense' => $this->sumMonth($daily, $key, 'expense'),
        ]);
        $result = ['month' => $this->ledgerPeriod('Current Month', $days), 'session' => $this->ledgerPeriod($session['name'], $months)];

        // Compare with the same days of last month.
        $until = $previous->addDays(min($this->today->day, $previous->daysInMonth) - 1)->toDateString();
        $before = 0;
        foreach ($daily as $date => $amounts) {
            $before += $date >= $previous->toDateString() && $date <= $until ? ($amounts['income'] ?? 0) : 0;
        }
        $result['month']['change'] = $this->change($result['month']['income'], $before);

        return $result;
    }

    /** Staff attendance: everyone, or only the signed-in employee. */
    public function staffAttendance(bool $own): array
    {
        return $this->attendance('staff', $own ? 'My Attendance' : 'Employee Attendance', $own ? 'Days' : 'Check-Ins',
            fn ($from, $to) => $this->read('FacultyHR', 'attendance', ['from' => $from, 'to' => $to, 'own' => $own])['daily'], $own);
    }

    /** @param  string  $scope  all, teacher, or student. */
    public function studentAttendance(string $scope): array
    {
        return $this->attendance('students', $scope === 'student' ? 'My Attendance' : 'Student Attendance', $scope === 'student' ? 'Lectures' : 'Lecture Records',
            fn ($from, $to) => $this->read('Teaching', 'attendance', ['from' => $from, 'to' => $to, 'scope' => $scope])['daily'], $scope === 'student');
    }

    /** @param  array<string, array<string, mixed>>  $sources  Context keyed by the module that supplies events. */
    public function calendar(array $sources): array
    {
        $month = $this->months['calendar'];
        $end = $month->endOfMonth()->startOfDay();
        $until = $this->today->addDays(60);
        // One range covers the month and the upcoming list, unless the month shown is far from today.
        $ranges = $month->lte($until) && $end->gte($this->today->subDay())
            ? [[$month->min($this->today), $end->max($until)]]
            : [[$month, $end], [$this->today, $until]];
        $events = [];
        foreach ($sources as $source => $context) {
            foreach ($ranges as [$from, $to]) {
                array_push($events, ...$this->read($source, 'events', ['from' => $from->toDateString(), 'to' => $to->toDateString()] + $context)['events']);
            }
        }
        $byDay = collect($events)->unique(fn ($event) => $event['date'].$event['title'])->sortBy('date')->groupBy('date');

        return $this->navigation('calendar', $month, $month->addMonth()) + [
            'weeks' => $this->weeks($month, fn (CarbonImmutable $day) => [
                'day' => $day->day, 'date' => $day->toDateString(), 'today' => $day->equalTo($this->today), 'off' => $day->isSunday(),
                'events' => $byDay->get($day->toDateString(), collect())->all(),
            ]),
            'types' => $byDay->flatten(1)->pluck('type')->unique()->values()->all(),
            'upcoming' => $byDay->flatten(1)->filter(fn ($event) => $event['date'] >= $this->today->toDateString() && $event['date'] <= $until->toDateString())->take(5)->values()->all(),
        ];
    }

    /**
     * Announcements for the user, with sent notices and circulars for those who may read them.
     *
     * @param  callable(string, mixed): ?string  $link
     */
    public function noticeboard(callable $link, ?object $student = null): array
    {
        if ($student) {
            $query = app(AnnouncementService::class)->visibleFor($student)->withExists(['reads' => fn ($reads) => $reads->where('student_id', $student->id)->whereNotNull('read_at')]);
        } else {
            $query = Announcement::query()->available();
            // Staff who do not manage announcements see only those addressed to everyone.
            if (! $link('admin.announcements.index', [])) {
                $query->where('target_type', 'all')->whereNull('session_id')->whereNull('program_id');
            }
        }
        $notices = $query->orderByRaw('coalesce(published_at, created_at) desc')->orderByDesc('id')->limit(6)->get()->map(function (Announcement $item) use ($link, $student) {
            $date = $item->published_at ?? $item->created_at;

            return [
                'title' => $item->title, 'category' => $item->typeLabel(), 'date' => $date->toDateString(), 'body' => $item->message,
                'new' => $student ? ! $item->reads_exists : $date->gte($this->today->subDays(7)),
                'url' => $student ? route('student.announcements.show', $item->id) : $link('admin.announcements.show', $item->id),
            ];
        });
        if (! $student && $link('official-correspondence.index', [])) {
            foreach ($this->read('Correspondence', 'notices')['notices'] as $letter) {
                $date = CarbonImmutable::parse($letter['letter_date']);
                $notices->push(['title' => $letter['subject'], 'category' => ucfirst($letter['category']), 'date' => $date->toDateString(), 'body' => null,
                    'new' => $date->gte($this->today->subDays(7)), 'url' => $link('official-correspondence.preview', $letter['id'])]);
            }
        }

        return $notices->sortByDesc('date')->take(6)->values()->all();
    }

    /** Percentage change, or null when there is nothing to compare with. */
    public function change(float $now, float $before): ?float
    {
        return $before > 0 ? round(($now - $before) * 100 / $before, 1) : null;
    }

    public function percent(float $part, float $whole): ?float
    {
        return $whole > 0 ? round($part * 100 / $whole, 1) : null;
    }

    /**
     * One month of attendance as a calendar, its totals, and the trend up to today.
     *
     * Late counts as attended and leave is not counted, as in the class records.
     *
     * @param  callable(string, string): array<string, array{present: int, late: int, absent: int, leave: int}>  $read
     */
    private function attendance(string $widget, string $title, string $unit, callable $read, bool $personal): array
    {
        $month = $this->months[$widget];
        $end = $month->endOfMonth()->startOfDay()->min($this->today);
        $from = $this->today->startOfMonth()->subMonths(5);
        $daily = $read($from->toDateString(), $this->today->toDateString());
        $shown = $month->gte($from) ? $daily : $read($month->toDateString(), $end->toDateString());
        $shown = array_filter($shown, fn ($date) => str_starts_with($date, $month->format('Y-m')), ARRAY_FILTER_USE_KEY);

        $days = [];
        for ($day = $this->today->subDays(29); $day->lte($this->today); $day = $day->addDay()) {
            if (isset($daily[$day->toDateString()])) {
                // One person's day is either 0% or 100%, so their line averages the last seven days.
                $since = $personal ? $day->subDays(6)->toDateString() : $day->toDateString();
                $days[$day->format('j M')] = $this->rate(array_filter($daily, fn ($date) => $date >= $since && $date <= $day->toDateString(), ARRAY_FILTER_USE_KEY));
            }
        }
        $months = [];
        for ($i = $from; $i->lte($this->today); $i = $i->addMonth()) {
            $months[$i->format('M')] = $this->rate(array_filter($daily, fn ($date) => str_starts_with($date, $i->format('Y-m')), ARRAY_FILTER_USE_KEY));
        }
        $line = fn (array $points, string $name = 'Attendance') => ['labels' => array_keys($points), 'series' => [['name' => $name, 'kind' => 'area', 'color' => 'teal', 'data' => array_values($points)]]];
        $last = $month->addMonth();

        return $this->navigation($widget, $month, $last->lte($this->today) ? $last : null) + [
            'title' => $title, 'unit' => $unit, 'personal' => $personal, 'empty' => $shown === [], 'rate' => $this->rate($shown),
            'totals' => $this->totals($shown), 'today' => $daily[$this->today->toDateString()] ?? null,
            'trend' => $daily === [] ? null : ['days' => $line($days, $personal ? '7-Day Average' : 'Attendance'), 'months' => $line($months)],
            'weeks' => $this->weeks($month, fn (CarbonImmutable $day) => $this->attendanceDay($day, $shown[$day->toDateString()] ?? null)),
        ];
    }

    private function attendanceDay(CarbonImmutable $day, ?array $counts): array
    {
        $rate = $counts ? $this->rate([$counts]) : null;
        $level = match (true) {
            $rate === null && $counts !== null => 'leave',
            $rate === null => $day->isSunday() ? 'off' : 'none',
            $rate < 70 => 'low',
            $rate < 80 || ($counts['late'] > 0 && $counts['present'] === 0) => 'partial',
            default => 'high',
        };
        $detail = match (true) {
            $counts !== null => ($rate === null ? '' : $rate.'% · ').collect($counts)->filter()->map(fn ($count, $status) => ucfirst($status).' '.number_format($count))->implode(' · '),
            $day->gt($this->today) => 'Upcoming',
            default => $day->isSunday() ? 'Weekly Off' : 'No Records',
        };

        return ['day' => $day->day, 'level' => $level, 'today' => $day->equalTo($this->today), 'tip' => format_date($day).' · '.$detail];
    }

    private function totals(array $daily): array
    {
        $totals = ['present' => 0, 'late' => 0, 'absent' => 0, 'leave' => 0];
        foreach ($daily as $counts) {
            foreach ($totals as $status => $count) {
                $totals[$status] += $counts[$status];
            }
        }

        return $totals;
    }

    private function rate(array $daily): ?float
    {
        $totals = $this->totals($daily);
        $attended = $totals['present'] + $totals['late'];

        return $this->percent($attended, $attended + $totals['absent']);
    }

    private function ledgerPeriod(string $label, array $buckets): array
    {
        $income = array_map(fn ($bucket) => $bucket['income'] ?? 0, array_values($buckets));
        $expense = array_map(fn ($bucket) => $bucket['expense'] ?? 0, array_values($buckets));

        return [
            'label' => $label, 'income' => array_sum($income), 'expense' => array_sum($expense), 'net' => array_sum($income) - array_sum($expense),
            'chart' => ['labels' => array_keys($buckets), 'series' => [
                ['name' => 'Income', 'kind' => 'bar', 'color' => 'teal', 'data' => $income],
                ['name' => 'Expenditure', 'kind' => 'bar', 'color' => 'rose', 'data' => $expense],
                ['name' => 'Net Balance', 'kind' => 'line', 'color' => 'indigo', 'data' => array_map(fn ($in, $out) => $in - $out, $income, $expense)],
            ]],
        ];
    }

    private function byMonth(array $session, callable $value): array
    {
        $months = [];
        for ($month = CarbonImmutable::parse($session['from'])->startOfMonth(); $month->toDateString() <= $session['to']; $month = $month->addMonth()) {
            $months[$month->format('M Y')] = $value($month->format('Y-m'));
        }

        return $months;
    }

    private function sumMonth(array $daily, string $month, ?string $key = null): int
    {
        $sum = 0;
        foreach ($daily as $date => $value) {
            $sum += str_starts_with($date, $month) ? ($key ? $value[$key] ?? 0 : $value) : 0;
        }

        return $sum;
    }

    /** Weeks of a month from Monday, with null for days outside it. */
    private function weeks(CarbonImmutable $month, callable $cell): array
    {
        $cells = array_fill(0, $month->isoWeekday() - 1, null);
        for ($day = $month; $day->month === $month->month; $day = $day->addDay()) {
            $cells[] = $cell($day);
        }

        return array_chunk(array_pad($cells, (int) ceil(count($cells) / 7) * 7, null), 7);
    }

    private function navigation(string $widget, CarbonImmutable $month, ?CarbonImmutable $next): array
    {
        return ['widget' => $widget, 'month' => $month->format('F Y'), 'monthShort' => $month->format('M Y'), 'previous' => $month->subMonth()->format('Y-m'), 'next' => $next?->format('Y-m')];
    }
}

@extends('dashboards.workspace', ['heading' => 'Teacher Dashboard'])
@section('hero')
    <x-dashboard.ring :percent="$staffAttendance['rate']" title="My attendance this month" label="This Month" size="112" />
@endsection
@section('panels')
<div class="dash-kpis">
    <x-dashboard.kpi-card label="Today’s Classes" :value="isset($schedule) ? count($schedule) : null" icon="calendar-time" tone="indigo"
        :hint="isset($schedule) ? (($next = collect($schedule)->firstWhere(fn ($slot) => $slot['to'] > now()->format('H:i'))) ? 'Next at '.format_time($next['from']) : ($schedule ? 'All done for today' : 'Nothing scheduled')) : null" />
    <x-dashboard.kpi-card label="My Attendance" :value="$staffAttendance['rate'] === null ? '—' : $staffAttendance['rate'].'%'" icon="clock-check" tone="teal" :progress="$staffAttendance['rate']" :hint="$staffAttendance['month']" />
    <x-dashboard.kpi-card label="Assigned Courses / Programs" :value="isset($assigned) ? $assigned.' / '.$programs : null" icon="books" tone="amber" :hint="isset($learners) ? number_format($learners).' enrolled '.Str::plural('student', $learners) : null" />
    <x-dashboard.kpi-card label="Average Student Attendance" :value="isset($studentAttendance) ? ($studentAttendance['rate'] === null ? '—' : $studentAttendance['rate'].'%') : null" icon="users" tone="indigo" :progress="$studentAttendance['rate'] ?? null" :hint="$studentAttendance['month'] ?? null" />
</div>
<div class="row">
    @isset($schedule)
    <div class="col-xl-8">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Today’s Classes Schedule</h2><p>{{ today()->format('l') }}, {{ format_date(today()) }}</p></div>@if ($url = $link('teaching.my.index'))<a class="dash-link" href="{{ $url }}">My Classes</a>@endif</div>
            <div class="card-body">
                @if ($schedule)
                    <ol class="dash-timeline">
                        @foreach ($schedule as $slot)
                            <li class="dash-tone-{{ $slot['lecture'] ? 'teal' : 'indigo' }}">
                                <time datetime="{{ $slot['from'] }}">{{ format_time($slot['from']) }} – {{ format_time($slot['to']) }}</time>
                                <div class="dash-grow"><strong>{{ $slot['code'] }} · {{ $slot['title'] }}</strong><small>{{ $slot['group'] }}</small><small>{{ $slot['room'] ?: 'No room set' }}</small></div>
                                <div class="d-flex flex-wrap align-items-start gap-2">
                                    @if ($slot['lecture'])
                                        <span class="dash-pill dash-pill--good">Attendance Taken</span>
                                    @elseif ($url = $link('teaching.my.lectures.create', $slot['class']))
                                        <a class="btn btn-sm btn-primary" href="{{ $url }}">Mark Attendance</a>
                                    @endif
                                    @if ($url = $link('teaching.my.show', $slot['class']))<a class="btn btn-sm btn-outline-primary" href="{{ $url }}">Details</a>@endif
                                </div>
                            </li>
                        @endforeach
                    </ol>
                @else
                    <x-dashboard.empty icon="calendar-off" title="No classes scheduled for today" text="Periods appear here from the class timetable." />
                @endif
            </div>
        </section>
    </div>
    @endisset
    <div class="col-xl-{{ isset($schedule) ? 4 : 12 }}"><x-dashboard.noticeboard-widget :items="$noticeboard" /></div>
</div>
<div class="row">
    @isset($studentAttendance)<div class="col-lg-6 col-xl-4"><x-dashboard.attendance-heatmap :data="$studentAttendance" empty-text="Records appear here when you mark a lecture." /></div>@endisset
    <div class="col-lg-6 col-xl-4"><x-dashboard.attendance-heatmap :data="$staffAttendance" empty-text="Use Attendance in the header to check in." /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
</div>
@isset($classes)
<div class="row">
    <div class="col-xl-8">@include('dashboards.partials.table', ['titleText' => 'My Current Teaching Load', 'columns' => ['Program', 'Session', 'Semester', 'Course', 'Students'], 'rows' => $classes, 'emptyText' => 'No classes are allocated to you yet.'])</div>
    <div class="col-xl-4">@include('dashboards.partials.table', ['titleText' => 'My Programs & Study Plans', 'columns' => ['Program', 'Session', 'Courses'], 'rows' => $plans, 'emptyText' => 'No programs yet.'])</div>
</div>
@endisset
@endsection

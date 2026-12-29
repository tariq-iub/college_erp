@extends('dashboards.workspace', ['heading' => 'Student Dashboard'])
@if (! $student)
@section('panels')
<section class="card"><div class="card-body"><x-dashboard.empty icon="user-question" title="Your student profile is not linked yet." text="Contact Admissions for help." /></div></section>
@endsection
@else
@section('notice')
@if ($unreadAnnouncements->isNotEmpty())
<div class="alert alert-info d-flex flex-wrap align-items-center gap-3 mb-3" role="alert">
    <i class="ti ti-bell-ringing fs-3" aria-hidden="true"></i>
    <div class="flex-grow-1"><strong>You have {{ $unreadAnnouncements->count() }} new News / Announcement(s)</strong><p class="mb-0 small">Review the latest updates shared by your institute.</p></div>
    <a href="{{ route('student.announcements.index') }}" class="btn btn-sm btn-primary"><i class="ti ti-speakerphone me-1" aria-hidden="true"></i>View All News &amp; Announcements</a>
</div>
@endif
@endsection
@section('welcome')
    <div class="dash-hero-person">
        @if ($student->getFirstMediaUrl())<img class="dash-hero-photo" src="{{ $student->getFirstMediaUrl() }}" alt="" width="64" height="64">@else<span class="dash-hero-photo"><i class="ti ti-user" aria-hidden="true"></i></span>@endif
        <div>
            <h2>Welcome, {{ $student->first_name }} {{ $student->last_name }}</h2>
            <ul class="dash-chips">
                <li><i class="ti ti-id" aria-hidden="true"></i>{{ $registration?->college_roll_number ?: 'Roll Number Not Assigned' }}</li>
                <li><i class="ti ti-book" aria-hidden="true"></i>{{ $program ?: 'No Program Assigned' }}</li>
                <li>{{ $semester ? 'Semester '.$semester->number.($semester->section ? ' · Section '.$semester->section : '') : 'Current semester not recorded' }}</li>
                <li>Enrollment: {{ ucfirst($registration?->status ?? 'not registered') }}</li>
            </ul>
        </div>
    </div>
    <ul class="dash-chips dash-hero-dates">
        <li><i class="ti ti-calendar" aria-hidden="true"></i>{{ today()->format('l') }}, {{ format_date(today()) }}</li>
        <li><i class="ti ti-school" aria-hidden="true"></i>{{ $session ?: 'No Session Assigned' }}</li>
    </ul>
@endsection
@section('hero')
    <x-dashboard.attendance-bar :percent="$studentAttendance['rate']" />
@endsection
@section('panels')
@php($credits = array_sum(array_column($courses, 'credits')))
<div class="dash-kpis">
    <x-dashboard.kpi-card label="Total Payable" :value="$summary['billed']" money icon="receipt" tone="indigo" :href="route('student.ledger')" />
    <x-dashboard.kpi-card label="Total Paid" :value="$summary['paid']" money icon="checks" tone="teal" :progress="$summary['billed'] > 0 ? 100 * $summary['credited'] / $summary['billed'] : null"
        :hint="$summary['credited'] > $summary['paid'] ? 'Plus '.format_currency($summary['credited'] - $summary['paid']).' in discounts' : null" />
    <x-dashboard.kpi-card label="Net Receivable" :value="$summary['balance']" money icon="wallet" :tone="$summary['balance'] > 0 ? 'rose' : 'teal'" :href="route('student.challans.index')"
        :trend="$summary['balance'] > 0 ? number_format($unpaidCount).' unpaid '.Str::plural('challan', $unpaidCount) : 'All clear'" trend-tone="{{ $summary['balance'] > 0 ? 'bad' : 'good' }}" />
    <x-dashboard.kpi-card label="Courses / Credits" :value="count($courses).' / '.$credits" icon="books" tone="amber" :href="route('student.study-plan')" :hint="'Documents '.$uploaded.' of '.$required" />
</div>
<div class="row">
    <div class="col-lg-6 col-xl-5"><x-dashboard.attendance-heatmap :data="$studentAttendance" title="My Monthly Attendance" empty-text="Records appear here when your teachers mark a lecture." /></div>
    <div class="col-lg-6 col-xl-7 dash-stack">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Unpaid Challans</h2></div><a class="dash-link" href="{{ route('student.challans.index') }}">View All</a></div>
            <div class="card-body">
                <ul class="dash-list">
                    @forelse ($unpaid as $challan)
                        <li>
                            <div class="dash-grow"><strong>{{ $challan->challan_no }}</strong><small>Due {{ format_date($challan->due_date) }}@if ($challan->due_date && $challan->due_date < today()->toDateString()) · <span class="text-danger">Overdue</span>@endif</small></div>
                            <x-dashboard.money :amount="$challan->balance" />
                            <span class="d-flex gap-2"><a class="btn btn-sm btn-primary" href="{{ route('student.challans.print', $challan->id) }}"><i class="ti ti-printer me-1" aria-hidden="true"></i>Print Challan</a><a class="btn btn-sm btn-outline-primary" href="{{ route('student.challans.download', $challan->id) }}">Download PDF</a></span>
                        </li>
                    @empty
                        <li class="dash-quiet">No unpaid challans.</li>
                    @endforelse
                </ul>
            </div>
        </section>
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Study Plan Snapshot</h2></div><a class="dash-link" href="{{ route('student.study-plan') }}">View Study Plan</a></div>
            <div class="card-body">
                @php($shown = collect($courses)->when($semester, fn ($items) => $items->where('semester', $semester->number)))
                <ul class="dash-list">
                    @forelse (($shown->isEmpty() ? collect($courses) : $shown)->take(5) as $course)
                        <li><div class="dash-grow"><strong>{{ $course['title'] }}</strong><small>Semester {{ $course['semester'] }}</small></div><span class="dash-pill">{{ $course['credits'] ?? 0 }} Credits</span></li>
                    @empty
                        <li class="dash-quiet">No study plan assigned.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" :all="route('student.announcements.index')" /></div>
    <div class="col-xl-4">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Latest Results</h2>@if ($results)<p>Semester {{ $results['semester'] }} · {{ $results['status'] }}</p>@endif</div><a class="dash-link" href="{{ route('student.results') }}">View Results</a></div>
            <div class="card-body">
                @if ($results)
                    <dl class="dash-totals"><div><dt>GPA</dt><dd>{{ $results['gpa'] === null ? '—' : number_format($results['gpa'], 2) }}</dd></div><div><dt>CGPA</dt><dd>{{ $results['cgpa'] === null ? '—' : number_format($results['cgpa'], 2) }}</dd></div></dl>
                    <ul class="dash-list">
                        @foreach (array_slice($results['courses'], 0, 6) as $course)
                            <li><div class="dash-grow"><strong>{{ $course['title'] }}</strong><small>{{ $course['percentage'] }}%</small></div><span class="dash-pill dash-pill--{{ $course['passed'] ? 'good' : 'bad' }}">{{ $course['grade'] }}</span></li>
                        @endforeach
                    </ul>
                @else
                    <x-dashboard.empty icon="certificate" title="No Results Published Yet" />
                @endif
                @if ($test)
                    <h3 class="dash-subhead">Admission Test</h3>
                    <div class="dash-event"><span class="dash-dot is-academic" aria-hidden="true"></span><span>{{ $test['test_title'] }}</span><strong>{{ $test['obtained_marks'] }}/{{ $test['total_marks'] }}</strong></div>
                @endif
            </div>
        </section>
    </div>
</div>
<div class="row">
    <div class="col-lg-7">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Recent Ledger Activity</h2></div><a class="dash-link" href="{{ route('student.ledger') }}">View Full Ledger</a></div>
            <div class="card-body">
                <ul class="dash-list">
                    @forelse ($recent as $line)
                        <li><div class="dash-grow">{{ $line->narration }}</div><span class="dash-pill dash-pill--{{ $line->debit ? 'care' : 'good' }}">{{ $line->debit ? 'Charge' : 'Credit' }}</span><x-dashboard.money :amount="$line->debit ?: $line->credit" /></li>
                    @empty
                        <li class="dash-quiet">No ledger activity yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
    <div class="col-lg-5">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Support Tickets</h2><p>{{ number_format($openTickets) }} open</p></div><a class="dash-link" href="{{ route('student.tickets.create') }}">Open a Ticket</a></div>
            <div class="card-body">
                <ul class="dash-list">
                    @forelse ($tickets as $ticket)
                        <li><div class="dash-grow"><a class="fw-semibold" href="{{ route('student.tickets.show', $ticket) }}">{{ $ticket->subject }}</a></div><span class="dash-pill">{{ Str::headline($ticket->status) }}</span></li>
                    @empty
                        <li class="dash-quiet">No support tickets yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
</div>
@if ($unreadAnnouncements->isNotEmpty())
    @include('student-portal.announcements.partials.popup-modal', ['unreadAnnouncements' => $unreadAnnouncements])
@endif
@endsection
@endif

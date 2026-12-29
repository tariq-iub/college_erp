@extends('dashboards.workspace', ['heading' => 'Employee Dashboard'])
@section('chips')
    <li><i class="ti ti-id" aria-hidden="true"></i>{{ $staffCode ? 'Employee '.$staffCode : 'Employee Profile Not Linked' }}</li>
@endsection
@section('hero')
    <x-dashboard.ring :percent="$staffAttendance['rate']" title="My attendance this month" label="This Month" size="112" />
@endsection
@section('panels')
@php($limited = collect($balances ?? [])->whereNotNull('left'))
@if (! $staffCode)
    <div class="alert alert-info">Your login is not linked to an employee record yet, so attendance, leave, and payslips are empty. Contact Human Resources for help.</div>
@endif
<div class="dash-kpis">
    <x-dashboard.kpi-card label="Monthly Attendance" :value="$staffAttendance['rate'] === null ? '—' : $staffAttendance['rate'].'%'" icon="clock-check" tone="teal" :progress="$staffAttendance['rate']" :hint="$staffAttendance['month']" />
    <x-dashboard.kpi-card label="Leave Balance" :value="isset($balances) ? ($limited->isEmpty() ? '—' : (float) $limited->sum('left').' Days') : null" icon="beach" tone="indigo" :href="$link('leave.my.index')" :hint="$limited->isEmpty() ? null : (float) $limited->sum('used').' used in '.today()->year" />
    <x-dashboard.kpi-card label="Latest Net Salary" :value="$payslip['net'] ?? null" money icon="wallet" tone="teal" :href="$link('payroll.my.index')" :hint="$payslip['month'] ?? null" :trend="isset($payslip) ? ($payslip['paid'] ? 'Paid' : 'Approved') : null" trend-tone="good" />
    <x-dashboard.kpi-card label="Active Students" :value="$activeStudents ?? null" icon="users" tone="indigo" :href="$link('students.index')" />
    <x-dashboard.kpi-card label="Active Programs" :value="isset($offers) ? count($offers) : null" icon="school" tone="amber" :href="$link('session-programs.index')" />
    <x-dashboard.kpi-card label="Available Tools" :value="count($shortcuts)" icon="apps" tone="amber" />
</div>
<div class="row">
    <div class="col-lg-6 col-xl-5"><x-dashboard.attendance-heatmap :data="$staffAttendance" empty-text="Use Attendance in the header to check in." /></div>
    <div class="col-lg-6 col-xl-7 dash-stack">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Quick Access</h2></div></div>
            <div class="card-body">
                @if ($shortcuts)
                    <div class="dash-shortcuts">@foreach ($shortcuts as $name => $url)<a href="{{ $url }}">{{ $name }}<i class="ti ti-arrow-up-right" aria-hidden="true"></i></a>@endforeach</div>
                @else
                    <p class="dash-quiet">No additional tools assigned.</p>
                @endif
            </div>
        </section>
        @isset($balances)
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Leave Balance & Requests</h2></div>@if ($url = $link('leave.my.index'))<a class="dash-link" href="{{ $url }}">View All</a>@endif</div>
            <div class="card-body">
                <div class="row g-4">
                    <div class="col-xl-5">
                        <ul class="dash-bars">
                            @forelse ($limited as $type)
                                <li><div><span>{{ $type['name'] }}</span><strong>{{ (float) $type['left'] }} Left</strong></div><div class="dash-meter dash-tone-indigo"><span style="width: {{ ($type['left'] + $type['used']) > 0 ? 100 * $type['left'] / ($type['left'] + $type['used']) : 0 }}%"></span></div></li>
                            @empty
                                <li class="dash-quiet">No leave balance to show.</li>
                            @endforelse
                        </ul>
                    </div>
                    <div class="col-xl-7">
                        <ul class="dash-list">
                            @forelse ($leaves as $leave)
                                <li><div class="dash-grow"><strong>{{ $leave['type'] }}</strong><small>{{ format_date($leave['from']) }}{{ $leave['to'] !== $leave['from'] ? ' to '.format_date($leave['to']) : '' }} · {{ $leave['days'] }} {{ $leave['days'] == 1 ? 'day' : 'days' }}</small></div><span class="dash-pill dash-pill--{{ $leave['approved'] === null ? 'care' : ($leave['approved'] ? 'good' : 'bad') }}">{{ $leave['status'] }}</span></li>
                            @empty
                                <li class="dash-quiet">No leave requests yet.</li>
                            @endforelse
                        </ul>
                    </div>
                </div>
            </div>
        </section>
        @endisset
    </div>
</div>
<div class="row">
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" /></div>
    <div class="col-xl-4 dash-stack">
        @if ($payslip ?? null)
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Latest Payslip</h2><p>{{ $payslip['month'] }}</p></div>@if ($url = $link('payroll.my.pdf', $payslip['id']))<a class="dash-link" href="{{ $url }}">Download</a>@endif</div>
            <div class="card-body">
                <ul class="dash-rows">
                    @foreach (['Gross Salary' => 'gross', 'Deductions' => 'deductions', 'Net Salary' => 'net'] as $name => $field)
                        <li><span>{{ $name }}</span><strong><x-dashboard.money :amount="$payslip[$field]" /></strong></li>
                    @endforeach
                </ul>
            </div>
        </section>
        @endif
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Profile & Security</h2></div></div>
            <div class="card-body text-break"><strong>{{ $user->email }}</strong>
                <p class="dash-quiet mb-3">Account {{ $user->is_active ? 'active' : 'inactive' }} · Email {{ $user->email_verified_at ? 'verified' : 'not verified' }} · Member since {{ format_date($user->created_at) }}</p>
                <a href="{{ $actions['My Account'] }}">Manage Profile & Password</a>
            </div>
        </section>
    </div>
</div>
@endsection

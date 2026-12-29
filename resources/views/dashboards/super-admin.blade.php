@extends('dashboards.workspace', ['heading' => 'Super Administrator Dashboard'])
@section('chips')
    <li><i class="ti ti-mail-cog" aria-hidden="true"></i>{{ $mail }}</li>
@endsection
@section('panels')
<div class="dash-kpis">
    @include('dashboards.partials.office-kpis')
    <x-dashboard.kpi-card label="Active Staff" :value="$staff" icon="id-badge-2" tone="indigo" :href="$link('facultyhr.index')"
        :trend="($attended = $staffAttendance['today'] ?? null) ? number_format($attended['present'] + $attended['late']).' in today' : 'No check-ins today'" trend-tone="{{ $attended ? 'good' : 'neutral' }}"
        :hint="number_format($users).' active users · '.number_format($roles).' roles'" />
    <x-dashboard.kpi-card label="Official Letters Sent" :value="$sent" icon="mail" tone="amber" :href="$link('official-correspondence.index')" :hint="number_format($drafts).' '.Str::plural('draft', $drafts)" />
</div>
@include('dashboards.partials.overview')
<div class="row">
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" :all="$link('admin.announcements.index')" /></div>
    <div class="col-xl-4">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Recent Activity</h2></div>@if ($url = $link('admin.activity-logs.index'))<a class="dash-link" href="{{ $url }}">View All</a>@endif</div>
            <div class="card-body">
                @if ($activities->isEmpty())
                    <x-dashboard.empty icon="history" title="No Activity Yet" />
                @else
                    <ul class="dash-timeline dash-tone-indigo">
                        @foreach ($activities as $activity)
                            <li><div class="dash-grow"><strong>{{ Str::headline($activity->event ?: $activity->description) }}</strong>
                                <small>{{ $activity->causer?->name ?? 'System' }}{{ $activity->subject_type ? ' · '.Str::headline(class_basename($activity->subject_type)).' #'.$activity->subject_id : '' }}</small>
                                <small>{{ format_date($activity->created_at) }} · {{ format_time($activity->created_at) }}</small></div></li>
                        @endforeach
                    </ul>
                @endif
            </div>
        </section>
    </div>
</div>
@include('dashboards.partials.intake')
@endsection

{{-- This month's attendance in the welcome card. 80 and above is good, 70 to 79 needs care, and below 70 is low. --}}
@props(['percent' => null])
@php($level = $percent === null ? 'none' : ($percent >= 80 ? 'high' : ($percent >= 70 ? 'partial' : 'low')))
<div {{ $attributes->class(['dash-hero-attendance', 'is-'.$level]) }} role="img" aria-label="My attendance this month: {{ $percent === null ? 'no records' : $percent.'%' }}">
    <div class="dash-hero-attendance-text" aria-hidden="true"><span>Attendance <small>This Month</small></span><strong>{{ $percent === null ? '—' : round($percent).'%' }}</strong></div>
    <div class="dash-hero-attendance-track" aria-hidden="true">@if ($percent > 0)<span style="width: {{ min(100, $percent) }}%"></span>@endif</div>
</div>

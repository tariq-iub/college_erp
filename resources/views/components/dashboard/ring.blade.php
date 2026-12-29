{{-- A percentage as a ring. 80 and above is good, 70 to 79 needs care, and below 70 is low. --}}
@props(['percent' => null, 'label' => 'Attendance', 'title' => null, 'size' => 104])
@php($level = $percent === null ? 'none' : ($percent >= 80 ? 'high' : ($percent >= 70 ? 'partial' : 'low')))
<div {{ $attributes->class(['dash-ring', 'is-'.$level]) }} style="--dash-ring: {{ (int) $size }}px" role="img" aria-label="{{ $title ?? $label }}: {{ $percent === null ? 'no records' : $percent.'%' }}">
    <svg viewBox="0 0 100 100" aria-hidden="true">
        <circle class="dash-ring-track" cx="50" cy="50" r="42" pathLength="100" />
        @if ($percent > 0)<circle class="dash-ring-fill" cx="50" cy="50" r="42" pathLength="100" stroke-dasharray="{{ min(100, $percent) }} 100" />@endif
    </svg>
    <div aria-hidden="true"><strong>{{ $percent === null ? '—' : round($percent).'%' }}</strong><span>{{ $label }}</span></div>
</div>

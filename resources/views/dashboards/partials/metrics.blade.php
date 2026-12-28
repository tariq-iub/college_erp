<div class="dashboard-metrics">
    @foreach($metrics as [$label,$value,$icon,$tone])
        @if($value !== null)
            <article class="dashboard-metric dashboard-metric--{{ $tone }}">
                <div class="d-flex align-items-center gap-2 mb-2">
                    <i class="dashboard-metric-icon flex-shrink-0 ti ti-{{ $icon }}" aria-hidden="true"></i>
                    <span class="dashboard-metric-label small">{{ $label }}</span>
                </div>
                <strong class="dashboard-metric-value fs-18 text-break">{{ $value }}</strong>
            </article>
        @endif
    @endforeach
</div>

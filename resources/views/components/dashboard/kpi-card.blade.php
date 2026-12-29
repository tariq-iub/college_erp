{{-- One headline figure. It is left out when the value is null, so a role sees only the figures it may open. --}}
@props([
    'label', 'value' => null, 'icon', 'tone' => 'indigo', 'money' => false,
    'trend' => null, 'trendTone' => 'neutral', 'hint' => null, 'progress' => null, 'spark' => [], 'href' => null,
])
@if ($value !== null)
<article {{ $attributes->class(['dash-kpi', 'dash-tone-'.$tone]) }}>
    <div class="dash-kpi-top">
        <span class="dash-icon"><i class="ti ti-{{ $icon }}" aria-hidden="true"></i></span>
        <h2 class="dash-kpi-label">
            @if ($href)<a class="stretched-link" href="{{ $href }}">{{ $label }}</a>@else{{ $label }}@endif
        </h2>
    </div>
    <div class="dash-kpi-value">
        @if ($money)<x-dashboard.money :amount="$value" />@else{{ is_int($value) ? number_format($value) : $value }}@endif
    </div>
    @if ($progress !== null)
        <div class="dash-meter" role="progressbar" aria-label="{{ $label }}" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ round($progress) }}"><span style="width: {{ max(0, min(100, $progress)) }}%"></span></div>
    @endif
    @if ($trend || $hint || count($spark) > 1)
        <div class="dash-kpi-foot">
            @if ($trend)<span class="dash-pill dash-pill--{{ $trendTone }}">{{ $trend }}</span>@endif
            @if ($hint)<span class="dash-kpi-hint">{{ $hint }}</span>@endif
            @if (count($spark) > 1 && max($spark) > 0)
                @php
                    [$low, $high] = [min($spark), max($spark)];
                    $points = collect(array_values($spark))->map(fn ($point, $i) => round($i * 72 / (count($spark) - 1) + 3, 1).','.round(21 - ($high > $low ? ($point - $low) / ($high - $low) : 0.5) * 18, 1));
                    [$endX, $endY] = explode(',', $points->last());
                @endphp
                <svg class="dash-spark" viewBox="0 0 78 24" width="78" height="24" aria-hidden="true"><polyline points="{{ $points->implode(' ') }}" /><circle cx="{{ $endX }}" cy="{{ $endY }}" r="2.6" /></svg>
            @endif
        </div>
    @endif
</article>
@endif

@php($people = $demographics)
<section class="card dash-card">
    <div class="card-header dash-head"><div class="dash-head-text"><h2>Student Demographics</h2><p>Active students by gender and home city</p></div></div>
    <div class="card-body">
        @if (! $people['students'])
            <x-dashboard.empty icon="users" title="No Active Students Yet" />
        @else
            <div class="dash-donut">
                <div class="dash-donut-chart">
                    <canvas role="img" aria-label="Active students by gender" data-kind="donut" data-dash-chart="{{ json_encode(['only' => $people['gender']]) }}"></canvas>
                    <div><strong>{{ number_format($people['students']) }}</strong><span>Students</span></div>
                </div>
                <ul class="dash-rows">
                    @foreach ($people['gender'] as $part)
                        <li><span class="dash-key dash-tone-{{ $part['color'] }}" aria-hidden="true"></span><span>{{ $part['name'] }}</span><strong>{{ number_format($part['count']) }} <small>{{ $part['percent'] }}%</small></strong></li>
                    @endforeach
                </ul>
            </div>
            <h3 class="dash-subhead">Local vs Other Cities</h3>
            @if ($people['localCity'] === null)
                <p class="dash-quiet">Name the city in the institution address in Settings to compare local and out-of-city students.</p>
            @elseif (! $people['known'])
                <p class="dash-quiet">No student has a home city recorded yet.</p>
            @else
                <div class="dash-split mb-2" role="img" aria-label="{{ $people['localCity'] }} {{ $people['localPercent'] }}%, other cities {{ $people['othersPercent'] }}%">
                    @if ($people['local'])<span class="dash-tone-teal" style="width: {{ $people['localPercent'] }}%"></span>@endif
                    @if ($people['others'])<span class="dash-tone-indigo" style="width: {{ $people['othersPercent'] }}%"></span>@endif
                </div>
                <ul class="dash-rows">
                    <li><span class="dash-key dash-tone-teal" aria-hidden="true"></span><span>{{ $people['localCity'] }} (Local)</span><strong>{{ number_format($people['local']) }} <small>{{ $people['localPercent'] }}%</small></strong></li>
                    <li><span class="dash-key dash-tone-indigo" aria-hidden="true"></span><span>Other Cities</span><strong>{{ number_format($people['others']) }} <small>{{ $people['othersPercent'] }}%</small></strong></li>
                </ul>
            @endif
            @if ($people['origins'])
                <h3 class="dash-subhead">{{ $people['localCity'] === null ? 'Top Home Cities' : 'Top Out-of-City Origins' }}</h3>
                <ul class="dash-bars">
                    @foreach ($people['origins'] as $city => $total)
                        <li><div><span>{{ $city }}</span><strong>{{ number_format($total) }}</strong></div><div class="dash-meter dash-tone-indigo"><span style="width: {{ 100 * $total / max($people['origins']) }}%"></span></div></li>
                    @endforeach
                </ul>
            @endif
            @if ($people['unknown'])
                <p class="dash-quiet mt-3">{{ number_format($people['unknown']) }} {{ Str::plural('student', $people['unknown']) }} without a home city {{ $people['unknown'] === 1 ? 'is' : 'are' }} left out of the city figures.</p>
            @endif
        @endif
    </div>
</section>

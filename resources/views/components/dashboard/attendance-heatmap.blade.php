{{-- A month of attendance as a calendar, its totals, and the recent trend. --}}
@props(['data', 'title' => null, 'emptyText' => 'Records appear here as soon as attendance is taken.'])
@php($title ??= $data['title'])
<section {{ $attributes->class(['card', 'dash-card', 'dash-attendance']) }} id="dash-{{ $data['widget'] }}">
    <div class="card-header dash-head">
        <div class="dash-head-text"><h2>{{ $title }}</h2></div>
        <x-dashboard.month-nav :data="$data" />
    </div>
    <div class="card-body">
        @if ($data['empty'])
            <div class="dash-ready"><i class="ti ti-calendar-check" aria-hidden="true"></i><div><strong>Attendance Data Ready</strong><p>No records logged {{ $data['next'] ? 'in '.$data['month'] : 'this month yet' }}. {{ $emptyText }}</p></div></div>
        @else
            <div class="dash-att-top">
                <div class="dash-att-rate"><strong>{{ $data['rate'] === null ? '—' : $data['rate'].'%' }}</strong><span>Attended</span></div>
                <dl class="dash-att-totals">
                    @foreach (['present' => 'high', 'late' => 'partial', 'absent' => 'low', 'leave' => 'leave'] as $status => $level)
                        <div><dt><span class="dash-swatch is-{{ $level }}" aria-hidden="true"></span>{{ ucfirst($status) }}</dt><dd>{{ number_format($data['totals'][$status]) }}</dd></div>
                    @endforeach
                </dl>
            </div>
            @if ($data['today'] && ! $data['personal'])
                <p class="dash-today">Today <span class="dash-pill dash-pill--good">{{ number_format($data['today']['present'] + $data['today']['late']) }} Present</span><span class="dash-pill">{{ number_format($data['today']['leave']) }} Leave</span><span class="dash-pill dash-pill--bad">{{ number_format($data['today']['absent']) }} Absent</span></p>
            @endif
        @endif
        <div class="dash-heat" role="group" aria-label="{{ $title }}, {{ $data['month'] }}">
            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $name)<span class="dash-weekday" aria-hidden="true">{{ $name }}</span>@endforeach
            @foreach ($data['weeks'] as $week)
                @foreach ($week as $cell)
                    @if ($cell)
                        <span @class(['dash-cell', 'is-'.$cell['level'], 'is-today' => $cell['today']]) role="img" aria-label="{{ $cell['tip'] }}" data-dash-tip="{{ $cell['tip'] }}">{{ $cell['day'] }}</span>
                    @else
                        <span aria-hidden="true"></span>
                    @endif
                @endforeach
            @endforeach
        </div>
        <ul class="dash-legend dash-legend--heat">
            @foreach (($data['personal'] ? ['high' => 'Present', 'partial' => 'Late / Partial', 'low' => 'Absent / Low', 'leave' => 'Leave'] : ['high' => '80% and Above', 'partial' => '70–79%', 'low' => 'Below 70%']) + ['off' => 'Off'] as $level => $name)
                <li><span class="dash-swatch is-{{ $level }}" aria-hidden="true"></span>{{ $name }}</li>
            @endforeach
        </ul>
        @if ($data['trend'])
            <div class="dash-trend" data-dash-periods>
                <div class="dash-trend-head">
                    <h3>Attendance Trend</h3>
                    <div class="dash-pills" role="group" aria-label="Trend Period">
                        <button type="button" data-dash-period="days" aria-pressed="true">30 Days</button>
                        <button type="button" data-dash-period="months" aria-pressed="false">6 Months</button>
                    </div>
                </div>
                <div class="dash-canvas"><canvas role="img" aria-label="{{ $title }} trend. {{ collect($data['trend']['months']['labels'])->map(fn ($label, $i) => $label.' '.($data['trend']['months']['series'][0]['data'][$i] === null ? 'no records' : $data['trend']['months']['series'][0]['data'][$i].'%'))->implode(', ') }}" data-dash-chart="{{ json_encode($data['trend']) }}" data-percent data-mini></canvas></div>
            </div>
        @endif
    </div>
</section>

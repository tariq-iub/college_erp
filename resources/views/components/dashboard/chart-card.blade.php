{{-- A chart drawn by dashboard.js. Pass one chart, or several keyed by period with their labels in "periods". --}}
@props(['title', 'subtitle' => null, 'chart' => null, 'charts' => [], 'periods' => [], 'money' => false, 'percent' => false, 'empty' => null, 'height' => 280, 'legend' => true])
@php($all = $charts ?: ['only' => $chart])
<section {{ $attributes->class(['card', 'dash-card', 'dash-chart']) }} data-dash-periods>
    <div class="card-header dash-head">
        <div class="dash-head-text">
            <h2>{{ $title }}</h2>
            @if ($subtitle)<p>{{ $subtitle }}</p>@endif
        </div>
        @if (count($periods) > 1)
            <div class="dash-pills" role="group" aria-label="{{ $title }} Period">
                @foreach ($periods as $key => $name)
                    <button type="button" data-dash-period="{{ $key }}" aria-pressed="{{ $loop->first ? 'true' : 'false' }}">{{ $name }}</button>
                @endforeach
            </div>
        @endif
        {{ $tools ?? '' }}
    </div>
    <div class="card-body">
        {{ $slot }}
        @if ($empty)
            <x-dashboard.empty icon="chart-bar" :title="$empty" />
        @else
            @if ($legend)
            <ul class="dash-legend">
                @foreach (reset($all)['series'] as $series)
                    <li><span @class(['dash-key', 'is-line' => $series['kind'] !== 'bar', 'dash-tone-'.$series['color']]) aria-hidden="true"></span>{{ $series['name'] }}</li>
                @endforeach
            </ul>
            @endif
            <div class="dash-canvas" style="min-height: {{ (int) $height }}px">
                <canvas role="img" aria-label="{{ $title }}. The figures are in the table that follows." data-dash-chart="{{ json_encode($all) }}"
                    @if ($money) data-currency="{{ setting('currency_symbol', 'PKR') }}" data-currency-side="{{ setting('currency_position', 'left') }}" @endif @if ($percent) data-percent @endif></canvas>
            </div>
            @foreach ($all as $key => $data)
                <div class="visually-hidden"><table>
                    <caption>{{ $title }}{{ isset($periods[$key]) ? ' · '.$periods[$key] : '' }}</caption>
                    <thead><tr><th scope="col">Period</th>@foreach ($data['series'] as $series)<th scope="col">{{ $series['name'] }}</th>@endforeach</tr></thead>
                    <tbody>
                        @foreach ($data['labels'] as $i => $label)
                            <tr><th scope="row">{{ $label }}</th>@foreach ($data['series'] as $series)<td>{{ $money ? format_currency($series['data'][$i]) : $series['data'][$i] }}</td>@endforeach</tr>
                        @endforeach
                    </tbody>
                </table></div>
            @endforeach
        @endif
    </div>
</section>

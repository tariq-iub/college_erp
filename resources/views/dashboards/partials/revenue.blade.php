@php($change = $revenue['month']['change'])
<x-dashboard.chart-card title="Revenue Statistics" subtitle="Income and expenditure posted to the ledger" money :legend="false"
    :charts="['month' => $revenue['month']['chart'], 'session' => $revenue['session']['chart']]"
    :periods="['month' => 'Current Month', 'session' => 'Current Session']">
    @foreach (['month', 'session'] as $key)
        <dl class="dash-totals" data-dash-panel="{{ $key }}" @if (! $loop->first) hidden @endif>
            @foreach (['income' => ['Total Income', 'teal'], 'expense' => ['Total Expenditure', 'rose'], 'net' => ['Net Balance', 'indigo']] as $field => [$name, $tone])
                <div>
                    <dt><span @class(['dash-key', 'is-line' => $field === 'net', 'dash-tone-'.$tone]) aria-hidden="true"></span>{{ $name }}</dt>
                    <dd><x-dashboard.money :amount="$revenue[$key][$field]" /></dd>
                </div>
            @endforeach
            @if ($key === 'month' && $change !== null)
                <div class="align-self-center"><span class="dash-pill dash-pill--{{ $change >= 0 ? 'good' : 'bad' }}">{{ $change >= 0 ? '+' : '−' }}{{ number_format(abs($change), 1) }}% income vs last month</span></div>
            @endif
        </dl>
    @endforeach
</x-dashboard.chart-card>

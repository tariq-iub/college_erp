@extends('dashboards.workspace', ['heading' => 'Accounts Dashboard'])
@section('panels')
@php($share = ($billed ?? 0) > 0 ? 100 * $collected / $billed : null)
<div class="dash-kpis">
    <x-dashboard.kpi-card label="Today’s Collection" :value="$today ?? null" money icon="cash" tone="teal" />
    <x-dashboard.kpi-card label="Current Month" :value="$month ?? null" money icon="calendar-stats" tone="indigo" :hint="today()->format('F Y')" />
    <x-dashboard.kpi-card label="Total Fee Collected" :value="$sessionCollected ?? null" money icon="checks" tone="teal" :href="$link('challans.index')" :progress="$share"
        :trend="$share !== null ? number_format($share).'% of all billed' : null" trend-tone="good" :hint="$period" />
    <x-dashboard.kpi-card label="Net Receivables" :value="$balance ?? null" money icon="wallet" tone="amber" :href="$link('finance.ledgers.index')" :hint="isset($pendingCount) ? number_format($pendingCount).' unpaid '.Str::plural('challan', $pendingCount) : null" />
    <x-dashboard.kpi-card label="Overdue Challans" :value="$overdue ?? null" money icon="alert-circle" tone="rose" :trend="isset($overdueCount) ? number_format($overdueCount).' overdue' : null" trend-tone="{{ ($overdueCount ?? 0) ? 'bad' : 'good' }}" />
</div>
<div class="row">
    @isset($revenue)<div class="col-xl-8">@include('dashboards.partials.revenue')</div>@endisset
    @isset($groups)
    <div class="col-xl-4">
        @php($status = [['name' => 'Paid', 'color' => 'teal', 'count' => (float) $collected], ['name' => 'Pending', 'color' => 'amber', 'count' => max(0, $pending - $overdue)], ['name' => 'Overdue', 'color' => 'rose', 'count' => (float) $overdue]])
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Challan Status</h2><p>Amounts across all challans</p></div></div>
            <div class="card-body">
                @if ($billed > 0)
                    <div class="dash-donut">
                        <div class="dash-donut-chart">
                            <canvas role="img" aria-label="Challan amounts by status" data-kind="donut" data-currency="{{ setting('currency_symbol', 'PKR') }}" data-currency-side="{{ setting('currency_position', 'left') }}" data-dash-chart="{{ json_encode(['only' => $status]) }}"></canvas>
                            <div><strong>{{ number_format($share) }}%</strong><span>Collected</span></div>
                        </div>
                        <ul class="dash-rows">
                            @foreach ($status as $part)
                                <li><span class="dash-key dash-tone-{{ $part['color'] }}" aria-hidden="true"></span><span>{{ $part['name'] }}</span><strong><x-dashboard.money :amount="$part['count']" /></strong></li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <x-dashboard.empty icon="receipt" title="No Challans Yet" />
                @endif
                <h3 class="dash-subhead">Collection by Fee Head</h3>
                <ul class="dash-bars">
                    @forelse ($heads as [$name, $amount])
                        <li><div><span>{{ $name }}</span><strong><x-dashboard.money :amount="$amount" /></strong></div><div class="dash-meter dash-tone-teal"><span style="width: {{ 100 * $amount / max(1, max(array_column($heads, 1))) }}%"></span></div></li>
                    @empty
                        <li class="dash-quiet">No payments recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
    @endisset
</div>
@isset($followUp)
<div class="mb-4">
    @include('dashboards.partials.table', ['titleText' => 'Priority Pending & Overdue Challans', 'columns' => ['Challan', 'Student', 'CNIC', 'Balance', 'Due Date', 'Print', 'Payment'], 'all' => $link('challans.index'), 'emptyText' => 'No unpaid challans.',
        'rows' => collect($followUp)->map(fn ($r) => [$r[1], $r[2], $r[3], ['money' => $r[4]],
            ($r[5] && $r[5] < today()->toDateString() ? 'Overdue · ' : '').format_date($r[5]), ['Print', $link('challans.print', $r[0]), 'outline-primary'],
            $r[6] && $r[7] && $link('finance.ledgers.challans.payment', [$r[6], $r[0]]) ? ['Mark Paid', $link('finance.ledgers.challans.payment', [$r[6], $r[0]]), 'primary'] : '—'])])
</div>
@endisset
<div class="row">
    @isset($entries)
    <div class="col-xl-8">
        @include('dashboards.partials.table', ['titleText' => 'Recent Ledger Entries', 'columns' => ['Entry', 'Date', 'Narration', 'Debit', 'Credit'], 'all' => $link('finance.ledgers.index'),
            'rows' => collect($entries)->map(fn ($e) => [$e['entry_number'], format_date($e['entry_date']), Str::limit($e['narration'], 40), ['money' => $e['lines_sum_debit'] ?? 0], ['money' => $e['lines_sum_credit'] ?? 0]])])
    </div>
    @endisset
    @isset($groups)
    <div class="col-xl-4">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Collection by Program</h2></div></div>
            <div class="card-body">
                <ul class="dash-bars">
                    @forelse ($groups as [$name, $amount])
                        <li><div><span>{{ $name }}</span><strong><x-dashboard.money :amount="$amount" /></strong></div><div class="dash-meter dash-tone-indigo"><span style="width: {{ 100 * $amount / max(1, $groups[0][1]) }}%"></span></div></li>
                    @empty
                        <li class="dash-quiet">No payments recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
    @endisset
</div>
<div class="row">
    <div class="col-lg-6 col-xl-4"><x-dashboard.calendar-widget :data="$calendar" /></div>
    <div class="col-lg-6 col-xl-4"><x-dashboard.noticeboard-widget :items="$noticeboard" :all="$link('admin.announcements.index')" /></div>
    @isset($settled)
    <div class="col-xl-4">
        <section class="card dash-card">
            <div class="card-header dash-head"><div class="dash-head-text"><h2>Recent Paid Challans</h2></div></div>
            <div class="card-body">
                <ul class="dash-list">
                    @forelse ($settled as $r)
                        <li><div class="dash-grow"><strong>@if ($url = $link('challans.print', $r[0]))<a href="{{ $url }}">{{ $r[1] }}</a>@else{{ $r[1] }}@endif</strong><small>{{ $r[2] }} · {{ format_date($r[5]) }}</small></div><x-dashboard.money :amount="$r[4]" /></li>
                    @empty
                        <li class="dash-quiet">No payments recorded yet.</li>
                    @endforelse
                </ul>
            </div>
        </section>
    </div>
    @endisset
</div>
@endsection

<x-dashboard.chart-card title="Enrollment & Growth Trend" :subtitle="$growth['session']" :chart="$growth['chart']" :empty="$growth['empty'] ? 'No Registrations Yet' : null">
    <dl class="dash-totals">
        <div><dt>Total Registrations</dt><dd>{{ number_format($growth['total']) }}</dd></div>
        <div><dt>Added This Period</dt><dd>{{ number_format($growth['added']) }}</dd></div>
    </dl>
</x-dashboard.chart-card>

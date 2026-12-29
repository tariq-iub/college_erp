@if (isset($seats, $offers))
<section class="card dash-card">
    <div class="card-header dash-head"><div class="dash-head-text"><h2>Program Seat Utilization</h2><p>Active registrations against allowed seats</p></div></div>
    <div class="card-body">
        @if ($offers)
            <ul class="dash-bars">
                @foreach (collect($offers)->sortByDesc(fn ($offer, $id) => $seats[$id] ?? 0)->take(6) as $id => $offer)
                    @php($taken = $seats[$id] ?? 0)
                    <li>
                        <div><span><strong>{{ $offer->program }}</strong><small>{{ $offer->session }}{{ $offer->university ? ' · '.$offer->university : '' }}</small></span><span class="text-nowrap">{{ number_format($taken) }} / {{ $offer->allowed_seats ? number_format($offer->allowed_seats) : 'No Quota' }}</span></div>
                        @if ($offer->allowed_seats)
                            <div class="dash-meter dash-tone-{{ $taken >= $offer->allowed_seats ? 'amber' : 'teal' }}" role="progressbar" aria-label="{{ $offer->program }}, {{ $offer->session }}" aria-valuemin="0" aria-valuemax="{{ $offer->allowed_seats }}" aria-valuenow="{{ $taken }}"><span style="width: {{ min(100, 100 * $taken / $offer->allowed_seats) }}%"></span></div>
                        @endif
                    </li>
                @endforeach
            </ul>
            @if (count($offers) > 6)<p class="dash-quiet mt-3">Showing the 6 fullest of {{ number_format(count($offers)) }} active programs.</p>@endif
        @else
            <x-dashboard.empty icon="school" title="No Active Programs" />
        @endif
    </div>
</section>
@endif

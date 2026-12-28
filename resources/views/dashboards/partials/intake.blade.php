@if(isset($seats,$offers))
<div class="card">
    <div class="card-header"><h2 class="fs-17 mb-0">Enrollment & Seat Utilization</h2></div>
    <div class="card-body row g-3 overflow-auto">
        @forelse($offers as $id=>$offer)
            @php($taken = $seats[$id] ?? 0)
            <div class="col-md-6 col-xxl-4">
                <div class="d-flex justify-content-between gap-3">
                    <strong>{{ $offer->program }}</strong>
                    <span class="text-nowrap">{{ $taken }} / {{ $offer->allowed_seats ?: 'No quota' }}</span>
                </div>
                <div class="small text-secondary mb-2">{{ $offer->session }} · {{ $offer->university }}</div>
                @if($offer->allowed_seats)
                    <div class="progress"><div class="progress-bar {{ $taken >= $offer->allowed_seats ? 'bg-warning' : 'bg-primary' }}" style="width: {{ min(100, 100*$taken/$offer->allowed_seats) }}%"></div></div>
                @endif
            </div>
        @empty
            <p class="text-secondary">No active program offerings.</p>
        @endforelse
    </div>
</div>
@endif

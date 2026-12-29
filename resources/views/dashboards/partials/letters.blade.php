<section class="card dash-card">
    <div class="card-header dash-head">
        <div class="dash-head-text"><h2>{{ $headingText }}</h2></div>
        @if ($url = $link('official-correspondence.index'))<a class="dash-link" href="{{ $url }}">View All</a>@endif
    </div>
    <div class="card-body">
        @if ($items)
            <ul class="dash-list">
                @foreach ($items as $letter)
                    <li>
                        <div class="dash-grow"><strong>{{ $letter['subject'] }}</strong><small>{{ $letter['reference_number'] }} · {{ ucfirst($letter['source_type']) }} · {{ ucfirst($letter['status']) }}</small></div>
                        @foreach (['preview' => 'Preview', 'pdf' => 'Download'] as $key => $label)
                            @if ($url = $link('official-correspondence.'.$key, $letter['id']))<a class="btn btn-sm btn-outline-primary" href="{{ $url }}">{{ $label }}</a>@endif
                        @endforeach
                    </li>
                @endforeach
            </ul>
        @else
            <x-dashboard.empty icon="mail" title="No Correspondence Yet" />
        @endif
    </div>
</section>

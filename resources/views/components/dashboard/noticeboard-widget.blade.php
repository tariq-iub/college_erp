{{-- Notices from announcements and official correspondence. Titles open a preview filled in by dashboard.js. --}}
@props(['items', 'all' => null])
<section {{ $attributes->class(['card', 'dash-card']) }}>
    <div class="card-header dash-head">
        <div class="dash-head-text"><h2>Noticeboard</h2></div>
        @if ($all)<a class="dash-link" href="{{ $all }}">View All</a>@endif
    </div>
    <div class="card-body">
        @forelse ($items as $item)
            @php($tone = ['News' => 'teal', 'Notice' => 'amber', 'Result' => 'rose', 'Circular' => 'slate'][$item['category']] ?? 'indigo')
            <article class="dash-notice dash-tone-{{ $tone }}">
                <time datetime="{{ $item['date'] }}"><strong>{{ \Illuminate\Support\Carbon::parse($item['date'])->format('d') }}</strong>{{ \Illuminate\Support\Carbon::parse($item['date'])->format('M') }}</time>
                <div>
                    <h3>
                        @if ($item['body'] !== null)
                            <button type="button" data-bs-toggle="modal" data-bs-target="#dash-notice" data-title="{{ $item['title'] }}" data-category="{{ $item['category'] }}" data-date="{{ format_date($item['date']) }}" data-body="{{ $item['body'] }}" data-url="{{ $item['url'] }}">{{ $item['title'] }}</button>
                        @elseif ($item['url'])
                            <a href="{{ $item['url'] }}">{{ $item['title'] }}</a>
                        @else
                            {{ $item['title'] }}
                        @endif
                    </h3>
                    <p><span class="dash-tag">{{ $item['category'] }}</span><span>{{ format_date($item['date']) }}</span>@if ($item['new'])<span class="dash-new">New</span>@endif</p>
                </div>
            </article>
        @empty
            <x-dashboard.empty icon="speakerphone" title="No Notices Yet" text="New announcements and circulars appear here." />
        @endforelse
    </div>
</section>
@push('modals')
<div class="modal fade" id="dash-notice" tabindex="-1" aria-labelledby="dash-notice-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header"><h2 class="modal-title fs-17" id="dash-notice-title"></h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
            <div class="modal-body"><p class="small text-secondary" data-notice="meta"></p><div class="dash-notice-body" data-notice="body"></div></div>
            <div class="modal-footer"><a class="btn btn-outline-primary" data-notice="url" href="#">View Full Details</a><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button></div>
        </div>
    </div>
</div>
@endpush

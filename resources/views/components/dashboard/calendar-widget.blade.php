@props(['data'])
@php($types = ['academic' => 'Academic Dates', 'fee' => 'Fee Due', 'exam' => 'Exams', 'leave' => 'Leave'])
<section {{ $attributes->class(['card', 'dash-card']) }} id="dash-calendar">
    <div class="card-header dash-head">
        <div class="dash-head-text"><h2>Calendar</h2></div>
        <x-dashboard.month-nav :data="$data" />
    </div>
    <div class="card-body">
        <div class="dash-heat dash-days" role="group" aria-label="Calendar, {{ $data['month'] }}">
            @foreach (['Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun'] as $name)<span class="dash-weekday" aria-hidden="true">{{ $name }}</span>@endforeach
            @foreach ($data['weeks'] as $week)
                @foreach ($week as $cell)
                    @if ($cell)
                        @php($titles = collect($cell['events'])->pluck('title'))
                        @php($tip = format_date($cell['date']).($titles->isEmpty() ? '' : ' · '.$titles->take(4)->implode(' · ').($titles->count() > 4 ? ' · +'.($titles->count() - 4).' More' : '')))
                        <span @class(['dash-day', 'is-today' => $cell['today'], 'is-off' => $cell['off'], 'has-events' => $cell['events']]) role="img" aria-label="{{ $cell['today'] ? 'Today, ' : '' }}{{ $tip }}" @if ($cell['events']) data-dash-tip="{{ $tip }}" @endif>
                            {{ $cell['day'] }}
                            <span class="dash-dots">@foreach (collect($cell['events'])->pluck('type')->unique()->take(3) as $type)<i class="is-{{ $type }}"></i>@endforeach</span>
                        </span>
                    @else
                        <span aria-hidden="true"></span>
                    @endif
                @endforeach
            @endforeach
        </div>
        @if ($data['types'])
            <ul class="dash-legend dash-legend--heat">
                @foreach ($data['types'] as $type)<li><span class="dash-dot is-{{ $type }}" aria-hidden="true"></span>{{ $types[$type] ?? Str::headline($type) }}</li>@endforeach
            </ul>
        @endif
        <h3 class="dash-subhead">Upcoming Events</h3>
        @forelse ($data['upcoming'] as $event)
            <div class="dash-event"><span class="dash-dot is-{{ $event['type'] }}" aria-hidden="true"></span><span>{{ $event['title'] }}</span><time datetime="{{ $event['date'] }}">{{ $event['date'] === today()->toDateString() ? 'Today' : format_date($event['date']) }}</time></div>
        @empty
            <p class="dash-quiet">Nothing scheduled in the next 60 days.</p>
        @endforelse
    </div>
</section>

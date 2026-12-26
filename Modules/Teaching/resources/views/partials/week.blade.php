{{-- $slots, $details (by class ID), and optionally $link: a callback from class ID to URL --}}
<div class="table-responsive">
    <table class="table erp-directory-table mb-0 align-middle" aria-label="Weekly Timetable">
        <thead><tr><th scope="col">Day</th><th scope="col">Classes</th></tr></thead>
        <tbody>
        @forelse ($slots->sortBy([['weekday', 'asc'], ['starts_at', 'asc']])->groupBy('weekday') as $weekday => $periods)
            <tr>
                <td class="fw-bold">{{ \Modules\Teaching\Models\ClassSlot::DAYS[$weekday] }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($periods as $period)
                            @php($detail = $details[$period->class_id])
                            <div class="border rounded p-2 small">
                                <div class="text-muted">{{ format_time($period->starts_at) }} – {{ format_time($period->ends_at) }}</div>
                                @if (isset($link))<a class="fw-bold" href="{{ $link($period->class_id) }}">{{ $detail->code }}</a>@else<span class="fw-bold">{{ $detail->code }}</span>@endif {{ $detail->title }}
                                <div class="text-muted">{{ $detail->group }}</div>
                                <div class="text-muted">{{ collect([$detail->teacher, $period->room ? 'Room '.$period->room : null])->filter()->join(' · ') }}</div>
                            </div>
                        @endforeach
                    </div>
                </td>
            </tr>
        @empty
            <x-directory-empty columns="2" title="No Periods Scheduled" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </table>
</div>

{{-- Cells are text, [text, link], [text, link, button style], or ['money' => amount]. --}}
<section class="card dash-card">
    <div class="card-header dash-head">
        <div class="dash-head-text"><h2>{{ $titleText }}</h2></div>
        @if (! empty($all))<a class="dash-link" href="{{ $all }}">View All</a>@endif
    </div>
    <div class="table-responsive">
        <table class="table table-hover align-middle text-nowrap mb-0">
            <thead><tr>@foreach ($columns as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse ($rows as $row)
                <tr>
                    @foreach ($row as $cell)
                        <td>
                        @if (is_array($cell) && isset($cell['money']))
                            <x-dashboard.money :amount="$cell['money']" />
                        @elseif (is_array($cell))
                            @if ($cell[1] ?? null)<a class="{{ isset($cell[2]) ? 'btn btn-sm btn-'.$cell[2] : 'fw-semibold' }}" href="{{ $cell[1] }}">{{ $cell[0] }}</a>
                            @else {{ $cell[0] ?? '—' }} @endif
                        @else
                            {{ $cell ?? '—' }}
                        @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <x-directory-empty :columns="count($columns)" :title="$emptyText ?? 'No records to display.'" />
            @endforelse
            </tbody>
        </table>
    </div>
</section>

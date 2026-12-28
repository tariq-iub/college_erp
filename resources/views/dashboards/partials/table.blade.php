<div class="card">
    <div class="card-header"><h2 class="fs-17 mb-0">{{ $titleText }}</h2></div>
    <div class="table-responsive">
        <table class="table table-hover align-middle text-nowrap mb-0">
            <thead><tr>@foreach($columns as $column)<th scope="col">{{ $column }}</th>@endforeach</tr></thead>
            <tbody>
            @forelse($rows as $row)
                <tr>
                    @foreach($row as $cell)
                        <td>
                        @if(is_array($cell))
                            @if($cell[1])<a class="fw-semibold" href="{{ $cell[1] }}">{{ $cell[0] }}</a>
                            @else {{ $cell[0] }} @endif
                        @else
                            {{ $cell ?? '—' }}
                        @endif
                        </td>
                    @endforeach
                </tr>
            @empty
                <x-directory-empty :columns="count($columns)" title="No records to display." />
            @endforelse
            </tbody>
        </table>
    </div>
</div>

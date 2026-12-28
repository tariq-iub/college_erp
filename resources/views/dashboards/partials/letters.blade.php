<div class="card">
    <div class="card-header"><h2 class="fs-17 mb-0">{{ $headingText }}</h2></div>
    <div class="table-responsive"><table class="table table-hover align-middle text-nowrap mb-0">
        <thead><tr><th scope="col">Reference / Date</th><th scope="col">Subject</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse($items as $letter)
            <tr><td>{{ $letter['reference_number'] ?? format_date($letter['letter_date']) }}</td>
                <td class="text-wrap">{{ $letter['subject'] }}</td><td>{{ ucfirst($letter['source_type'] ?? $letter['category']) }}</td>
                <td>{{ ucfirst($letter['status'] ?? 'sent') }}</td>
                <td class="text-end">
                    @foreach(['preview'=>'Preview','pdf'=>'Download'] as $key=>$label)
                        @if($url = $link('official-correspondence.'.$key,$letter['id']))
                            <a class="btn btn-sm btn-outline-primary" href="{{ $url }}">{{ $label }}</a>
                        @endif
                    @endforeach
                </td></tr>
        @empty
            <x-directory-empty :columns="5" title="No correspondence yet." />
        @endforelse
        </tbody>
    </table></div>
</div>

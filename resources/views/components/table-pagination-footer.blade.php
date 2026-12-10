@props(['records', 'recordLabel' => 'record', 'showCount' => false])
<div class="card-footer d-flex flex-wrap align-items-center gap-3">
    @if($showCount)<span class="meta-chip">{{ number_format($records->total()) }} {{ Str::title(Str::plural($recordLabel, $records->total())) }}</span>@endif
    <span class="text-secondary small">
        @if($records->total() > 0 && $records->firstItem() !== null)
            Showing {{ number_format($records->firstItem()) }} to {{ number_format($records->lastItem()) }} of {{ number_format($records->total()) }} Results
        @elseif($records->total() > 0)
            Showing 0 of {{ number_format($records->total()) }} Results
        @else
            Showing 0 of 0 Results
        @endif
    </span>
    <div class="ms-auto">
        @if($records->lastPage() > 1)
            {{ $records->withQueryString()->onEachSide(1)->links('components.pagination-links') }}
        @else
            <nav aria-label="Pagination"><ul class="pagination pagination-sm gap-1 mb-0">
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">Previous</span></li>
                <li class="page-item active" aria-current="page"><span class="page-link">1</span></li>
                <li class="page-item disabled" aria-disabled="true"><span class="page-link">Next</span></li>
            </ul></nav>
        @endif
    </div>
</div>

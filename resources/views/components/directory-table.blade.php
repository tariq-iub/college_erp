@props(['title', 'description' => null, 'records' => null, 'recordLabel' => 'record', 'showTotal' => true])

<div {{ $attributes->class(['card']) }}>
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 {{ $description ? 'mb-1' : '' }}">
                <h2 class="fs-17 mb-0">{{ $title }}</h2>
                @if ($records && $showTotal)
                    <span class="meta-chip">{{ number_format($records->total()) }} {{ Str::plural($recordLabel, $records->total()) }}</span>
                @endif
            </div>
            @if ($description)
                <p class="text-secondary small mb-0">{{ $description }}</p>
            @endif
        </div>

        @isset($tools)<div class="ms-auto">{{ $tools }}</div>@endisset
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table erp-directory-table table-hover mb-0 align-middle" aria-label="{{ $title }}">
                {{ $slot }}
            </table>
        </div>
    </div>

    @if ($records?->hasPages())
        <div class="card-footer d-flex flex-wrap align-items-center gap-3">
            <span class="text-secondary small">
                Showing {{ $records->firstItem() ?? 0 }}–{{ $records->lastItem() ?? 0 }} of {{ $records->total() }}
            </span>
            <div class="ms-auto">{{ $records->onEachSide(1)->links() }}</div>
        </div>
    @endif
</div>

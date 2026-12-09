@props(['title', 'description' => null, 'descriptionClass' => 'text-secondary small', 'records' => null, 'recordLabel' => 'record', 'showTotal' => true, 'countPosition' => 'header'])

<div {{ $attributes->class(['card']) }}>
    <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div>
            <div class="d-flex align-items-center flex-wrap gap-2 {{ $description ? 'mb-1' : '' }}">
                <h2 class="fs-17 mb-0">{{ $title }}</h2>
                @if ($records && $showTotal && $countPosition === 'header')
                    <span class="meta-chip">{{ number_format($records->total()) }} {{ Str::title(Str::plural($recordLabel, $records->total())) }}</span>
                @endif
            </div>
            @if ($description)
                <p class="{{ $descriptionClass }} mb-0">{{ $description }}</p>
            @endif
        </div>

        @if (($records && $showTotal && $countPosition === 'header-right') || isset($tools))
            <div class="ms-auto d-flex flex-wrap align-items-center gap-2">
                @if ($records && $showTotal && $countPosition === 'header-right')
                    <span class="meta-chip">{{ number_format($records->total()) }} {{ Str::title(Str::plural($recordLabel, $records->total())) }}</span>
                @endif
                @isset($tools){{ $tools }}@endisset
            </div>
        @endif
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table erp-directory-table table-hover mb-0 align-middle" aria-label="{{ $title }}">
                {{ $slot }}
            </table>
        </div>
    </div>

    @if ($records)
        <x-table-pagination-footer :records="$records" :record-label="$recordLabel" :show-count="$showTotal && $countPosition === 'footer'" />
    @endif
</div>

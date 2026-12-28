@props([
    'title',
    'subtitle' => null,
    'showDeleted' => false,
])

<div class="page-header">
    <div class="add-item d-flex">
        <div class="page-title">
            <h1 class="fw-bold">{{ $title }}</h1>
            @if ($subtitle)
                <p>{{ $subtitle }}</p>
            @endif
        </div>
    </div>

    <ul @class(['table-top-head', 'd-flex align-self-center ms-auto' => isset($attendanceMenu), 'has-deleted-toggle' => $showDeleted]) aria-label="Page Controls">
        @isset($attendanceMenu)
            @include($attendanceMenu)
        @endisset
        <li>
            <button type="button" @class(['page-control', 'd-inline-flex' => isset($attendanceMenu)]) id="collapse-header" title="Collapse Header" aria-label="Collapse Header">
                <i class="ti ti-chevron-up" aria-hidden="true"></i>
            </button>
        </li>
        @if ($showDeleted)
            @php
                $deletedQuery = request()->except(['show_deleted', 'page']);
                if (! request()->boolean('show_deleted')) $deletedQuery['show_deleted'] = 1;
                $deletedUrl = url()->current() . ($deletedQuery ? '?' . http_build_query($deletedQuery) : '');
            @endphp
            <li>
                <a href="{{ $deletedUrl }}" class="deleted-toggle" role="switch" aria-checked="{{ request()->boolean('show_deleted') ? 'true' : 'false' }}" title="Show Deleted" onkeydown="if (event.key === ' ') { event.preventDefault(); this.click(); }">
                    <i class="ti ti-trash" aria-hidden="true"></i>
                    <span>Show Deleted</span>
                    <span class="deleted-toggle-indicator" aria-hidden="true"><span></span></span>
                </a>
            </li>
        @endif
    </ul>

    @isset($actions)
        <div class="page-btn">
            {{ $actions }}
        </div>
    @endisset
</div>

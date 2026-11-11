@props([
    'title',
    'subtitle' => null,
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

    <ul class="table-top-head" aria-label="Page Controls">
        <li>
            <button type="button" class="page-control" id="collapse-header" title="Collapse Header" aria-label="Collapse Header">
                <i class="ti ti-chevron-up" aria-hidden="true"></i>
            </button>
        </li>
    </ul>

    @isset($actions)
        <div class="page-btn">
            {{ $actions }}
        </div>
    @endisset
</div>

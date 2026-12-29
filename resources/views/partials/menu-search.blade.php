@php
    $menuResults = app(\Modules\IdentityAccess\Services\MenuService::class)->searchableForUser(auth()->user());
@endphp

<div class="modal fade" id="menu-search-modal" tabindex="-1" aria-labelledby="menu-search-title" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-scrollable">
        <div class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title" id="menu-search-title">Search Menus</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="px-3 pt-3">
                <label class="visually-hidden" for="menu-search-input">Filter Menus</label>
                <input class="form-control" id="menu-search-input" type="search" placeholder="Filter by menu or section" autocomplete="off" aria-controls="menu-search-results">
            </div>
            <div class="modal-body">
                <ul id="menu-search-results" class="list-group list-group-flush">
                    @foreach ($menuResults as $result)
                        <li class="list-group-item" data-menu-search-item>
                            <a class="menu-search-link" href="{{ $result['url'] }}">
                                <span class="fw-semibold">{{ $result['name'] }}</span>
                                @if ($result['path'])
                                    <small class="d-block text-secondary">{{ $result['path'] }}</small>
                                @endif
                            </a>
                        </li>
                    @endforeach
                </ul>
                <p id="menu-search-empty" class="text-secondary mb-0" @if($menuResults) hidden @endif role="status">No matching menus.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
    <script src="{{ asset('assets/js/menu-search.js') }}"></script>
@endpush

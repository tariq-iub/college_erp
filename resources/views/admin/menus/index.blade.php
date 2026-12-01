@extends('layouts.app')

@section('title', 'Menus')
@section('page-title', 'Sidebar Menus')

@section('content')
<div class="content">
    <x-page-header title="Sidebar Menus" subtitle="Manage the navigation records that also enforce backend route authorization." :show-deleted="true">
        <x-slot:actions>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                <i class="ti ti-plus me-2" aria-hidden="true"></i>Create Menu
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="alert alert-info d-flex align-items-start" role="note">
        <i class="ti ti-info-circle fs-20 me-2 mt-1" aria-hidden="true"></i>
        <div>
            <strong>Authorization-aware navigation</strong>
            <div class="small">The sidebar is built from these records and filtered through each user's active roles. Route patterns are enforced by middleware.</div>
        </div>
    </div>

    <div class="card">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1"><h2 class="fs-17 mb-0">Menu Hierarchy</h2><span id="menu-result-count" class="meta-chip">{{ number_format($tree->total()) }} {{ Str::plural('menu group', $tree->total()) }}</span></div>
                <p class="text-secondary small mb-0">Items are shown in configured sort order. Nested items inherit their visual placement from their parent.</p>
            </div>
            <form id="menu-search-form" method="GET" action="{{ route('admin.menus.index') }}" role="search">
                @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                <label for="menu-search" class="visually-hidden">Search Menus</label>
                <input id="menu-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search menus" aria-label="Search Menus">
            </form>
        </div>
        <div id="menu-search-results" aria-live="polite">
        <div class="card-body">
            <div class="resource-tree">
                @forelse ($tree as $item)
                    @include('admin.menus.tree-row', ['item' => $item, 'depth' => 0])
                @empty
                    <div class="empty-state">
                        <i class="ti ti-menu-off" aria-hidden="true"></i>
                        @if ($search !== '')
                            <strong class="d-block text-gray-9 mb-1">No Menus Found</strong>
                            Try a different search term.
                        @else
                            <strong class="d-block text-gray-9 mb-1">No Menus Configured</strong>
                            Create the first navigation resource to get started.
                        @endif
                    </div>
                @endforelse
            </div>
        </div>
        @if ($tree->hasPages())
            <div class="card-footer d-flex flex-wrap align-items-center gap-3">
                <span class="text-secondary small">Showing {{ $tree->firstItem() }}–{{ $tree->lastItem() }} of {{ $tree->total() }} menu groups</span>
                <div class="ms-auto">{{ $tree->onEachSide(1)->links() }}</div>
            </div>
        @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    (() => {
        const form = document.getElementById('menu-search-form');
        const input = document.getElementById('menu-search');
        const results = document.getElementById('menu-search-results');
        let timer;
        let pending;

        const search = async () => {
            const url = new URL(form.action);
            const query = input.value.trim();
            if (query) url.searchParams.set('search', query);
            if (form.elements.show_deleted) url.searchParams.set('show_deleted', '1');
            pending = new AbortController();

            try {
                const response = await fetch(url, { signal: pending.signal });
                if (!response.ok) throw new Error('Search failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const updated = page.getElementById('menu-search-results');
                if (!updated) throw new Error('Search results unavailable');
                results.innerHTML = updated.innerHTML;
                document.getElementById('menu-result-count').textContent = page.getElementById('menu-result-count').textContent;
                history.replaceState(null, '', url);
            } catch (error) {
                if (error.name !== 'AbortError') form.submit();
            }
        };

        input.addEventListener('input', () => {
            clearTimeout(timer);
            pending?.abort();
            timer = setTimeout(search, 350);
        });
        form.addEventListener('submit', event => {
            event.preventDefault();
            clearTimeout(timer);
            pending?.abort();
            search();
        });
    })();
</script>
@endpush

@extends('layouts.app')

@section('title', 'Menus')
@section('page-title', 'Sidebar Menus')

@section('content')
<div class="content">
    <x-page-header title="Sidebar Menus" subtitle="Manage the navigation records that also enforce backend route authorization.">
        <x-slot:actions>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                <i class="ti ti-menu-deep me-2" aria-hidden="true"></i>Create Menu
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
                <h2 class="fs-17 mb-1">Menu Hierarchy</h2>
                <p class="text-secondary small mb-0">Items are shown in configured sort order. Nested items inherit their visual placement from their parent.</p>
            </div>
            <form id="menu-search-form" method="GET" action="{{ route('admin.menus.index') }}" role="search">
                <label for="menu-search" class="visually-hidden">Search Menus</label>
                <input id="menu-search" type="search" name="search" value="{{ $search }}" class="form-control" placeholder="Search menus" aria-label="Search Menus">
            </form>
        </div>
        <div class="card-body">
            <div id="menu-search-results" class="resource-tree" aria-live="polite">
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
            pending = new AbortController();

            try {
                const response = await fetch(url, { signal: pending.signal });
                if (!response.ok) throw new Error('Search failed');
                const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                const updated = page.getElementById('menu-search-results');
                if (!updated) throw new Error('Search results unavailable');
                results.innerHTML = updated.innerHTML;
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

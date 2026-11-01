@extends('layouts.app')

@section('title', 'Menus')
@section('page-title', 'Sidebar Menus')

@section('content')
<div class="content">
    <x-page-header title="Sidebar Menus" subtitle="Manage the navigation records that also enforce backend route authorization.">
        <x-slot:actions>
            <a href="{{ route('admin.menus.create') }}" class="btn btn-primary">
                <i class="ti ti-menu-deep me-2" aria-hidden="true"></i>Create menu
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
        <div class="card-header">
            <h2 class="fs-17 mb-1">Menu hierarchy</h2>
            <p class="text-secondary small mb-0">Items are shown in configured sort order. Nested items inherit their visual placement from their parent.</p>
        </div>
        <div class="card-body">
            <div class="resource-tree">
                @forelse ($tree as $item)
                    @include('admin.menus.tree-row', ['item' => $item, 'depth' => 0])
                @empty
                    <div class="empty-state">
                        <i class="ti ti-menu-off" aria-hidden="true"></i>
                        <strong class="d-block text-gray-9 mb-1">No menus configured</strong>
                        Create the first navigation resource to get started.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

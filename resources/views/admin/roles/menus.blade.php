@extends('layouts.app')

@section('title', 'Role Menu Access')
@section('page-title', 'Menu Authorization')

@section('content')
<div class="content">
    <x-page-header
        title="Menu Authorization"
        subtitle="Select the navigation and route resources available to this role.">
        <x-slot:actions>
            <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to role
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ route('admin.roles.menus.update', $role) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <h2 class="fs-17 mb-0">{{ $role->name }}</h2>
                        <code>{{ $role->slug }}</code>
                    </div>
                    <p class="text-secondary small mb-0">Changes take effect through backend route middleware after saving.</p>
                </div>
                <div class="d-flex flex-wrap gap-2">
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="select-all-menus">
                        <i class="ti ti-checks me-1" aria-hidden="true"></i>Select all
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="clear-all-menus">
                        <i class="ti ti-x me-1" aria-hidden="true"></i>Clear all
                    </button>
                </div>
            </div>

            <div class="card-body">
                <div class="resource-tree" id="role-menu-tree">
                    @forelse ($tree as $item)
                        @include('admin.roles.menu-check', [
                            'item' => $item,
                            'role' => $role,
                            'depth' => 0,
                        ])
                    @empty
                        <div class="empty-state">
                            <i class="ti ti-menu-off" aria-hidden="true"></i>
                            No menu resources are available.
                        </div>
                    @endforelse
                </div>
                @error('menus')<div class="text-danger small mt-3">{{ $message }}</div>@enderror
                @error('menus.*')<div class="text-danger small mt-3">{{ $message }}</div>@enderror
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('admin.roles.show', $role) }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save menu access
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@push('js')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const tree = document.getElementById('role-menu-tree');
        const checkboxes = tree ? tree.querySelectorAll('input[name="menus[]"]') : [];

        document.getElementById('select-all-menus')?.addEventListener('click', function () {
            checkboxes.forEach(function (checkbox) { checkbox.checked = true; });
        });

        document.getElementById('clear-all-menus')?.addEventListener('click', function () {
            checkboxes.forEach(function (checkbox) { checkbox.checked = false; });
        });
    });
</script>
@endpush

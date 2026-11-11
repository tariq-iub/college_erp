@extends('layouts.app')

@section('title', $menu->name)
@section('page-title', 'Menu Details')

@section('content')
<div class="content">
    <x-page-header title="Menu Details" subtitle="Review this navigation resource and its route authorization settings.">
        <x-slot:actions>
            <a href="{{ route('admin.menus.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Menus
            </a>
            <a href="{{ route('admin.menus.edit', $menu) }}" class="btn btn-outline-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit menu
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="row g-4">
        <div class="col-xl-8">
            <div class="card h-100">
                <div class="card-body p-4">
                    <div class="detail-hero mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="resource-tree-icon" style="width: 52px; height: 52px;">
                                <i class="bi {{ $menu->icon ?: 'bi-circle' }} fs-22" aria-hidden="true"></i>
                            </span>
                            <div>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <h2 class="fs-22 mb-0">{{ $menu->name }}</h2>
                                    <span @class(['status-badge', 'status-active' => $menu->is_active, 'status-inactive' => ! $menu->is_active])>
                                        {{ $menu->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                    @unless ($menu->is_visible)
                                        <span class="meta-chip">Hidden</span>
                                    @endunless
                                </div>
                                <code>{{ $menu->slug }}</code>
                            </div>
                        </div>
                    </div>

                    <dl class="detail-meta mb-0">
                        <div class="detail-meta-item">
                            <dt>Route name</dt>
                            <dd><code>{{ $menu->route_name ?: 'Visual group only' }}</code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Route pattern</dt>
                            <dd><code>{{ $menu->route_pattern ?: ($menu->route_name ?: 'None') }}</code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Parent menu</dt>
                            <dd>{{ $menu->parent?->name ?? 'Top level' }}</dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Sort order</dt>
                            <dd>{{ $menu->sort_order }}</dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Icon class</dt>
                            <dd><code>{{ $menu->icon ?: 'bi-circle' }}</code></dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Created</dt>
                            <dd>{{ $menu->created_at?->format('d M Y, H:i') ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>
        </div>

        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="fs-17 mb-1">Authorized roles</h2>
                    <p class="text-secondary small mb-0">Roles currently assigned to this resource.</p>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($menu->roles->sortBy('name') as $role)
                            <a href="{{ route('admin.roles.show', $role) }}" class="role-chip">{{ $role->name }}</a>
                        @empty
                            <div class="empty-state w-100 py-4">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                No roles are assigned.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-danger mt-4">
        <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
            <div>
                <h2 class="fs-16 text-danger mb-1">Delete menu</h2>
                <p class="text-secondary mb-0">Menus with child items must be reorganized before they can be deleted.</p>
            </div>
            <form method="POST" action="{{ route('admin.menus.destroy', $menu) }}" onsubmit="return confirm('Delete this menu resource?');">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">
                    <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete menu
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

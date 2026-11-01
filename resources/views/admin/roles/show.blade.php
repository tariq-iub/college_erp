@extends('layouts.app')

@section('title', $role->name)
@section('page-title', 'Role Details')

@section('content')
<div class="content">
    <x-page-header title="Role Details" subtitle="Review membership and the navigation resources authorized by this role.">
        <x-slot:actions>
            <a href="{{ route('admin.roles.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Roles
            </a>
            <a href="{{ route('admin.roles.edit', $role) }}" class="btn btn-outline-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit
            </a>
            <a href="{{ route('admin.roles.menus.edit', $role) }}" class="btn btn-primary">
                <i class="ti ti-lock-access me-2" aria-hidden="true"></i>Assign menus
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card mb-4">
        <div class="card-body p-4">
            <div class="detail-hero">
                <div class="d-flex align-items-start gap-3">
                    <span class="resource-tree-icon" style="width: 52px; height: 52px;">
                        <i class="ti ti-user-shield fs-24" aria-hidden="true"></i>
                    </span>
                    <div>
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            <h2 class="fs-22 mb-0">{{ $role->name }}</h2>
                            <span @class(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active])>
                                {{ $role->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        <code>{{ $role->slug }}</code>
                        <p class="text-secondary mt-3 mb-0">{{ $role->description ?: 'No description provided for this role.' }}</p>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <span class="meta-chip"><i class="ti ti-users" aria-hidden="true"></i>{{ $role->users->count() }} users</span>
                    <span class="meta-chip"><i class="ti ti-menu-2" aria-hidden="true"></i>{{ $role->menus->count() }} menus</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-5">
            <div class="card h-100">
                <div class="card-header">
                    <h2 class="fs-17 mb-1">Assigned users</h2>
                    <p class="text-secondary small mb-0">Users currently carrying this role.</p>
                </div>
                <div class="card-body p-0">
                    <div class="list-group list-group-flush">
                        @forelse ($role->users as $user)
                            <a href="{{ route('admin.users.show', $user) }}" class="list-group-item list-group-item-action d-flex align-items-center gap-3 px-4 py-3">
                                <img src="{{ asset('assets/img/user.jpg') }}" class="table-avatar" alt="">
                                <span class="min-w-0">
                                    <strong class="d-block text-truncate">{{ $user->name }}</strong>
                                    <small class="text-secondary d-block text-truncate">{{ $user->email }}</small>
                                </span>
                                <span @class(['status-badge', 'status-active' => $user->is_active, 'status-inactive' => ! $user->is_active, 'ms-auto'])>
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </a>
                        @empty
                            <div class="empty-state">
                                <i class="ti ti-user-off" aria-hidden="true"></i>
                                No users are assigned to this role.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-7">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h2 class="fs-17 mb-1">Authorized menus</h2>
                        <p class="text-secondary small mb-0">Menu records also protect their matching backend routes.</p>
                    </div>
                    <a href="{{ route('admin.roles.menus.edit', $role) }}" class="btn btn-sm btn-outline-primary">Manage</a>
                </div>
                <div class="card-body">
                    <div class="d-flex flex-wrap gap-2">
                        @forelse ($role->menus->sortBy('name') as $menu)
                            <span class="role-chip">
                                <i class="bi {{ $menu->icon ?: 'bi-circle' }}" aria-hidden="true"></i>{{ $menu->name }}
                            </span>
                        @empty
                            <div class="empty-state w-100">
                                <i class="ti ti-menu-off" aria-hidden="true"></i>
                                No menu resources are assigned to this role.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if ($role->slug !== config('rbac.super_admin_slug'))
        <div class="card border-danger mt-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h2 class="fs-16 text-danger mb-1">Delete role</h2>
                    <p class="text-secondary mb-0">Deleting this role removes its user and menu associations.</p>
                </div>
                <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete role
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

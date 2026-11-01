@extends('layouts.app')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
<div class="content">
    <x-page-header title="Roles" subtitle="Manage role definitions and their menu authorization coverage.">
        <x-slot:actions>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="ti ti-shield-plus me-2" aria-hidden="true"></i>Create role
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <div>
                <h2 class="fs-17 mb-1">Role directory</h2>
                <p class="text-secondary small mb-0">Roles combine users with authorized navigation resources.</p>
            </div>
            <span class="meta-chip">{{ number_format($roles->total()) }} {{ Str::plural('role', $roles->total()) }}</span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Users</th>
                        <th scope="col" class="text-center">Menus</th>
                        <th scope="col">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($roles as $role)
                        <tr>
                            <td>
                                <a href="{{ route('admin.roles.show', $role) }}" class="fw-semibold text-gray-9 d-block">{{ $role->name }}</a>
                                <code>{{ $role->slug }}</code>
                                @if ($role->description)
                                    <div class="text-secondary small mt-1 text-truncate" style="max-width: 360px;">{{ $role->description }}</div>
                                @endif
                            </td>
                            <td>
                                <span @class(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active])>
                                    <i @class(['ti', 'ti-circle-check' => $role->is_active, 'ti-circle-x' => ! $role->is_active]) aria-hidden="true"></i>
                                    {{ $role->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="text-center"><span class="meta-chip">{{ $role->users_count }}</span></td>
                            <td class="text-center"><span class="meta-chip">{{ $role->menus_count }}</span></td>
                            <td>
                                <span class="d-block">{{ $role->created_at?->format('d M Y') ?? '—' }}</span>
                                <span class="text-secondary small">{{ $role->created_at?->diffForHumans() }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.roles.show', $role) }}" class="action-btn" title="View role" aria-label="View {{ $role->name }}">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.menus.edit', $role) }}" class="action-btn" title="Assign menus" aria-label="Assign menus to {{ $role->name }}">
                                        <i class="ti ti-lock-access" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="action-btn" title="Edit role" aria-label="Edit {{ $role->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    @if ($role->slug !== config('rbac.super_admin_slug'))
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-danger" title="Delete role" aria-label="Delete {{ $role->name }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="empty-state">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No roles found</strong>
                                Create a role to start assigning access.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($roles->hasPages())
            <div class="card-footer d-flex flex-wrap align-items-center gap-3">
                <span class="text-secondary small">
                    Showing {{ $roles->firstItem() ?? 0 }}–{{ $roles->lastItem() ?? 0 }} of {{ $roles->total() }}
                </span>
                <div class="ms-auto">{{ $roles->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection

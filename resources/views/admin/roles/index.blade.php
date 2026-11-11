@extends('layouts.app')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
<div class="content">
    <x-page-header title="Roles" subtitle="Manage role definitions and their menu authorization coverage.">
        <x-slot:actions>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="ti ti-shield-plus me-2" aria-hidden="true"></i>Create Role
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <x-directory-table title="Role Directory" description="Roles combine users with authorized navigation resources." :records="$roles" record-label="role">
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
                                <x-status-badge :active="$role->is_active" />
                            </td>
                            <td class="text-center"><span class="meta-chip">{{ $role->users_count }}</span></td>
                            <td class="text-center"><span class="meta-chip">{{ $role->menus_count }}</span></td>
                            <td>
                                <span class="d-block">{{ $role->created_at?->format('d M Y') ?? '—' }}</span>
                                <span class="text-secondary small">{{ $role->created_at?->diffForHumans() }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.roles.show', $role) }}" class="action-btn" title="View Role" aria-label="View {{ $role->name }}">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.menus.edit', $role) }}" class="action-btn" title="Assign Menus" aria-label="Assign menus to {{ $role->name }}">
                                        <i class="ti ti-lock-access" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.roles.edit', $role) }}" class="action-btn" title="Edit Role" aria-label="Edit {{ $role->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    @if ($role->slug !== config('rbac.super_admin_slug'))
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" onsubmit="return confirm('Delete this role?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-danger" title="Delete Role" aria-label="Delete {{ $role->name }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
            <x-directory-empty columns="6" title="No Roles Found" icon="ti-shield-off">Create a role to start assigning access.</x-directory-empty>
        @endforelse
                    </tbody>
    </x-directory-table>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Roles')
@section('page-title', 'Roles')

@section('content')
<div class="content">
    <x-page-header title="Roles" subtitle="Manage role definitions and their menu authorization coverage." :show-deleted="true">
        <x-slot:actions>
            <a href="{{ route('admin.roles.create') }}" class="btn btn-primary">
                <i class="ti ti-shield-plus me-2" aria-hidden="true"></i>Create Role
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <x-directory-table title="Role Directory" description="Roles combine users with authorized navigation resources." :records="$roles" record-label="role">
        <x-slot:tools><x-directory-search :action="route('admin.roles.index')" placeholder="Search roles" /></x-slot:tools>
        <thead>
                    <tr>
                        <th scope="col">Role</th>
                        <th scope="col">Status</th>
                        <th scope="col" class="text-center">Users</th>
                        <th scope="col" class="text-center">Menus</th>
                        <th scope="col" class="text-end">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($roles as $role)
                        <tr @class(['table-light' => $role->trashed()])>
                            <td>
                                @if($role->trashed())<span class="fw-semibold text-gray-9 d-block">{{ $role->name }}</span>@else<a href="{{ route('admin.roles.show', $role) }}" class="fw-semibold text-gray-9 d-block">{{ $role->name }}</a>@endif
                                <code>{{ $role->slug }}</code>
                                @if ($role->description)
                                    <div class="text-secondary small mt-1 text-truncate" style="max-width: 360px;">{{ $role->description }}</div>
                                @endif
                            </td>
                            <td>
                                @if($role->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$role->is_active" /> @endif
                            </td>
                            <td class="text-center"><span class="meta-chip">{{ $role->users_count }}</span></td>
                            <td class="text-center"><span class="meta-chip">{{ $role->menus_count }}</span></td>
                            <td class="text-end text-nowrap">
                                <span class="d-block">{{ $role->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span>
                                <span class="text-secondary small">{{ $role->created_at?->diffForHumans() }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($role->trashed())<form method="POST" action="{{ route('admin.roles.restore', $role->id) }}" data-confirm-restore="Restore this role?">@csrf<button type="submit" class="action-btn action-success" title="Restore Role" aria-label="Restore {{ $role->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else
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
                                        <form method="POST" action="{{ route('admin.roles.destroy', $role) }}" data-confirm-delete="Delete this role?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-danger" title="Delete Role" aria-label="Delete {{ $role->name }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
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

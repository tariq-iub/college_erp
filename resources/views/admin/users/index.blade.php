@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
<div class="content">
    <x-page-header title="Users" subtitle="Manage user accounts, access status, and assigned roles." :show-deleted="true">
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create User
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <x-directory-table title="User Directory" :records="$users" record-label="user">
        <x-slot:tools>
            <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" role="search">
                @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                @if (request()->filled('q'))
                    <a href="{{ route('admin.users.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Clear</a>
                @endif
                <div class="position-relative flex-grow-1" style="max-width: 420px;">
                    <label for="user-search" class="visually-hidden">Search users</label>
                    <input id="user-search"
                           type="search"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control"
                           placeholder="Search by name or email">
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="ti ti-search me-2" aria-hidden="true"></i>Search
                </button>
            </form>
        </x-slot:tools>
        <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Status</th>
                        <th scope="col">Roles</th>
                        <th scope="col" class="text-end">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr @class(['table-light' => $user->trashed()])>
                            <td>
                                <div class="table-user">
                                    <img src="{{ asset('assets/img/user.jpg') }}" class="table-avatar" alt="">
                                    <div class="min-w-0">
                                        @if($user->trashed())<span class="fw-semibold text-gray-9 d-block">{{ $user->name }}</span>@else<a href="{{ route('admin.users.show', $user) }}" class="fw-semibold text-gray-9 d-block text-truncate">
                                            {{ $user->name }}
                                        </a>@endif
                                        <span class="text-secondary small d-block text-truncate">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                @if($user->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$user->is_active" /> @endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-1">
                                    @forelse ($user->roles as $role)
                                        <span class="role-chip">{{ $role->name }}</span>
                                    @empty
                                        <span class="text-secondary small">No roles assigned</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="text-end text-nowrap">
                                <span class="d-block">{{ $user->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span>
                                <span class="text-secondary small">{{ $user->created_at?->diffForHumans() }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    @if($user->trashed())<form method="POST" action="{{ route('admin.users.restore', $user->id) }}" data-confirm-restore="Restore this user?">@csrf<button type="submit" class="action-btn action-success" title="Restore User" aria-label="Restore {{ $user->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else
                                    <a href="{{ route('admin.users.show', $user) }}" class="action-btn" title="View User" aria-label="View {{ $user->name }}">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="action-btn" title="Edit User" aria-label="Edit {{ $user->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.users.roles.edit', $user) }}" class="action-btn" title="Manage Roles" aria-label="Manage Roles for {{ $user->name }}">
                                        <i class="ti ti-shield-cog" aria-hidden="true"></i>
                                    </a>
                                    @canImpersonate()
                                        @canBeImpersonated($user)
                                            <a href="{{ route('impersonate', $user->id) }}" class="action-btn text-warning" title="Impersonate" aria-label="Impersonate {{ $user->name }}"><i class="ti ti-lock-open" aria-hidden="true"></i></a>
                                        @endCanBeImpersonated
                                    @endCanImpersonate
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm-delete="Delete this user account?">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-danger" title="Delete User" aria-label="Delete {{ $user->name }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
            <x-directory-empty columns="5" title="No Users Found" icon="ti-users-off">Try a different search or create a new account.</x-directory-empty>
        @endforelse
                    </tbody>
    </x-directory-table>
</div>
@endsection

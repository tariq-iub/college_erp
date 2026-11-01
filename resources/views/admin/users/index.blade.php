@extends('layouts.app')

@section('title', 'Users')
@section('page-title', 'Users')

@section('content')
<div class="content">
    <x-page-header title="Users" subtitle="Manage user accounts, access status, and assigned roles.">
        <x-slot:actions>
            <a href="{{ route('admin.users.create') }}" class="btn btn-primary">
                <i class="ti ti-user-plus me-2" aria-hidden="true"></i>Create user
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card">
        <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="d-flex flex-wrap align-items-center gap-2 flex-grow-1" role="search">
                <div class="position-relative flex-grow-1" style="max-width: 420px;">
                    <label for="user-search" class="visually-hidden">Search users</label>
                    <i class="ti ti-search position-absolute top-50 translate-middle-y ms-3 text-secondary" aria-hidden="true"></i>
                    <input id="user-search"
                           type="search"
                           name="q"
                           value="{{ request('q') }}"
                           class="form-control ps-5"
                           placeholder="Search by name or email">
                </div>
                <button type="submit" class="btn btn-secondary">
                    <i class="ti ti-search me-2" aria-hidden="true"></i>Search
                </button>
                @if (request()->filled('q'))
                    <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">Clear</a>
                @endif
            </form>
            <span class="text-secondary small">
                {{ number_format($users->total()) }} {{ Str::plural('user', $users->total()) }}
            </span>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                    <tr>
                        <th scope="col">User</th>
                        <th scope="col">Status</th>
                        <th scope="col">Roles</th>
                        <th scope="col">Created</th>
                        <th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($users as $user)
                        <tr>
                            <td>
                                <div class="table-user">
                                    <img src="{{ asset('assets/img/user.jpg') }}" class="table-avatar" alt="">
                                    <div class="min-w-0">
                                        <a href="{{ route('admin.users.show', $user) }}" class="fw-semibold text-gray-9 d-block text-truncate">
                                            {{ $user->name }}
                                        </a>
                                        <span class="text-secondary small d-block text-truncate">{{ $user->email }}</span>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span @class(['status-badge', 'status-active' => $user->is_active, 'status-inactive' => ! $user->is_active])>
                                    <i @class(['ti', 'ti-circle-check' => $user->is_active, 'ti-circle-x' => ! $user->is_active]) aria-hidden="true"></i>
                                    {{ $user->is_active ? 'Active' : 'Inactive' }}
                                </span>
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
                            <td>
                                <span class="d-block">{{ $user->created_at?->format('d M Y') ?? '—' }}</span>
                                <span class="text-secondary small">{{ $user->created_at?->diffForHumans() }}</span>
                            </td>
                            <td>
                                <div class="action-group">
                                    <a href="{{ route('admin.users.show', $user) }}" class="action-btn" title="View user" aria-label="View {{ $user->name }}">
                                        <i class="ti ti-eye" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.users.edit', $user) }}" class="action-btn" title="Edit user" aria-label="Edit {{ $user->name }}">
                                        <i class="ti ti-edit" aria-hidden="true"></i>
                                    </a>
                                    <a href="{{ route('admin.users.roles.edit', $user) }}" class="action-btn" title="Manage roles" aria-label="Manage roles for {{ $user->name }}">
                                        <i class="ti ti-shield-cog" aria-hidden="true"></i>
                                    </a>
                                    @if (auth()->id() !== $user->id)
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user account?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="action-btn action-danger" title="Delete user" aria-label="Delete {{ $user->name }}">
                                                <i class="ti ti-trash" aria-hidden="true"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="empty-state">
                                <i class="ti ti-users-off" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No users found</strong>
                                <span>Try a different search or create a new account.</span>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if ($users->hasPages())
            <div class="card-footer d-flex flex-wrap align-items-center gap-3">
                <span class="text-secondary small">
                    Showing {{ $users->firstItem() ?? 0 }}–{{ $users->lastItem() ?? 0 }} of {{ $users->total() }}
                </span>
                <div class="ms-auto">{{ $users->onEachSide(1)->links() }}</div>
            </div>
        @endif
    </div>
</div>
@endsection

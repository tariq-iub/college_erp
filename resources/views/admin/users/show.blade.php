@extends('layouts.app')

@section('title', $user->name)
@section('page-title', 'User Profile')

@section('content')
<div class="content">
    <x-page-header title="User Profile" subtitle="Review account status, identity, and access assignments.">
        <x-slot:actions>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Users
            </a>
            <a href="{{ route('admin.users.edit', $user) }}" class="btn btn-outline-primary">
                <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit
            </a>
            <a href="{{ route('admin.users.roles.edit', $user) }}" class="btn btn-primary">
                <i class="ti ti-shield-cog me-2" aria-hidden="true"></i>Manage roles
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="row g-4">
        <div class="col-xl-4">
            <div class="card h-100">
                <div class="card-body text-center p-4">
                    <img src="{{ asset('assets/img/user.jpg') }}" class="profile-avatar mb-3" alt="">
                    <h2 class="fs-21 mb-1">{{ $user->name }}</h2>
                    <p class="text-secondary mb-3 text-break">{{ $user->email }}</p>
                    <span @class(['status-badge', 'status-active' => $user->is_active, 'status-inactive' => ! $user->is_active])>
                        <i @class(['ti', 'ti-circle-check' => $user->is_active, 'ti-circle-x' => ! $user->is_active]) aria-hidden="true"></i>
                        {{ $user->is_active ? 'Active account' : 'Inactive account' }}
                    </span>

                    <hr class="my-4">

                    <div class="d-grid gap-2 text-start">
                    @if (auth()->user()->canAccessRoute('admin.activity-logs.index'))
                        <a href="{{ route('admin.activity-logs.index', ['user_id' => $user->id]) }}" class="btn btn-outline-secondary">
                            <i class="ti ti-activity me-2" aria-hidden="true"></i>View user activity
                        </a>
                    @endif
                        <a href="{{ route('admin.users.roles.edit', $user) }}" class="btn btn-outline-secondary">
                            <i class="ti ti-user-shield me-2" aria-hidden="true"></i>Update role access
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-8">
            <div class="card mb-4">
                <div class="card-header">
                    <h2 class="fs-17 mb-0">Account information</h2>
                </div>
                <div class="card-body">
                    <dl class="detail-meta mb-0">
                        <div class="detail-meta-item">
                            <dt>Email</dt>
                            <dd>{{ $user->email }}</dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Email verification</dt>
                            <dd>{{ $user->email_verified_at ? $user->email_verified_at->format('d M Y, H:i') : 'Not verified' }}</dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Created</dt>
                            <dd>{{ $user->created_at?->format('d M Y, H:i') ?? '—' }}</dd>
                        </div>
                        <div class="detail-meta-item">
                            <dt>Last updated</dt>
                            <dd>{{ $user->updated_at?->format('d M Y, H:i') ?? '—' }}</dd>
                        </div>
                    </dl>
                </div>
            </div>

            <div class="card">
                <div class="card-header d-flex align-items-center justify-content-between gap-3">
                    <div>
                        <h2 class="fs-17 mb-1">Assigned roles</h2>
                        <p class="text-secondary small mb-0">Effective navigation access is calculated from active roles.</p>
                    </div>
                    <span class="meta-chip">{{ $user->roles->count() }} {{ Str::plural('role', $user->roles->count()) }}</span>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        @forelse ($user->roles as $role)
                            <div class="col-md-6">
                                <div class="detail-meta-item h-100">
                                    <div class="d-flex align-items-start justify-content-between gap-2">
                                        <div>
                                            <h3 class="fs-15 mb-1">{{ $role->name }}</h3>
                                            <code>{{ $role->slug }}</code>
                                        </div>
                                        <span @class(['status-badge', 'status-active' => $role->is_active, 'status-inactive' => ! $role->is_active])>
                                            {{ $role->is_active ? 'Active' : 'Inactive' }}
                                        </span>
                                    </div>
                                    <p class="text-secondary small mt-3 mb-0">{{ $role->description ?: 'No role description provided.' }}</p>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 empty-state">
                                <i class="ti ti-shield-off" aria-hidden="true"></i>
                                <strong class="d-block text-gray-9 mb-1">No roles assigned</strong>
                                This user currently has no role-based menu access.
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if (auth()->id() !== $user->id)
        <div class="card border-danger mt-4">
            <div class="card-body d-flex flex-column flex-md-row align-items-md-center justify-content-between gap-3">
                <div>
                    <h2 class="fs-16 text-danger mb-1">Delete account</h2>
                    <p class="text-secondary mb-0">This removes the account and revokes its access.</p>
                </div>
                <form method="POST" action="{{ route('admin.users.destroy', $user) }}" onsubmit="return confirm('Delete this user account?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="ti ti-trash me-2" aria-hidden="true"></i>Delete user
                    </button>
                </form>
            </div>
        </div>
    @endif
</div>
@endsection

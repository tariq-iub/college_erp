@extends('layouts.app')

@section('title', 'Assign User Roles')
@section('page-title', 'Assign Roles')

@section('content')
<div class="content">
    <x-page-header
        title="Assign Roles"
        subtitle="Choose the active roles that determine this user's authorized menus and routes.">
        <x-slot:actions>
            <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to User
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ route('admin.users.roles.update', $user) }}">
        @csrf
        @method('PUT')

        <div class="card">
            <div class="card-header d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div class="table-user">
                    <img src="{{ asset('assets/img/user.jpg') }}" class="table-avatar" alt="">
                    <div>
                        <h2 class="fs-16 mb-1">{{ $user->name }}</h2>
                        <span class="text-secondary small">{{ $user->email }}</span>
                    </div>
                </div>
                <span class="meta-chip">{{ $roles->count() }} Active {{ Str::title(Str::plural('role', $roles->count())) }}</span>
            </div>

            <div class="card-body">
                <div class="row g-3">
                    @forelse ($roles as $role)
                        <div class="col-md-6">
                            <label class="menu-check-row d-block h-100 m-0" for="role-{{ $role->id }}">
                                <span class="form-check d-flex align-items-start gap-3 mb-0">
                                    <input id="role-{{ $role->id }}"
                                           class="form-check-input ms-0 flex-shrink-0"
                                           type="checkbox"
                                           name="roles[]"
                                           value="{{ $role->id }}"
                                           @checked(in_array($role->id, old('roles', $user->roles->pluck('id')->all())))>
                                    <span class="form-check-label">
                                        <strong class="d-block text-gray-9 mb-1">{{ $role->name }}</strong>
                                        <code class="d-block mb-2">{{ $role->slug }}</code>
                                        <small class="text-secondary">{{ $role->description ?: 'No description provided.' }}</small>
                                    </span>
                                </span>
                            </label>
                        </div>
                    @empty
                        <div class="col-12 empty-state">
                            <i class="ti ti-shield-off" aria-hidden="true"></i>
                            No active roles are available to assign.
                        </div>
                    @endforelse
                </div>
                @error('roles')<div class="text-danger small mt-3">{{ $message }}</div>@enderror
                @error('roles.*')<div class="text-danger small mt-3">{{ $message }}</div>@enderror
            </div>

            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('admin.users.show', $user) }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Role Access
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

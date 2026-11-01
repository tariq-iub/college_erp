@extends('layouts.app')

@php
    $editing = $user->exists;
    $selectedRoles = old('roles', $editing ? $user->roles->pluck('id')->all() : []);
@endphp

@section('title', $editing ? 'Edit User' : 'New User')
@section('page-title', $editing ? 'Edit User' : 'New User')

@section('content')
<div class="content">
    <x-page-header
        :title="$editing ? 'Edit User' : 'Create User'"
        :subtitle="$editing ? 'Update account details, status, and role membership.' : 'Add a secure account and assign its initial access roles.'">
        <x-slot:actions>
            <a href="{{ $editing ? route('admin.users.show', $user) : route('admin.users.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ $editing ? route('admin.users.update', $user) : route('admin.users.store') }}" novalidate>
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="row g-4">
            <div class="col-xl-8">
                <div class="card h-100">
                    <div class="card-header">
                        <h2 class="fs-17 mb-1">Account details</h2>
                        <p class="text-secondary mb-0 small">Identity and sign-in information for this user.</p>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Full name <span class="text-danger" aria-hidden="true">*</span></label>
                                <input id="name"
                                       name="name"
                                       type="text"
                                       class="form-control @error('name') is-invalid @enderror"
                                       value="{{ old('name', $user->name) }}"
                                       autocomplete="name"
                                       required>
                                @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="email" class="form-label">Email address <span class="text-danger" aria-hidden="true">*</span></label>
                                <input id="email"
                                       name="email"
                                       type="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $user->email) }}"
                                       autocomplete="email"
                                       required>
                                @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password" class="form-label">
                                    Password @if ($editing)<span class="text-secondary fw-normal">(optional)</span>@else<span class="text-danger" aria-hidden="true">*</span>@endif
                                </label>
                                <input id="password"
                                       name="password"
                                       type="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       autocomplete="new-password"
                                       @required(! $editing)>
                                <div class="form-text">Use at least 12 characters. {{ $editing ? 'Leave blank to keep the current password.' : '' }}</div>
                                @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>

                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">
                                    Confirm password @if (! $editing)<span class="text-danger" aria-hidden="true">*</span>@endif
                                </label>
                                <input id="password_confirmation"
                                       name="password_confirmation"
                                       type="password"
                                       class="form-control"
                                       autocomplete="new-password"
                                       @required(! $editing)>
                            </div>

                            <div class="col-md-6">
                                <label for="is_active" class="form-label">Account status <span class="text-danger" aria-hidden="true">*</span></label>
                                <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                                    <option value="1" @selected((string) old('is_active', $user->is_active ?? true) === '1')>Active — can sign in</option>
                                    <option value="0" @selected((string) old('is_active', $user->is_active ?? true) === '0')>Inactive — access blocked</option>
                                </select>
                                @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-4">
                <div class="card h-100">
                    <div class="card-header">
                        <h2 class="fs-17 mb-1">Role assignment</h2>
                        <p class="text-secondary mb-0 small">Roles determine available menus and routes.</p>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            @forelse ($roles as $role)
                                <label class="menu-check-row m-0" for="role-{{ $role->id }}">
                                    <span class="form-check d-flex align-items-start gap-2 mb-0">
                                        <input id="role-{{ $role->id }}"
                                               class="form-check-input ms-0 flex-shrink-0"
                                               type="checkbox"
                                               name="roles[]"
                                               value="{{ $role->id }}"
                                               @checked(in_array($role->id, $selectedRoles))>
                                        <span class="form-check-label">
                                            <strong class="d-block text-gray-9">{{ $role->name }}</strong>
                                            <small class="text-secondary">{{ $role->description ?: 'No description provided.' }}</small>
                                        </span>
                                    </span>
                                </label>
                            @empty
                                <div class="empty-state py-4">
                                    <i class="ti ti-shield-off" aria-hidden="true"></i>
                                    No active roles are available.
                                </div>
                            @endforelse
                        </div>
                        @error('roles')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                        @error('roles.*')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
        </div>

        <div class="d-flex flex-wrap justify-content-end gap-2 mt-4">
            <a href="{{ $editing ? route('admin.users.show', $user) : route('admin.users.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary">
                <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>{{ $editing ? 'Save changes' : 'Create user' }}
            </button>
        </div>
    </form>
</div>
@endsection

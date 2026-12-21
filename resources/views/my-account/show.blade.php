@extends('layouts.app')

@section('title', 'My Account')
@section('page-title', 'My Account')

@section('content')
<div class="content">
    <x-page-header title="My Account" subtitle="Manage your personal account information and password." />
    @include('partials.alerts')

    <div class="row g-4">
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h2 class="fs-17 mb-0">Profile</h2></div>
                <div class="card-body text-center">
                    <div class="d-inline-block position-relative mb-3">
                        <img src="{{ $user->avatarUrl() }}" alt="Profile picture of {{ $user->name }}" class="rounded-circle border object-fit-cover" width="112" height="112">
                        <button type="button" class="btn btn-sm btn-primary position-absolute bottom-0 end-0" data-bs-toggle="modal" data-bs-target="#avatar-modal" aria-label="Edit Profile Picture" title="Edit Profile Picture"><i class="ti ti-pencil" aria-hidden="true"></i></button>
                    </div>
                    <h3 class="fs-18 mb-1">{{ $user->name }}</h3>
                    <p class="text-secondary text-break mb-3">{{ $user->email }}</p>
                    <x-status-badge :active="$user->is_active" />
                    @if (! $user->hasRole('student') && Route::has('admin.activity-logs.index') && $user->canAccessRoute('admin.activity-logs.index'))
                        <div class="mt-3"><a class="btn btn-outline-primary btn-sm" href="{{ route('admin.activity-logs.index', ['user_id' => $user->id]) }}"><i class="ti ti-history me-1" aria-hidden="true"></i>View User Activities</a></div>
                    @endif
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <form class="card mb-4" method="POST" action="{{ route('my-account.profile') }}">
                @csrf @method('PUT')
                <div class="card-header"><h2 class="fs-17 mb-0">Account Information</h2></div>
                <div class="card-body"><div class="row g-3">
                    <div class="col-md-6"><label for="account-name" class="form-label">Full Name <span class="text-danger">*</span></label><input id="account-name" name="name" class="form-control @if($errors->profile->has('name')) is-invalid @endif" value="{{ old('name', $user->name) }}" required maxlength="255" autocomplete="name">@if($errors->profile->has('name'))<div class="invalid-feedback">{{ $errors->profile->first('name') }}</div>@endif</div>
                    <div class="col-md-6"><label for="account-email" class="form-label">Email Address</label><input id="account-email" type="email" class="form-control" value="{{ $user->email }}" readonly><div class="form-text">Contact an administrator to change your email address.</div></div>
                    <div class="col-md-6"><span class="form-label d-block">Roles</span><span>{{ $user->roles->pluck('name')->join(', ') ?: '—' }}</span></div>
                    <div class="col-md-6"><span class="form-label d-block">Member Since</span><span>{{ $user->created_at?->format(setting('date_format', 'd-m-Y')) ?? '—' }}</span></div>
                </div></div>
                <div class="card-footer"><button type="submit" class="btn btn-primary">Save Changes</button></div>
            </form>
            <form class="card" method="POST" action="{{ route('my-account.password') }}">
                @csrf @method('PUT')
                <div class="card-header"><h2 class="fs-17 mb-0">Change Password</h2></div>
                <div class="card-body"><div class="row g-3">
                    @foreach (['current_password' => ['Current Password', 'current-password'], 'password' => ['New Password', 'new-password'], 'password_confirmation' => ['Confirm New Password', 'new-password']] as $field => [$label, $autocomplete])
                        <div class="col-md-12"><label class="form-label" for="{{ $field }}">{{ $label }} <span class="text-danger">*</span></label><input type="password" id="{{ $field }}" name="{{ $field }}" class="form-control @if($errors->password->has($field)) is-invalid @endif" autocomplete="{{ $autocomplete }}" required>@if($errors->password->has($field))<div class="invalid-feedback">{{ $errors->password->first($field) }}</div>@endif</div>
                    @endforeach
                </div></div>
                <div class="card-footer"><button type="submit" class="btn btn-primary">Update Password</button></div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="avatar-modal" tabindex="-1" aria-labelledby="avatar-modal-title" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered"><form class="modal-content" method="POST" enctype="multipart/form-data" action="{{ route('my-account.avatar') }}">
        @csrf @method('PUT')
        <div class="modal-header"><h2 class="modal-title fs-17" id="avatar-modal-title">Update Profile Picture</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
        <div class="modal-body"><label for="avatar" class="form-label">Profile Picture</label><input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="form-control @if($errors->avatar->has('avatar')) is-invalid @endif" required><div class="form-text">JPG, PNG, or WebP, up to 5 MB.</div>@if($errors->avatar->has('avatar'))<div class="invalid-feedback d-block">{{ $errors->avatar->first('avatar') }}</div>@endif</div>
        <div class="modal-footer d-flex justify-content-end gap-2"><button class="btn btn-primary" type="submit">Save Picture</button><button class="btn btn-outline-secondary" type="button" data-bs-dismiss="modal">Cancel</button></div>
    </form></div>
</div>
@endsection

@if($errors->avatar->any())
@push('scripts')
<script>document.addEventListener('DOMContentLoaded', () => bootstrap.Modal.getOrCreateInstance(document.getElementById('avatar-modal')).show());</script>
@endpush
@endif

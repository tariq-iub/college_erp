@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
@php($institutionName = app(\Modules\Settings\Services\SettingsService::class)->institution()?->name)
<main class="auth-shell">
    <div class="auth-card">
        @include('partials.auth-panel')

        <section class="auth-form-panel" aria-labelledby="new-password-title">
            <div class="auth-mobile-brand">
                @include('partials.auth-lockup')
            </div>
            <div class="mb-4">
                <h2 id="new-password-title" class="fs-26 mb-2">Choose a New Password</h2>
                <p class="text-secondary mb-0">Use at least 12 characters and keep this password unique.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('password.store') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $request->route('token') }}">

                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email', $request->email) }}" autocomplete="email" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">New password</label>
                    <input id="password" class="form-control" type="password" name="password" autocomplete="new-password" required>
                </div>
                <div class="mb-4">
                    <label for="password_confirmation" class="form-label">Confirm new password</label>
                    <input id="password_confirmation" class="form-control" type="password" name="password_confirmation" autocomplete="new-password" required>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Reset Password
                </button>
            </form>
            <div class="d-md-none text-center text-secondary small mt-4">{{ setting('footer_text', 'Developed by Vision Technologies') }}</div>
        </section>
    </div>
</main>
@endsection

@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
@php($institutionLogo = app(\Modules\Settings\Services\SettingsService::class)->institution()?->getFirstMediaUrl('logo'))
<main class="auth-shell">
    <div class="auth-card">
        <section class="auth-intro" aria-labelledby="auth-intro-title">
            <div class="auth-brand">
                <a href="{{ route('login') }}"><x-brand-logo label="CampusOne" /></a>
                <span class="auth-institution">@if ($institutionLogo)<img src="{{ $institutionLogo }}" alt="">@endif {{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }}</span>
            </div>
            <div>
                <h1 id="auth-intro-title">College Administration</h1>
                <p>{{ setting('tagline') ?: 'Access your institution’s academic and administrative tools from one workspace.' }}</p>
            </div>
            <div class="auth-security-note align-self-center justify-content-center text-center">
                <span>{{ setting('footer_text', 'Developed by Vision Technologies') }}</span>
            </div>
        </section>

        <section class="auth-form-panel" aria-labelledby="reset-title">
            <div class="auth-mobile-brand">
                <x-brand-logo label="CampusOne" />
                <span>{{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }}</span>
            </div>
            <div class="mb-4">
                <h2 id="reset-title" class="fs-26 mb-2">Forgot Password</h2>
                <p class="text-secondary mb-0">Enter your account email and we will send a secure reset link.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="ti ti-alert-triangle me-2" aria-hidden="true"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-4">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                    @error('email') <div id="email-error" class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-send me-2" aria-hidden="true"></i>Send Password Reset Link
                </button>
            </form>
            <div class="mt-3"><a href="{{ route('login') }}" class="small fw-semibold"><i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Login</a></div>
            <div class="d-md-none text-center text-secondary small mt-4">{{ setting('footer_text', 'Developed by Vision Technologies') }}</div>
        </section>
    </div>
</main>
@endsection

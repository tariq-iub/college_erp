@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<main class="auth-shell">
    <div class="auth-card">
        <section class="auth-intro" aria-labelledby="auth-intro-title">
            <a href="{{ route('login') }}" class="auth-brand">
                <div class="auth-brand-logo">
                    <img src="{{ app(\Modules\Settings\Services\SettingsService::class)->logoUrl() }}"
                         alt="CampusOne Logo">
                </div>
                <span class="erp-brand-text">
                    <strong>CampusOne</strong>
                    <small>{{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }}</small>
                </span>
            </a>
            <div>
                <h1 id="auth-intro-title">College ERP</h1>
                <p>{{ setting('tagline') ?: 'From Admissions to Graduation—All in One Place.' }}</p>
                <small> CampusOne — One Platform. Every Campus. A centralized ERP solution for seamless admissions, academics, communication, and administration across multiple colleges. </small>
            </div>
            <div class="auth-security-note align-self-center justify-content-center text-center">
                <span>{{ setting('footer_text', 'Developed by Vision Technologies') }}</span>
            </div>
        </section>

        <section class="auth-form-panel" aria-labelledby="sign-in-title">
            <div class="auth-mobile-brand">
                <img src="{{ app(\Modules\Settings\Services\SettingsService::class)->logoUrl() }}" alt="">
                <span>{{ app(\Modules\Settings\Services\SettingsService::class)->businessName() }}</span>
            </div>
            <div class="mb-4">
                <h2 id="sign-in-title" class="fs-26 mb-2">Welcome Back</h2>
                <p class="text-secondary mb-0">Sign in with your authorized account.</p>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger" role="alert">
                    <i class="ti ti-alert-triangle me-2" aria-hidden="true"></i>{{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('login.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
                </div>
                <div class="mb-3">
                    <div class="d-flex align-items-center justify-content-between gap-2">
                        <label for="password" class="form-label">Password</label>
                        <a href="{{ route('password.request') }}" class="small fw-semibold">Forgot Password?</a>
                    </div>
                    <input id="password" class="form-control" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in on this device</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-login me-2" aria-hidden="true"></i>Sign In
                </button>
            </form>
            <div class="d-md-none text-center text-secondary small mt-4">{{ setting('footer_text', 'Developed by Vision Technologies') }}</div>
        </section>
    </div>
</main>
@endsection

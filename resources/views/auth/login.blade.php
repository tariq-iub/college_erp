@extends('layouts.auth')

@section('title', 'Sign In')

@section('content')
<main class="auth-shell">
    <div class="auth-card">
        <section class="auth-intro" aria-labelledby="auth-intro-title">
            <a href="{{ route('login') }}" class="auth-brand">
                <img src="{{ asset('assets/img/logo.png') }}" alt="">
                <span>{{ config('app.name') }}</span>
            </a>
            <div>
                <span class="auth-eyebrow">Institutional administration</span>
                <h1 id="auth-intro-title">Secure access to your college operations.</h1>
                <p>Manage users, roles, authorized menus, reports, and audit history from one protected workspace.</p>
            </div>
            <div class="auth-security-note">
                <i class="ti ti-shield-lock" aria-hidden="true"></i>
                <span>Role-based access with audited activity</span>
            </div>
        </section>

        <section class="auth-form-panel" aria-labelledby="sign-in-title">
            <div class="auth-mobile-brand">
                <img src="{{ asset('assets/img/logo.png') }}" alt="">
                <span>{{ config('app.name') }}</span>
            </div>
            <div class="mb-4">
                <h2 id="sign-in-title" class="fs-26 mb-2">Welcome back</h2>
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
                        <a href="{{ route('password.request') }}" class="small fw-semibold">Forgot password?</a>
                    </div>
                    <input id="password" class="form-control" type="password" name="password" autocomplete="current-password" required>
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1">
                    <label class="form-check-label" for="remember">Keep me signed in on this device</label>
                </div>
                <button type="submit" class="btn btn-primary w-100">
                    <i class="ti ti-login me-2" aria-hidden="true"></i>Sign in
                </button>
            </form>
        </section>
    </div>
</main>
@endsection

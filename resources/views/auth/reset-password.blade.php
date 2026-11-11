@extends('layouts.auth')

@section('title', 'Reset Password')

@section('content')
<main class="auth-shell">
    <section class="auth-single-card" aria-labelledby="new-password-title">
        <a href="{{ route('login') }}" class="auth-brand auth-brand-dark">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <div class="resource-tree-icon mx-auto mb-3" style="width: 56px; height: 56px;">
            <i class="ti ti-lock-open fs-24" aria-hidden="true"></i>
        </div>
        <h1 id="new-password-title" class="fs-26 mb-2 text-center">Choose a New Password</h1>
        <p class="text-secondary text-center mb-4">Use at least 12 characters and keep this password unique.</p>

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
    </section>
</main>
@endsection

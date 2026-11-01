@extends('layouts.auth')

@section('title', 'Forgot Password')

@section('content')
<main class="auth-shell">
    <section class="auth-single-card" aria-labelledby="reset-title">
        <a href="{{ route('login') }}" class="auth-brand auth-brand-dark">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <div class="resource-tree-icon mx-auto mb-3" style="width: 56px; height: 56px;">
            <i class="ti ti-mail-forward fs-24" aria-hidden="true"></i>
        </div>
        <h1 id="reset-title" class="fs-26 mb-2 text-center">Reset your password</h1>
        <p class="text-secondary text-center mb-4">Enter your account email and we will send a secure reset link.</p>

        @if (session('status'))
            <div class="alert alert-success" role="status">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            <div class="mb-3">
                <label for="email" class="form-label">Email address</label>
                <input id="email" class="form-control" type="email" name="email" value="{{ old('email') }}" autocomplete="email" required autofocus>
            </div>
            <button type="submit" class="btn btn-primary w-100">
                <i class="ti ti-send me-2" aria-hidden="true"></i>Email reset link
            </button>
        </form>
        <a class="btn btn-outline-secondary w-100 mt-3" href="{{ route('login') }}">
            <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to sign in
        </a>
    </section>
</main>
@endsection

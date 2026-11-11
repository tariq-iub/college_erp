@extends('errors::layout')

@section('title', __('Unauthorized'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-401.png') }}" class="error-illustration" alt="Unauthorized access illustration">
        <div class="error-code">Error 401</div>
        <h1 id="error-title">Unauthorized Access</h1>
        <p>Your session or credentials do not permit access to this resource. Sign in again with an authorized account.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go Back</a>
            <a href="{{ url('/login') }}" class="btn btn-primary"><i class="ti ti-login me-2" aria-hidden="true"></i>Sign In</a>
        </div>
    </section>
</main>
@endsection

@extends('errors::layout')

@section('title', __('Forbidden'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-403.png') }}" class="error-illustration" alt="Forbidden access illustration">
        <div class="error-code">Error 403</div>
        <h1 id="error-title">Access Denied</h1>
        <p>You are signed in, but your current role does not authorize this page or action.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go Back</a>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="ti ti-home me-2" aria-hidden="true"></i>Application Home</a>
        </div>
    </section>
</main>
@endsection

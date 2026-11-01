@extends('errors::layout')

@section('title', __('Service Unavailable'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-5xx.png') }}" class="error-illustration" alt="Service unavailable illustration">
        <div class="error-code">Error 503</div>
        <h1 id="error-title">Service unavailable</h1>
        <p>The service is temporarily unavailable because of maintenance or high demand. Please try again shortly.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="ti ti-refresh me-2" aria-hidden="true"></i>Try application home</a>
        </div>
    </section>
</main>
@endsection

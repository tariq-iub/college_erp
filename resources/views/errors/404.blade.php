@extends('errors::layout')

@section('title', __('Not Found'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-404.png') }}" class="error-illustration" alt="Page not found illustration">
        <div class="error-code">Error 404</div>
        <h1 id="error-title">Page not found</h1>
        <p>The page may have been moved, deleted, or the address may be incorrect.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="ti ti-home me-2" aria-hidden="true"></i>Application home</a>
        </div>
    </section>
</main>
@endsection

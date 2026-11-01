@extends('errors::layout')

@section('title', __('Server Error'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-500.png') }}" class="error-illustration" alt="Server error illustration">
        <div class="error-code">Error 500</div>
        <h1 id="error-title">Internal server error</h1>
        <p>The server encountered an unexpected condition. The issue has been recorded; please try again later.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="ti ti-home me-2" aria-hidden="true"></i>Application home</a>
        </div>
    </section>
</main>
@endsection

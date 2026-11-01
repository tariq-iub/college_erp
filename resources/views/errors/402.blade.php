@extends('errors::layout')

@section('title', __('Payment Required'))

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>
        <img src="{{ asset('assets/img/authentication/error-402.jpg') }}" class="error-illustration" alt="Payment required illustration">
        <div class="error-code">Error 402</div>
        <h1 id="error-title">Payment required</h1>
        <p>Payment or an active subscription is required before this resource can be accessed.</p>
        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back</a>
            <a href="{{ url('/') }}" class="btn btn-primary"><i class="ti ti-home me-2" aria-hidden="true"></i>Application home</a>
        </div>
    </section>
</main>
@endsection

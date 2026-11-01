@extends('errors::layout')

@section('content')
<main class="error-shell">
    <section class="error-card" aria-labelledby="error-title">
        <a href="{{ url('/') }}" class="error-brand">
            <img src="{{ asset('assets/img/logo.png') }}" alt="">
            <span>{{ config('app.name') }}</span>
        </a>

        <div class="resource-tree-icon mx-auto mb-4" style="width: 84px; height: 84px; border-radius: 22px;">
            <i class="ti ti-alert-triangle fs-36" aria-hidden="true"></i>
        </div>
        <div class="error-code">Error @yield('code')</div>
        <h1 id="error-title">@yield('message')</h1>
        <p>@yield('description', 'The request could not be completed. Please try again or return to the application.')</p>

        <div class="error-actions">
            <a href="javascript:history.back()" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Go back
            </a>
            <a href="{{ url('/') }}" class="btn btn-primary">
                <i class="ti ti-home me-2" aria-hidden="true"></i>Application home
            </a>
        </div>
    </section>
</main>
@endsection

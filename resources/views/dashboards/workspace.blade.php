@extends('layouts.app')
@section('title', $heading)
@section('page-title', $heading)
@section('content')
<div class="content">
    <x-page-header :title="$heading" :subtitle="$institution ?: 'CampusOne'" />
    @include('partials.alerts')
    <div class="dash">
        @yield('notice')
        <section class="dash-hero" aria-label="Welcome">
            <div class="dash-hero-main">
                @hasSection('welcome')
                    @yield('welcome')
                @else
                    <h2>Welcome, {{ $user->name }}</h2>
                    <ul class="dash-chips">
                        <li><i class="ti ti-calendar" aria-hidden="true"></i>{{ today()->format('l') }}, {{ format_date(today()) }}</li>
                        @if ($running = $current ?? $period ?? null)<li><i class="ti ti-school" aria-hidden="true"></i>{{ $running }}</li>@endif
                        @if (! empty($department))<li><i class="ti ti-building" aria-hidden="true"></i>{{ $department }}</li>@endif
                        @yield('chips')
                    </ul>
                @endif
                @if ($actions)
                    <nav class="dash-actions" aria-label="Quick Actions">
                        @foreach ($actions as $label => $url)<a href="{{ $url }}">{{ $label }}</a>@endforeach
                    </nav>
                @endif
            </div>
            @yield('hero')
        </section>
        @yield('panels')
    </div>
    @stack('modals')
</div>
@endsection
@push('scripts')
<script src="{{ asset('assets/plugins/chartjs/chart.min.js') }}"></script>
<script src="{{ asset('assets/js/dashboard.js') }}?v=1"></script>
@endpush

<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="{{ config('app.name') }} administration portal">

    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    @include('partials.theme-head')
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/animate.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/fontawesome.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/feather.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/icons/bootstrap/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=campusone-1">
    <link rel="stylesheet" href="{{ asset('assets/css/college-erp.css') }}?v=campusone-1">
    @include('partials.theme-styles')

    @stack('css')
</head>
<body>
<script>try { if (window.matchMedia('(min-width: 992px)').matches && localStorage.getItem('college-erp-sidebar') === 'collapsed') document.body.classList.add('mini-sidebar'); } catch (_) {}</script>
<a class="skip-link" href="#main-content">Skip to Main Content</a>

<div class="main-wrapper">
    @include('partials.topbar')
    @include('partials.sidebar')

    <main class="page-wrapper d-flex flex-column min-vh-100" id="main-content" tabindex="-1">
        <div class="flex-grow-1">
            @yield('content')
        </div>
        @include('partials.footer')
    </main>
</div>

@include('partials.menu-search')

<script src="{{ asset('assets/js/jquery-3.7.1.min.js') }}"></script>
<script src="{{ asset('assets/js/feather.min.js') }}"></script>
<script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/script.js') }}?v=sidebar-flyout-1"></script>
<script src="{{ asset('assets/js/sidebar-navigation.js') }}?v=1"></script>
<script src="{{ asset('assets/js/input-masks.js') }}?v=2"></script>
<script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
<script src="{{ asset('assets/js/confirm-delete.js') }}?v=campusone-1"></script>
<script src="{{ asset('assets/js/theme.js') }}"></script>
@include('partials.success-alert', ['message' => session('success')])

@stack('js')
@stack('scripts')
</body>
</html>

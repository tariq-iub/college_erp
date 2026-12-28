<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">

    <title>@yield('title', 'Sign in') · {{ config('app.name') }}</title>

    @include('partials.theme-head')
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/fontawesome/css/all.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/plugins/tabler-icons/tabler-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}?v=campusone-1">
    <link rel="stylesheet" href="{{ asset('assets/css/college-erp.css') }}?v=campusone-1">
    @include('partials.theme-styles')
</head>
<body class="auth-page">
    @include('partials.theme-toggle')
    @yield('content')

    <script src="{{ asset('assets/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/js/theme.js') }}"></script>
    @if (session('success') || session('status'))
        <script src="{{ asset('assets/plugins/sweetalert2/sweetalert2.all.min.js') }}"></script>
    @endif
    @include('partials.success-alert', ['message' => session('success') ?? session('status')])
</body>
</html>

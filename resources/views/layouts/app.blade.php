<!doctype html>
<html lang="en">
<head>
 <meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
 <meta name="csrf-token" content="{{ csrf_token() }}">
 <title>@yield('title','Dashboard') · {{ config('app.name') }}</title>
 @vite(['resources/scss/app.scss','resources/js/app.js'])
</head>
<body>
<div class="app-shell">
 @include('partials.sidebar')
 <main class="main">
  <nav class="topbar navbar px-4 py-3">
   <div><strong>@yield('page-title','Dashboard')</strong></div>
   <div class="d-flex align-items-center gap-3">
    <span class="text-secondary small">{{ auth()->user()->name }}</span>
    <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Logout</button></form>
   </div>
  </nav>
  <div class="content">
   @if(session('success'))<div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button class="btn-close" data-bs-dismiss="alert"></button></div>@endif
   @if($errors->any())<div class="alert alert-danger"><strong>Please correct the following:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
   @yield('content')
  </div>
 </main>
</div>
@stack('scripts')
</body></html>

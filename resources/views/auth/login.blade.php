<!doctype html><html><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Sign in</title>@vite(['resources/scss/app.scss','resources/js/app.js'])</head>
<body class="d-flex align-items-center justify-content-center min-vh-100">
<div class="container" style="max-width:1000px"><div class="card overflow-hidden"><div class="row g-0">
 <div class="col-lg-6 p-5 text-white" style="background:linear-gradient(135deg,#071b33,#0d6efd)">
  <div class="small text-uppercase opacity-75">Laravel 12</div><h1 class="display-6 fw-bold mt-3">Custom RBAC Foundation</h1>
  <p class="lead opacity-75">User → Role → Menu authorization with route middleware, dynamic navigation, caching, and audit history.</p>
 </div>
 <div class="col-lg-6 p-5"><h2 class="h4 mb-4">Secure sign in</h2>
 @if($errors->any())<div class="alert alert-danger">{{ $errors->first() }}</div>@endif
 <form method="POST" action="{{ route('login.store') }}">@csrf
  <div class="mb-3"><label class="form-label">Email</label><input class="form-control form-control-lg" type="email" name="email" value="{{ old('email') }}" required autofocus></div>
  <div class="mb-3"><label class="form-label">Password</label><input class="form-control form-control-lg" type="password" name="password" required></div>
  <div class="form-check mb-4"><input class="form-check-input" type="checkbox" name="remember" id="remember"><label class="form-check-label" for="remember">Remember me</label></div>
  <button class="btn btn-primary btn-lg w-100">Sign in</button>
 </form></div>
</div></div></div></body></html>

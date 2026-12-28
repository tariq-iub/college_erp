@extends('dashboards.workspace',['heading'=>'Dashboard'])
@section('panels')
<div class="card"><div class="card-body">
    <h2 class="fs-18">Your Account</h2><p>{{ $user->email }}</p>
    <p class="text-secondary mb-0">Use the sidebar to open your available tools. Contact your administrator if you need additional access.</p>
</div></div>
@endsection

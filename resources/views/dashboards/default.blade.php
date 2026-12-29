@extends('dashboards.workspace', ['heading' => 'Dashboard'])
@section('panels')
<section class="card dash-card">
    <div class="card-header dash-head"><div class="dash-head-text"><h2>Your Account</h2></div></div>
    <div class="card-body text-break"><strong>{{ $user->email }}</strong>
        <p class="dash-quiet">Use the sidebar to open your available tools. Contact your administrator if you need additional access.</p>
    </div>
</section>
@endsection

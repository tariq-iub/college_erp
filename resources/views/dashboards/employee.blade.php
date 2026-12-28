@extends('dashboards.workspace',['heading'=>'Employee Dashboard'])
@section('panels')
@include('dashboards.partials.metrics',['metrics'=>[
    ['Account Status',$user->is_active ? 'Active' : 'Inactive','user-check','mint'],
    ['Employee Code',$staffCode ?? 'Unlinked','id','cyan'],['Available Tools',count($shortcuts),'apps','violet'],
    ['Active Students',$activeStudents ?? null,'users','mint'],['Active Programs',isset($offers) ? count($offers) : null,'school','cyan'],
    ['Recent Notices',isset($notices) ? count($notices) : null,'mail','cyan'],
]])
<div class="row">
    <div class="col-lg-8"><div class="card">
        <div class="card-header"><h2 class="fs-17 mb-0">Quick Access</h2></div>
        <div class="card-body row g-2">
            @forelse($shortcuts as $name=>$url)
                <div class="col-md-6"><a class="btn btn-outline-primary d-flex justify-content-between p-3" href="{{ $url }}">{{ $name }}<i class="ti ti-arrow-up-right"></i></a></div>
            @empty
                <span class="text-secondary">No additional tools assigned.</span>
            @endforelse
        </div>
    </div></div>
    <div class="col-lg-4"><div class="card">
        <div class="card-header"><h2 class="fs-17 mb-0">Profile & Security</h2></div>
        <div class="card-body text-break"><strong>{{ $user->email }}</strong>
            <p>Email {{ $user->email_verified_at ? 'verified' : 'not verified' }} · Member since {{ format_date($user->created_at) }}</p>
            <a href="{{ $actions['My Account'] }}">Manage Profile & Password</a>
        </div>
    </div></div>
</div>
@endsection

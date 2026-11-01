@extends('layouts.app') @section('title',$user->name) @section('page-title','User')
@section('content')
<div class="card p-4"><div class="d-flex justify-content-between"><div><h3>{{ $user->name }}</h3><div class="text-secondary">{{ $user->email }}</div></div><div><a class="btn btn-outline-primary" href="{{ route('admin.users.edit',$user) }}">Edit</a><a class="btn btn-primary" href="{{ route('admin.users.roles.edit',$user) }}">Manage Roles</a></div></div><hr><h6>Roles</h6><div>@forelse($user->roles as $role)<span class="badge text-bg-light me-1">{{ $role->name }}</span>@empty<span class="text-secondary">No roles</span>@endforelse</div></div>
@endsection

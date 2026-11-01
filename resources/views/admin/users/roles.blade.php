@extends('layouts.app') @section('title','User Roles') @section('page-title','Assign Roles · '.$user->name)
@section('content')
<form method="POST" action="{{ route('admin.users.roles.update',$user) }}" class="card p-4" style="max-width:800px">@csrf @method('PUT')
@foreach($roles as $role)<label class="form-check border rounded p-3 mb-2"><input class="form-check-input ms-0 me-2" type="checkbox" name="roles[]" value="{{ $role->id }}" @checked($user->roles->contains($role))><span class="form-check-label"><strong>{{ $role->name }}</strong><br><small class="text-secondary">{{ $role->description }}</small></span></label>@endforeach
<div class="mt-3"><button class="btn btn-primary">Save Roles</button></div></form>
@endsection

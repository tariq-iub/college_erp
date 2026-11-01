@extends('layouts.app') @section('title','Role Menus') @section('page-title','Menu Authorization · '.$role->name)
@section('content')
<form method="POST" action="{{ route('admin.roles.menus.update',$role) }}" class="card p-4">@csrf @method('PUT')
<p class="text-secondary">Assign navigation/route resources to this role. Route security is enforced by backend middleware.</p>
@foreach($tree as $item) @include('admin.roles.menu-check',['item'=>$item,'role'=>$role,'depth'=>0]) @endforeach
<div class="mt-3"><button class="btn btn-primary">Save Menu Access</button></div></form>
@endsection

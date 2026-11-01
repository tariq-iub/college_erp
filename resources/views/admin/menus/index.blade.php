@extends('layouts.app') @section('title','Menus') @section('page-title','Menu Resources')
@section('content')
<div class="d-flex justify-content-between mb-3"><p class="text-secondary mb-0">Menus are both navigation records and route-authorization resources.</p><a href="{{ route('admin.menus.create') }}" class="btn btn-primary">New Menu</a></div>
<div class="card p-3">@forelse($tree as $item)@include('admin.menus.tree-row',['item'=>$item,'depth'=>0])@empty<div class="text-secondary text-center p-5">No menus.</div>@endforelse</div>
@endsection

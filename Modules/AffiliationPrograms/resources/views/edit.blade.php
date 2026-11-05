@extends('layouts.app')
@section('title', 'Edit template draft')
@section('page-title', 'Edit template draft')
@section('content')
<div class="content"><x-page-header title="Edit template draft" subtitle="Only unpublished drafts can be changed." />
@if ($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="card" style="max-width:700px" method="POST" action="{{ route('affiliation-programs.versions.update',$version) }}">@csrf @method('PUT')<div class="card-body">@include('affiliation-programs::fields')<div class="mt-3"><button class="btn btn-primary">Save draft</button> <a class="btn btn-outline-secondary" href="{{ route('affiliation-programs.index') }}">Cancel</a></div></div></form></div>
@endsection

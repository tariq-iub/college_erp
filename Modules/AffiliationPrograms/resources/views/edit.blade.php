@extends('layouts.app')
@section('title', 'Edit Template Draft')
@section('page-title', 'Edit Template Draft')
@section('content')
<div class="content"><x-page-header title="Edit Template Draft" subtitle="Only unpublished drafts can be changed." />
@if ($errors->any())<div class="alert alert-danger"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
<form class="card" style="max-width:700px" method="POST" action="{{ route('affiliation-programs.versions.update',$version) }}">@csrf @method('PUT')<div class="card-body">@include('affiliation-programs::fields')</div><div class="card-footer d-flex flex-wrap gap-2"><button class="btn btn-primary">Save Draft</button> <a class="btn btn-outline-secondary" href="{{ route('affiliation-programs.index') }}">Cancel</a></div></form></div>
@endsection

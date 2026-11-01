@extends('layouts.app') @section('title',$title) @section('page-title',$title)
@section('content')<div class="card p-5 text-center"><div class="stat-icon mx-auto mb-3"><i class="bi bi-shield-check"></i></div><h2>{{ $title }}</h2><p class="text-secondary mb-0">{{ $message }}</p></div>@endsection

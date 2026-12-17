@extends('layouts.app')
@section('title','My Results')
@section('content')
<div class="content"><x-page-header title="My Results" /><div class="card"><div class="card-header"><h2 class="fs-17 mb-0">Academic Results</h2></div><div class="card-body"><p class="text-secondary">{{ $registration?->sessionProgram?->program?->title ?: 'No program assigned' }} · {{ $registration?->sessionProgram?->academicSession?->name ?: 'No session assigned' }}</p><div class="text-center py-5"><i class="ti ti-certificate fs-1 text-primary"></i><p class="mt-3 mb-0">Published semester results and transcripts will appear here.</p></div></div></div></div>
@endsection

@extends('layouts.app')
@section('title', 'Reports')
@section('page-title', 'Reports')

@section('content')
<div class="content">
    <x-page-header title="Reports" subtitle="Each report can be filtered and downloaded as a CSV file." />
    @include('partials.alerts')
    @forelse ($groups as $heading => $reports)
        <section class="card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-0">{{ $heading }}</h2></div>
            <div class="list-group list-group-flush">
                @foreach ($reports as $route => [$title, $description])<a href="{{ route($route) }}" class="list-group-item list-group-item-action d-flex justify-content-between align-items-center gap-3 py-3"><div><strong class="d-block">{{ $title }}</strong><small class="text-muted">{{ $description }}</small></div><i class="ti ti-chevron-right" aria-hidden="true"></i></a>@endforeach
            </div>
        </section>
    @empty
        <div class="alert alert-info">Your role has no reports yet. Ask an administrator to grant Academic Reports or Financial Reports.</div>
    @endforelse
</div>
@endsection

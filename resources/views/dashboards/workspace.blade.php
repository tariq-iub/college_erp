@extends('layouts.app')
@section('title', $heading)
@section('page-title', $heading)
@section('content')
<div class="content">
    <x-page-header :title="$heading" :subtitle="$institution ?: 'CampusOne'" />
    @include('partials.alerts')
    <section class="dashboard-hero p-4 mb-3">
        <div>
            <span class="badge bg-light text-primary mb-2">{{ $heading }}</span>
            <h2 class="fs-22 text-break">Welcome, {{ $user->name }}</h2>
            <p>{{ format_date(today()) }} @if(!empty($department)) · {{ $department }} @endif
                @if(!empty($current)) · {{ $current }} @endif</p>
        </div>
        <div class="d-flex flex-wrap gap-2 justify-content-sm-end">
            @foreach($actions as $label => $url)
                <a class="btn btn-sm btn-light" href="{{ $url }}">{{ $label }}</a>
            @endforeach
        </div>
    </section>
    @yield('panels')
    @isset($notices)
        @include('dashboards.partials.letters', ['items'=>$notices, 'headingText'=>'Recent Notices & Circulars'])
    @endisset
</div>
@endsection

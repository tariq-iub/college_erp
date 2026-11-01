@extends('layouts.app')

@section('title', $title)
@section('page-title', $title)

@section('content')
<div class="content">
    <x-page-header :title="$title" subtitle="This module is available within the authorized application workspace." />

    @include('partials.alerts')

    <div class="card">
        <div class="card-body empty-state py-5">
            <span class="resource-tree-icon mx-auto mb-3" style="width: 56px; height: 56px;">
                <i class="ti ti-shield-check fs-26" aria-hidden="true"></i>
            </span>
            <h2 class="fs-22 mb-2">{{ $title }}</h2>
            <p class="text-secondary mb-0">{{ $message }}</p>
        </div>
    </div>
</div>
@endsection

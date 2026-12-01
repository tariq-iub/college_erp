@extends('layouts.app')
@section('title', 'Institutions')
@section('page-title', 'Institutions')
@section('content')
<div class="content">
    <x-page-header title="Institutions" subtitle="Manage institutional master records." :show-deleted="true">
        <x-slot:actions><a href="{{ route('institutions.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Create Institution</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Institution Directory" :records="$institutions" record-label="institution">
        <x-slot:tools><x-directory-search :action="route('institutions.index')" placeholder="Search name, code, or email" /></x-slot:tools>
        <thead><tr><th scope="col">Name</th><th scope="col">Code</th><th scope="col">Status</th><th scope="col">Contact</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($institutions as $institution)
            <tr @class(['table-light' => $institution->trashed()])><td>{{ $institution->name }}</td><td>{{ $institution->code }}</td><td>@if ($institution->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$institution->is_active" /> @endif</td><td>{{ $institution->email ?: '—' }}</td><td><div class="action-group">@if ($institution->trashed())<form method="POST" action="{{ route('institutions.restore', $institution->id) }}" onsubmit="return confirm('Restore this institution?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Institution" aria-label="Restore {{ $institution->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else<a href="{{ route('institutions.edit', $institution) }}" class="action-btn" title="Edit Institution" aria-label="Edit {{ $institution->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a>@endif</div></td></tr>
        @empty
            <x-directory-empty columns="5" title="No Institutions Found" icon="ti-building" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

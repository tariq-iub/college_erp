@extends('layouts.app')
@section('title', 'Institutions')
@section('page-title', 'Institutions')
@section('content')
<div class="content">
    <x-page-header title="Institutions" subtitle="Manage institutional master records.">
        <x-slot:actions><a href="{{ route('institutions.create') }}" class="btn btn-primary">Create Institution</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Institution Directory" :records="$institutions" record-label="institution">
        <thead><tr><th scope="col">Name</th><th scope="col">Code</th><th scope="col">Status</th><th scope="col">Contact</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($institutions as $institution)
            <tr><td>{{ $institution->name }}</td><td>{{ $institution->code }}</td><td><x-status-badge :active="$institution->is_active" /></td><td>{{ $institution->email ?: '—' }}</td><td><div class="action-group"><a href="{{ route('institutions.edit', $institution) }}" class="action-btn" title="Edit Institution" aria-label="Edit {{ $institution->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <x-directory-empty columns="5" title="No Institutions Found" icon="ti-building" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

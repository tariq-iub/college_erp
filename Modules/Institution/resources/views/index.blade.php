@extends('layouts.app')
@section('title', 'Institutions')
@section('page-title', 'Institutions')
@section('content')
<div class="content">
    <x-page-header title="Institutions" subtitle="Manage institutional master records.">
        <x-slot:actions><a href="{{ route('institutions.create') }}" class="btn btn-primary">Create institution</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
        <thead><tr><th scope="col">Name</th><th scope="col">Code</th><th scope="col">Status</th><th scope="col">Contact</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($institutions as $institution)
            <tr><td>{{ $institution->name }}</td><td>{{ $institution->code }}</td><td>{{ $institution->is_active ? 'Active' : 'Inactive' }}</td><td>{{ $institution->email ?: '—' }}</td><td><div class="action-group"><a href="{{ route('institutions.edit', $institution) }}" class="action-btn" title="Edit institution" aria-label="Edit {{ $institution->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <tr><td colspan="5" class="text-center p-4">No institutions found.</td></tr>
        @endforelse
        </tbody>
    </table></div><div class="card-footer">{{ $institutions->links() }}</div></div>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Institutions')
@section('page-title', 'Institutions')
@section('content')
<div class="content">
    <x-page-header title="Institutions" subtitle="Manage institutional master records.">
        <x-slot:actions>@if ($canCreate)<a href="{{ route('institutions.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Create Institution</a>@endif</x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Institution Directory" :records="$institutions" record-label="institution">
        <x-slot:tools><x-directory-search :action="route('institutions.index')" placeholder="Search name, code, or email" /></x-slot:tools>
        <thead><tr><th scope="col">Name</th><th scope="col">Code</th><th scope="col">Contact</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($institutions as $institution)
            <tr @class(['table-light' => $institution->trashed()])><td><div class="d-flex align-items-center gap-2">@if ($institution->getFirstMediaUrl())<img src="{{ $institution->getFirstMediaUrl() }}" alt="" class="rounded border" style="width: 40px; height: 40px; object-fit: contain;">@endif<span>{{ $institution->name }}</span></div></td><td>{{ $institution->code }}</td><td>{{ $institution->email ?: '—' }}@if ($institution->website)<a class="d-block small" href="{{ $institution->website }}" target="_blank" rel="noopener noreferrer">Website</a>@endif</td><td>@if ($institution->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$institution->is_active" /> @endif</td><td class="text-end text-nowrap">@if($institution->created_at)<span class="d-block">{{ $institution->created_at->format('d M Y') }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $institution->created_at->format('h:i A') }}</span>@else<span class="text-secondary">—</span>@endif</td><td><div class="action-group">@if ($institution->trashed())<form method="POST" action="{{ route('institutions.restore', $institution->id) }}" data-confirm-restore="Restore this institution?">@csrf<button type="submit" class="action-btn action-success" title="Restore Institution" aria-label="Restore {{ $institution->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else<a href="{{ route('institutions.edit', $institution) }}" class="action-btn" title="Edit Institution" aria-label="Edit {{ $institution->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a>@endif</div></td></tr>
        @empty
            <x-directory-empty columns="6" title="No Institutions Found" icon="ti-building" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

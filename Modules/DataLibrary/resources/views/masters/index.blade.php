@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)
@section('content')
<div class="content"><x-page-header :title="$title" :show-deleted="true"><x-slot:actions><a class="btn btn-primary" href="{{ route('academics.'.$kind.'.create') }}"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Record</a></x-slot:actions></x-page-header>
@include('partials.alerts')
<x-directory-table :title="$title" :records="$items" record-label="record">
        <x-slot:tools><x-directory-search :action="route('academics.'.$kind.'.index')" placeholder="Search records" /></x-slot:tools>
        <thead><tr><th scope="col">{{ in_array($kind, ['levels','faculties']) ? 'Name' : 'Title' }}</th>@if($kind === 'programs')<th scope="col">Code</th><th scope="col">Level</th><th scope="col">Faculty</th><th scope="col">Fee Template</th>@endif @if(in_array($kind,['programs','fee-heads']))<th scope="col">Status</th>@endif <th scope="col" class="text-end">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr @class(['table-light' => $item->trashed()])><td>{{ $item->name ?? $item->title }} @if($item->trashed()) <x-status-badge label="Deleted" /> @endif</td>@if($kind === 'programs')<td>{{ $item->code ?? '—' }}</td><td>{{ $item->level?->name }}</td><td>{{ $item->faculty?->name ?? '—' }}</td><td>{{ $item->feeTemplate?->title ?? '—' }}</td>@endif @if(in_array($kind,['programs','fee-heads']))<td><x-status-badge :active="$item->is_active" /></td>@endif<td><div class="action-group">
    @if($item->trashed())
    <form method="POST" action="{{ route('academics.'.$kind.'.restore', $item->id) }}" onsubmit="return confirm('Restore this record?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Record" aria-label="Restore Record"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
    @else
    <a href="{{ route('academics.'.$kind.'.edit', $item->id) }}" class="action-btn" title="Edit Record" aria-label="Edit {{ $item->name ?? $item->title }}"><i class="ti ti-edit" aria-hidden="true"></i></a>
    <form method="POST" action="{{ route('academics.'.$kind.'.destroy', $item->id) }}" onsubmit="return confirm('Delete this record?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-btn action-danger" title="Delete Record" aria-label="Delete {{ $item->name ?? $item->title }}"><i class="ti ti-trash" aria-hidden="true"></i></button>
    </form>
    @endif
</div></td></tr>@empty
            <x-directory-empty :columns="match ($kind) { 'programs' => 7, 'fee-heads' => 3, default => 2 }" title="No Records Found" icon="ti-list-search" />
        @endforelse
</tbody>
    </x-directory-table>
</div>
@endsection

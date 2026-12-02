@extends('layouts.app')
@section('title', 'Student Documents')
@section('page-title', 'Student Documents')
@section('content')
<div class="content">
    <x-page-header title="Student Documents" :show-deleted="true"><x-slot:actions><a href="{{ route('student-document-types.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Document</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Student Document Directory" :records="$items" record-label="document">
        <x-slot:tools><x-directory-search :action="route('student-document-types.index')" placeholder="Search documents" /></x-slot:tools>
        <thead><tr><th scope="col">Title</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($items as $item)
            <tr @class(['table-light' => $item->trashed()])><td>{{ $item->title }}</td><td>@if($item->trashed())<x-status-badge label="Deleted" />@else<x-status-badge :active="$item->is_active" />@endif</td><td class="text-end text-nowrap">@if($item->created_at)<span class="d-block">{{ $item->created_at->format('d M Y') }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $item->created_at->format('h:i A') }}</span>@else<span class="text-secondary">—</span>@endif</td><td><div class="action-group">
            @if($item->trashed())<form method="POST" action="{{ route('student-document-types.restore', $item->id) }}" data-confirm-restore="Restore this document type?">@csrf<button type="submit" class="action-btn action-success" title="Restore Document" aria-label="Restore {{ $item->title }}"><i class="ti ti-restore"></i></button></form>
            @else<a href="{{ route('student-document-types.edit', $item) }}" class="action-btn" title="Edit Document" aria-label="Edit {{ $item->title }}"><i class="ti ti-edit"></i></a><form method="POST" action="{{ route('student-document-types.destroy', $item) }}" data-confirm-delete="Delete this document type?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Document" aria-label="Delete {{ $item->title }}"><i class="ti ti-trash"></i></button></form>@endif
            </div></td></tr>
        @empty<x-directory-empty columns="4" title="No Documents Found" icon="ti-file-off" />@endforelse</tbody>
    </x-directory-table>
</div>
@endsection

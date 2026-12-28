@extends('layouts.app')
@section('title', 'Employee Documents')
@section('page-title', 'Employee Documents')
@section('content')
<div class="content">
    <x-page-header title="Employee Documents" :show-deleted="true"><x-slot:actions><a href="{{ route('employee-document-types.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Document</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Employee Document Directory" :records="$items" record-label="document">
        <x-slot:tools>@if(! $canReorder)<span class="small text-muted me-2">Clear search and hide deleted records to reorder.</span>@endif<x-directory-search :action="route('employee-document-types.index')" placeholder="Search documents" /></x-slot:tools>
        <thead><tr><th scope="col" class="text-center">Order</th><th scope="col">Title</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody id="document-type-rows" data-reorder-url="{{ route('employee-document-types.reorder') }}" data-page="{{ $items->currentPage() }}">@forelse($items as $item)
            <tr data-id="{{ $item->id }}" @class(['table-light' => $item->trashed()])><td class="text-center text-nowrap"><span class="document-order-handle text-muted me-2" title="{{ $canReorder ? 'Drag to Reorder Within This Page' : 'Clear Filters to Reorder' }}"><i class="ti ti-grip-vertical" aria-hidden="true"></i></span><span data-order>{{ $item->sort_order }}</span> <button type="button" class="btn btn-sm btn-outline-secondary ms-2" data-move="up" title="Move Up" aria-label="Move {{ $item->title }} Up" @disabled(! $canReorder || $loop->first)><i class="ti ti-chevron-up" aria-hidden="true"></i></button> <button type="button" class="btn btn-sm btn-outline-secondary" data-move="down" title="Move Down" aria-label="Move {{ $item->title }} Down" @disabled(! $canReorder || $loop->last)><i class="ti ti-chevron-down" aria-hidden="true"></i></button></td><td>{{ $item->title }}</td><td>@if($item->trashed())<x-status-badge label="Deleted" />@else<x-status-badge :active="$item->is_active" />@endif</td><td class="text-end text-nowrap">@if($item->created_at)<span class="d-block">{{ $item->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $item->created_at->format(setting('time_format', 'H:i')) }}</span>@else<span class="text-secondary">—</span>@endif</td><td><div class="action-group">
            @if($item->trashed())<form method="POST" action="{{ route('employee-document-types.restore', $item->id) }}" data-confirm-restore="Restore this document type?">@csrf<button type="submit" class="action-btn action-success" title="Restore Document" aria-label="Restore {{ $item->title }}"><i class="ti ti-restore"></i></button></form>
            @else<a href="{{ route('employee-document-types.edit', $item) }}" class="action-btn" title="Edit Document" aria-label="Edit {{ $item->title }}"><i class="ti ti-edit"></i></a><form method="POST" action="{{ route('employee-document-types.destroy', $item) }}" data-confirm-delete="Delete this document type?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Document" aria-label="Delete {{ $item->title }}"><i class="ti ti-trash"></i></button></form>@endif
            </div></td></tr>
        @empty<x-directory-empty columns="5" title="No Documents Found" icon="ti-file-off" />@endforelse</tbody>
    </x-directory-table>
</div>
@endsection
@if($canReorder && $items->count() > 1)
@push('js')
<script src="{{ asset('assets/plugins/sortablejs/Sortable.min.js') }}"></script>
<script src="{{ asset('assets/js/document-type-reorder.js') }}"></script>
@endpush
@endif

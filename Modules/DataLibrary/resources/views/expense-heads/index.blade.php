@extends('layouts.app')
@section('title', 'Expense Heads')
@section('page-title', 'Expense Heads')
@section('content')
<div class="content">
    <x-page-header title="Expense Heads" subtitle="Manage expense categories and their ledger accounts." :show-deleted="true"><x-slot:actions><a href="{{ route('expense-heads.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Expense Head</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-1">Filters</h2><p class="text-secondary small mb-0">Narrow the list by code, name, category, or status.</p></div>
        <div class="card-body"><form method="GET" action="{{ route('expense-heads.index') }}" class="row g-3 align-items-end">
            @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
            <div class="col-md-6 col-xl-3"><label class="form-label" for="search">Search</label><input class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Code or Name"></div>
            <div class="col-md-6 col-xl-3"><label class="form-label" for="category">Category</label><select class="form-select" id="category" name="category"><option value="">All Categories</option>@foreach($categories as $category)<option value="{{ $category }}" @selected(request('category') === $category)>{{ $category }}</option>@endforeach</select></div>
            <div class="col-md-6 col-xl-2"><label class="form-label" for="status">Status</label><select class="form-select" id="status" name="status"><option value="">All Statuses</option><option value="active" @selected(request('status') === 'active')>Active</option><option value="inactive" @selected(request('status') === 'inactive')>Inactive</option></select></div>
            <div class="col-12 col-xl-4 ms-xl-auto d-flex flex-wrap justify-content-xl-end gap-2 filter-actions"><a href="{{ route('expense-heads.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-outline-secondary">Clear Filters</a><button class="btn btn-primary" type="submit"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filters</button></div>
        </form></div>
    </div>
    <x-directory-table title="Expense Head Directory" :records="$items" record-label="expense head" count-position="header-right">
        <thead><tr><th scope="col">Code</th><th scope="col">Name</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($items as $item)
            <tr @class(['table-light' => $item->trashed()])><td class="fw-semibold">{{ $item->code }}</td><td>{{ $item->name }}</td><td>{{ $item->category ?: '—' }}</td><td>@if($item->trashed())<x-status-badge label="Deleted" />@else<x-status-badge :active="$item->is_active" />@endif</td><td class="text-end text-nowrap">@if($item->created_at)<span class="d-block">{{ $item->created_at->format(setting('date_format', 'd-m-Y')) }}</span><span class="text-secondary small"><i class="ti ti-clock me-1" aria-hidden="true"></i>{{ $item->created_at->format(setting('time_format', 'H:i')) }}</span>@else<span class="text-secondary">—</span>@endif</td><td class="text-end"><div class="action-group">
                @if($item->trashed())<form method="POST" action="{{ route('expense-heads.restore', $item->id) }}" data-confirm-restore="Restore this expense head?">@csrf<button type="submit" class="action-btn action-success" title="Restore Expense Head" aria-label="Restore {{ $item->name }}"><i class="ti ti-restore" aria-hidden="true"></i></button></form>
                @else<a href="{{ route('expense-heads.show', $item) }}" class="action-btn" title="View Expense Head" aria-label="View {{ $item->name }}"><i class="ti ti-eye" aria-hidden="true"></i></a><a href="{{ route('expense-heads.edit', $item) }}" class="action-btn" title="Edit Expense Head" aria-label="Edit {{ $item->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a><form method="POST" action="{{ route('expense-heads.destroy', $item) }}" data-confirm-delete="Delete this expense head?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Expense Head" aria-label="Delete {{ $item->name }}"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endif
            </div></td></tr>
        @empty<x-directory-empty columns="6" title="No Expense Heads Found" icon="ti-wallet-off">Adjust the filters or add an expense head.</x-directory-empty>@endforelse</tbody>
    </x-directory-table>
</div>
@endsection

@extends('layouts.app')
@section('title', $title)
@section('page-title', $title)
@section('content')
<div class="content"><x-page-header :title="$title"><x-slot:actions><a class="btn btn-primary" href="{{ route('academics.'.$kind.'.create') }}">Add record</a></x-slot:actions></x-page-header>
@include('partials.alerts')
<div class="card"><div class="table-responsive"><table class="table table-hover"><thead><tr><th scope="col">{{ in_array($kind, ['levels','faculties']) ? 'Name' : 'Title' }}</th>@if($kind === 'programs')<th>Code</th><th>Level</th><th>Faculty</th><th>Fee template</th>@endif @if(in_array($kind,['programs','fee-heads']))<th>Status</th>@endif <th scope="col" class="text-end">Actions</th></tr></thead><tbody>
@forelse($items as $item)<tr><td>{{ $item->name ?? $item->title }}</td>@if($kind === 'programs')<td>{{ $item->code ?? '—' }}</td><td>{{ $item->level?->name }}</td><td>{{ $item->faculty?->name ?? '—' }}</td><td>{{ $item->feeTemplate?->title ?? '—' }}</td>@endif @if(in_array($kind,['programs','fee-heads']))<td>{{ $item->is_active ? 'Active' : 'Inactive' }}</td>@endif<td><div class="action-group">
    <a href="{{ route('academics.'.$kind.'.edit', $item->id) }}" class="action-btn" title="Edit record" aria-label="Edit {{ $item->name ?? $item->title }}"><i class="ti ti-edit" aria-hidden="true"></i></a>
    <form method="POST" action="{{ route('academics.'.$kind.'.destroy', $item->id) }}" onsubmit="return confirm('Delete this record?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-btn action-danger" title="Delete record" aria-label="Delete {{ $item->name ?? $item->title }}"><i class="ti ti-trash" aria-hidden="true"></i></button>
    </form>
</div></td></tr>@empty<tr><td colspan="7">No records found.</td></tr>@endforelse
</tbody></table></div><div class="card-footer">{{ $items->links() }}</div></div></div>
@endsection

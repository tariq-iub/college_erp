@extends('layouts.app')
@section('title', 'Fee templates')
@section('page-title', 'Fee templates')
@section('content')
<div class="content"><x-page-header title="Fee templates"><x-slot:actions><a href="{{ route('academics.fee-templates.create') }}" class="btn btn-primary">Add fee template</a></x-slot:actions></x-page-header>@include('partials.alerts')<div class="card"><div class="table-responsive"><table class="table"><thead><tr><th>Title</th><th>Status</th><th>Fee heads</th><th scope="col" class="text-end">Actions</th></tr></thead><tbody>@forelse($templates as $template)<tr><td><a href="{{ route('academics.fee-templates.show',$template) }}">{{ $template->title }}</a></td><td>{{ $template->is_active ? 'Active' : 'Inactive' }}</td><td>{{ $template->heads_count }}</td><td><div class="action-group">
    <a href="{{ route('academics.fee-templates.show', $template) }}" class="action-btn" title="View fee template" aria-label="View {{ $template->title }}"><i class="ti ti-eye" aria-hidden="true"></i></a>
    <a href="{{ route('academics.fee-templates.edit', $template) }}" class="action-btn" title="Edit fee template" aria-label="Edit {{ $template->title }}"><i class="ti ti-edit" aria-hidden="true"></i></a>
    <form method="POST" action="{{ route('academics.fee-templates.destroy', $template) }}" onsubmit="return confirm('Delete this template?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="action-btn action-danger" title="Delete fee template" aria-label="Delete {{ $template->title }}"><i class="ti ti-trash" aria-hidden="true"></i></button>
    </form>
</div></td></tr>@empty<tr><td colspan="4">No fee templates found.</td></tr>@endforelse</tbody></table></div><div class="card-footer">{{ $templates->links() }}</div></div></div>
@endsection

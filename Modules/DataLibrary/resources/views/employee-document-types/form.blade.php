@extends('layouts.app')
@section('title', $item->exists ? 'Edit Employee Document' : 'Add Employee Document')
@section('content')
<div class="content">
    <x-page-header :title="$item->exists ? 'Edit Employee Document' : 'Add Employee Document'" />
    @include('partials.alerts')
    <form class="card" method="POST" action="{{ $item->exists ? route('employee-document-types.update', $item) : route('employee-document-types.store') }}">@csrf @if($item->exists) @method('PUT') @endif
        <div class="card-body">
            <div class="mb-3"><label class="form-label" for="title">Document Title</label><input id="title" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $item->title) }}" maxlength="255" required>@error('title')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="mb-3"><label class="form-label" for="sort_order">Sort Order</label><input type="number" id="sort_order" name="sort_order" min="0" max="4294967295" step="1" class="form-control @error('sort_order') is-invalid @enderror" value="{{ old('sort_order', $item->sort_order) }}" required>@error('sort_order')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <label class="form-label" for="is_active">Status</label><select class="form-select" id="is_active" name="is_active"><option value="1" @selected((string)old('is_active', $item->exists ? (int)$item->is_active : 1) === '1')>Active</option><option value="0" @selected((string)old('is_active', $item->exists ? (int)$item->is_active : 1) === '0')>Inactive</option></select>
        </div>
        <div class="card-footer d-flex gap-2"><button class="btn btn-primary" type="submit">Save Document</button><a class="btn btn-outline-secondary" href="{{ route('employee-document-types.index') }}">Cancel</a></div>
    </form>
</div>
@endsection

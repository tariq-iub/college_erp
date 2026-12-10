@extends('layouts.app')
@section('title', $item->exists ? 'Edit Expense Head' : 'Add Expense Head')
@section('content')
<div class="content">
    <x-page-header :title="$item->exists ? 'Edit Expense Head' : 'Add Expense Head'"><x-slot:actions><a href="{{ route('expense-heads.index') }}" class="btn btn-outline-secondary">Back to Expense Heads</a></x-slot:actions></x-page-header>
    @include('partials.alerts')
    <form class="card" method="POST" action="{{ $item->exists ? route('expense-heads.update', $item) : route('expense-heads.store') }}">@csrf @if($item->exists) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-0">Expense Head Details</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="code">Code</label><input id="code" name="code" class="form-control @error('code') is-invalid @enderror" value="{{ old('code', $item->code) }}" maxlength="255" required>@error('code')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-8"><label class="form-label" for="name">Name</label><input id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name', $item->name) }}" maxlength="255" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="category">Category</label><input id="category" name="category" class="form-control @error('category') is-invalid @enderror" value="{{ old('category', $item->category) }}" maxlength="255">@error('category')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label class="form-label" for="is_active">Status</label><select class="form-select @error('is_active') is-invalid @enderror" id="is_active" name="is_active" required><option value="1" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '1')>Active</option><option value="0" @selected((string) old('is_active', $item->exists ? (int) $item->is_active : 1) === '0')>Inactive</option></select>@error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="3" class="form-control @error('description') is-invalid @enderror">{{ old('description', $item->description) }}</textarea>@error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-12"><p class="text-secondary small mb-0">A matching expense ledger account is managed automatically.</p></div>
        </div></div>
        <div class="card-footer d-flex gap-2"><button class="btn btn-primary" type="submit">{{ $item->exists ? 'Update Expense Head' : 'Save Expense Head' }}</button><a class="btn btn-outline-secondary" href="{{ route('expense-heads.index') }}">Cancel</a></div>
    </form>
</div>
@endsection

@extends('layouts.app')
@php($editing = $institution->exists)
@section('title', $editing ? 'Edit Institution' : 'Create Institution')
@section('page-title', $editing ? 'Edit Institution' : 'Create Institution')
@section('content')
<div class="content">
    <x-page-header :title="$editing ? 'Edit Institution' : 'Create Institution'" subtitle="Maintain the institution's identity and contact details.">
        <x-slot:actions><a href="{{ route('institutions.index') }}" class="btn btn-outline-secondary">Back</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ $editing ? route('institutions.update', $institution) : route('institutions.store') }}">
        @csrf
        @if ($editing) @method('PUT') @endif
        <div class="card" style="max-width: 900px"><div class="card-body"><div class="row g-3">
            @foreach (['code' => 'Code', 'name' => 'Name', 'email' => 'Email', 'phone' => 'Phone'] as $field => $label)
                <div class="col-md-6">
                    <label for="{{ $field }}" class="form-label">{{ $label }}{{ in_array($field, ['code', 'name']) ? ' *' : '' }}</label>
                    <input id="{{ $field }}" name="{{ $field }}" type="{{ $field === 'email' ? 'email' : 'text' }}" class="form-control @error($field) is-invalid @enderror" value="{{ old($field, $institution->$field) }}" @required(in_array($field, ['code', 'name']))>
                    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            @endforeach
            <div class="col-12"><label for="address" class="form-label">Address</label><textarea id="address" name="address" class="form-control @error('address') is-invalid @enderror">{{ old('address', $institution->address) }}</textarea>@error('address')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            <div class="col-md-6"><label for="is_active" class="form-label">Status *</label><select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required><option value="1" @selected((string) old('is_active', $institution->exists ? (int) $institution->is_active : 1) === '1')>Active</option><option value="0" @selected((string) old('is_active', $institution->exists ? (int) $institution->is_active : 1) === '0')>Inactive</option></select>@error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
        </div></div><div class="card-footer d-flex flex-wrap justify-content-end gap-2"><a href="{{ route('institutions.index') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary">{{ $editing ? 'Save Changes' : 'Create Institution' }}</button></div></div>
    </form>
</div>
@endsection

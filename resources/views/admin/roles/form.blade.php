@extends('layouts.app')

@php($editing = $role->exists)

@section('title', $editing ? 'Edit Role' : 'New Role')
@section('page-title', $editing ? 'Edit Role' : 'New Role')

@section('content')
<div class="content">
    <x-page-header
        :title="$editing ? 'Edit Role' : 'Create Role'"
        :subtitle="$editing ? 'Update this role definition and availability.' : 'Define a reusable role for user and menu access.'">
        <x-slot:actions>
            <a href="{{ $editing ? route('admin.roles.show', $role) : route('admin.roles.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ $editing ? route('admin.roles.update', $role) : route('admin.roles.store') }}" novalidate>
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div class="card" style="max-width: 900px;">
            <div class="card-header">
                <h2 class="fs-17 mb-1">Role details</h2>
                <p class="text-secondary small mb-0">Use a stable slug because authorization rules can reference it.</p>
            </div>
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Role name <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="name"
                               name="name"
                               type="text"
                               class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $role->name) }}"
                               required>
                        @error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="slug" class="form-label">Slug <span class="text-danger" aria-hidden="true">*</span></label>
                        <input id="slug"
                               name="slug"
                               type="text"
                               class="form-control @error('slug') is-invalid @enderror"
                               value="{{ old('slug', $role->slug) }}"
                               placeholder="finance-officer"
                               required>
                        <div class="form-text">Letters, numbers, dashes, and underscores only.</div>
                        @error('slug')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-12">
                        <label for="description" class="form-label">Description</label>
                        <textarea id="description"
                                  name="description"
                                  class="form-control @error('description') is-invalid @enderror"
                                  rows="4"
                                  placeholder="Describe this role's responsibilities and scope.">{{ old('description', $role->description) }}</textarea>
                        @error('description')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label for="is_active" class="form-label">Role status <span class="text-danger" aria-hidden="true">*</span></label>
                        <select id="is_active" name="is_active" class="form-select @error('is_active') is-invalid @enderror" required>
                            <option value="1" @selected((string) old('is_active', $role->is_active ?? true) === '1')>Active</option>
                            <option value="0" @selected((string) old('is_active', $role->is_active ?? true) === '0')>Inactive</option>
                        </select>
                        <div class="form-text">Inactive roles contribute no effective access.</div>
                        @error('is_active')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ $editing ? route('admin.roles.show', $role) : route('admin.roles.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>{{ $editing ? 'Save changes' : 'Create role' }}
                </button>
            </div>
        </div>
    </form>
</div>
@endsection

@extends('layouts.app')

@section('title', 'Edit Designation')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Edit Designation</h4>
                <small class="text-muted">Update designation details</small>
            </div>
            <a href="{{ route('designations.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-1"></i> Back to List
            </a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('designations.update', $designation) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="title" class="form-label">Designation Title <span class="text-danger">*</span></label>
                            <input type="text"
                                   id="title"
                                   name="title"
                                   value="{{ old('title', $designation->title) }}"
                                   class="form-control @error('title') is-invalid @enderror"
                                   required>
                            @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="code" class="form-label">Code</label>
                            <input type="text"
                                   id="code"
                                   name="code"
                                   value="{{ old('code', $designation->code) }}"
                                   class="form-control @error('code') is-invalid @enderror">
                            @error('code')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="scale" class="form-label">Grade / Scale</label>
                            <select id="scale"
                                    name="scale"
                                    class="form-select @error('scale') is-invalid @enderror">
                                <option value="">Select Scale</option>
                                @for ($i = 1; $i <= 22; $i++)
                                    <option value="{{ $i }}" @selected(old('scale', $designation->scale) == $i)>
                                        {{ $i }}
                                    </option>
                                @endfor
                            </select>
                            @error('scale')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description"
                                      name="description"
                                      rows="3"
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description', $designation->description) }}</textarea>
                            @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <div class="form-check form-switch">
                                <input class="form-check-input"
                                       type="checkbox"
                                       role="switch"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                        @checked(old('is_active', $designation->is_active))>
                                <label class="form-check-label" for="is_active">Active</label>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Designation</button>
                        <a href="{{ route('designations.index') }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
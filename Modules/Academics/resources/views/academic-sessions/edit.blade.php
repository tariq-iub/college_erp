
@extends('layouts.app')

@section('title', 'Edit Academic Session')
@section('page-title', 'Edit Academic Session')

@section('content')
<div class="content">

    <x-page-header
        title="Edit Academic Session"
        subtitle="Update academic session information."
    />

    @include('partials.alerts')

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Update Session Information</h5>
        </div>

        <form method="POST"
              action="{{ route('sessions.update', $academicSession) }}">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row g-3">

                    <div class="col-md-6">
                        <label class="form-label">Session Name <span class="text-danger">*</span></label>
                        <input type="text"
                               name="name"
                               class="form-control"
                               maxlength="50"
                               value="{{ old('name', $academicSession->name) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Session Code <span class="text-danger">*</span></label>
                        <input type="text"
                               name="code"
                               class="form-control"
                               maxlength="50"
                               value="{{ old('code', $academicSession->code) }}"
                               required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="intake_type">Intake Type</label>
                        <select id="intake_type" name="intake_type" class="form-select @error('intake_type') is-invalid @enderror">
                            <option value="">Not Set</option>
                            @foreach(\Modules\Academics\Models\AcademicSession::INTAKE_TYPES as $value => $label)
                                <option value="{{ $value }}" @selected(old('intake_type', $academicSession->intake_type) === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error('intake_type')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Start Date</label>
                        <input type="date"
                               name="start_date"
                               class="form-control"
                               value="{{ old('start_date', $academicSession->start_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">End Date</label>
                        <input type="date"
                               name="end_date"
                               class="form-control"
                               value="{{ old('end_date', $academicSession->end_date?->format('Y-m-d')) }}">
                    </div>

                    <div class="col-md-6">
                        <div class="form-check form-switch mt-2">
                            <input type="hidden" name="is_current" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_current"
                                   value="1"
                                   id="is_current"
                                   @checked(old('is_current', $academicSession->is_current))>

                            <label class="form-check-label" for="is_current">
                                Set as Current Session
                            </label>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="form-check form-switch mt-2">
                            <input type="hidden" name="is_active" value="0">

                            <input class="form-check-input"
                                   type="checkbox"
                                   name="is_active"
                                   value="1"
                                   id="is_active"
                                   @checked(old('is_active', $academicSession->is_active))>

                            <label class="form-check-label" for="is_active">
                                Active Session
                            </label>
                        </div>
                    </div>

                </div>
            </div>

            <div class="card-footer d-flex justify-content-between">

                <a href="{{ route('sessions.index') }}"
                   class="btn btn-outline-secondary">
                    Cancel
                </a>

                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy"></i>
                    Update Session
                </button>

            </div>
        </form>
    </div>

</div>
@endsection

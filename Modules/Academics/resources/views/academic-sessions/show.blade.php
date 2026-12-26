
@extends('layouts.app')

@section('title', 'Academic Session Details')
@section('page-title', 'Academic Session Details')

@section('content')
<div class="content">

    <x-page-header
        title="Academic Session Details"
        subtitle="View complete academic session information."
    />

    @include('partials.alerts')

    <div class="card">

        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Session Information</h5>

            <a href="{{ route('sessions.edit', $academicSession) }}"
               class="btn btn-primary btn-sm">
                <i class="ti ti-edit"></i> Edit Session
            </a>
        </div>

        <div class="card-body">

            <div class="row g-4">

                <div class="col-md-6">
                    <label class="text-muted">Session Name</label>
                    <h6>{{ $academicSession->name }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Session Code</label>
                    <h6>{{ $academicSession->code }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Intake Type</label>
                    <h6>{{ \Modules\Academics\Models\AcademicSession::INTAKE_TYPES[$academicSession->intake_type] ?? 'Not Set' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Start Date</label>
                    <h6>{{ $academicSession->start_date?->format(setting('date_format', 'd-m-Y')) ?? 'Not Set' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">End Date</label>
                    <h6>{{ $academicSession->end_date?->format(setting('date_format', 'd-m-Y')) ?? 'Not Set' }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Current Session</label>
                    <div>
                        @if($academicSession->is_current)
                            <span class="badge bg-success">Current Session</span>
                        @else
                            <span class="badge bg-secondary">Not Current</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Status</label>
                    <div>
                        @if($academicSession->is_active)
                            <span class="badge bg-success">Active</span>
                        @else
                            <span class="badge bg-danger">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Created At</label>
                    <h6>{{ $academicSession->created_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</h6>
                </div>

                <div class="col-md-6">
                    <label class="text-muted">Last Updated</label>
                    <h6>{{ $academicSession->updated_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</h6>
                </div>

            </div>

        </div>

        <div class="card-footer">
            <a href="{{ route('sessions.index') }}"
               class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left"></i> Back to Sessions
            </a>
        </div>

    </div>

</div>
@endsection

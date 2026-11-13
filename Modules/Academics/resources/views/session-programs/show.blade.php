@extends('layouts.app')

@section('title', 'Session Program Details')
@section('page-title', 'Session Program Details')

@section('content')
    <div class="content">

        <x-page-header
                title="Session Program Details"
                subtitle="View complete session program assignment information."
        />

        @include('partials.alerts')

        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Session Program Information</h5>

                <a href="{{ route('session-programs.edit', $sessionProgram) }}"
                   class="btn btn-primary btn-sm">
                    <i class="ti ti-edit"></i> Edit Session Program
                </a>
            </div>

            <div class="card-body">

                <div class="row g-4">

                    <div class="col-md-6">
                        <label class="text-muted">Academic Session</label>
                        <h6>{{ $sessionProgram->academicSession->name ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Session Code</label>
                        <h6>{{ $sessionProgram->academicSession->code ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Program</label>
                        <h6>{{ $sessionProgram->program->title ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Program Code</label>
                        <h6>{{ $sessionProgram->program->code ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Session Start Date</label>
                        <h6>{{ $sessionProgram->academicSession?->start_date?->format('d F Y') ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Session End Date</label>
                        <h6>{{ $sessionProgram->academicSession?->end_date?->format('d F Y') ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Status</label>
                        <div>
                            @if($sessionProgram->is_active)
                                <span class="badge bg-success">Active</span>
                            @else
                                <span class="badge bg-danger">Inactive</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Created At</label>
                        <h6>{{ $sessionProgram->created_at?->format('d M Y, h:i A') }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Last Updated</label>
                        <h6>{{ $sessionProgram->updated_at?->format('d M Y, h:i A') }}</h6>
                    </div>

                </div>

            </div>

            <div class="card-footer">
                <a href="{{ route('session-programs.index') }}"
                   class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left"></i> Back to Session Programs
                </a>
            </div>

        </div>

    </div>
@endsection
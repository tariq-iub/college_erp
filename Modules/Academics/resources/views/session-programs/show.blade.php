@extends('layouts.app')

@section('title', 'Session Program Details')
@section('page-title', 'Session Program Details')

@section('content')
    <div class="content">

        <x-page-header
                title="Session Program Details"
                subtitle="View complete session program assignment information."
                :show-deleted="true"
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
                        <label class="text-muted">Affiliated University</label>
                        <h6>{{ $sessionProgram->university->name ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Filled / Allowed Seats</label>
                        <h6>{{ $occupiedSeats }} / {{ $sessionProgram->allowed_seats }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Session Start Date</label>
                        <h6>{{ $sessionProgram->academicSession?->start_date?->format(setting('date_format', 'd-m-Y')) ?? 'Not Set' }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Session End Date</label>
                        <h6>{{ $sessionProgram->academicSession?->end_date?->format(setting('date_format', 'd-m-Y')) ?? 'Not Set' }}</h6>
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
                        <h6>{{ $sessionProgram->created_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</h6>
                    </div>

                    <div class="col-md-6">
                        <label class="text-muted">Last Updated</label>
                        <h6>{{ $sessionProgram->updated_at?->format(setting('date_format', 'd-m-Y').', '.setting('time_format', 'H:i')) }}</h6>
                    </div>

                    <div class="col-12">
                        <label class="text-muted">Remarks / Description</label>
                        <p class="mb-0">{{ $sessionProgram->remarks ?: 'No remarks provided.' }}</p>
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

        @include('academics::affiliation-records.history')

        @if ($letter = $sessionProgram->getFirstMedia())
            <section class="card">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <h2 class="fs-5 mb-0">Affiliation or Renewal Letter</h2>
                    <a href="{{ $letter->url }}" target="_blank" rel="noopener" class="btn btn-outline-primary">
                        <i class="ti ti-external-link me-2" aria-hidden="true"></i>Open Full Size
                    </a>
                </div>
                <div class="card-body bg-light text-center">
                    @if ($letter->isPdf())
                        <iframe src="{{ $letter->url }}" title="Affiliation or renewal letter" class="w-100 rounded border bg-white" style="height: 85vh;"></iframe>
                    @else
                    <a href="{{ $letter->url }}" target="_blank" rel="noopener" aria-label="Open letter image at full size">
                        <img src="{{ $letter->url }}" alt="Affiliation or renewal letter" class="img-fluid rounded border bg-white p-2" style="max-height: 85vh; width: auto;">
                    </a>
                    @endif
                </div>
            </section>
        @endif

        @if (($previousLetters = $sessionProgram->media->where('collection_name', $sessionProgram::PREVIOUS_LETTERS)->sortByDesc('id'))->isNotEmpty())
            <section class="card">
                <div class="card-header"><h2 class="fs-5 mb-0">Previous Letters</h2></div>
                <ul class="list-group list-group-flush">
                    @foreach ($previousLetters as $previous)
                        <li class="list-group-item"><a href="{{ $previous->url }}" target="_blank" rel="noopener">Letter Added {{ $previous->created_at ? format_date($previous->created_at) : '' }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endif

    </div>
@endsection
@extends('layouts.app')

@section('title', 'Admission Inquiry Details')
@section('page-title', 'Admission Inquiry Details')

@section('content')
    <div class="content">
        <x-page-header title="Admission Inquiry Details" :subtitle="$admissionInquiry->student_name">
            <x-slot:actions>
                <a href="{{ route('admission-inquiries.index') }}" class="btn btn-outline-secondary">
                    <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Admission Inquiries
                </a>
                @if (auth()->user()->canAccessRoute('admission-applications.create'))
                    <a href="{{ route('admission-applications.create', ['inquiry' => $admissionInquiry->id]) }}" class="btn btn-primary"><i class="ti ti-user-plus me-2" aria-hidden="true"></i>Start Application</a>
                @endif
                <a href="{{ route('admission-inquiries.edit', $admissionInquiry) }}" class="btn btn-outline-primary">
                    <i class="ti ti-edit me-2" aria-hidden="true"></i>Edit Inquiry
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <div class="row g-4">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Inquiry Information</h2>
                    </div>
                    <div class="card-body">
                        <div class="row g-4">
                            <div class="col-md-6">
                                <label class="text-muted d-block">Student Name</label>
                                <h6 class="mb-0">{{ $admissionInquiry->student_name }}</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block">Father Name</label>
                                <h6 class="mb-0">{{ $admissionInquiry->father_name }}</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block">CNIC</label>
                                <h6 class="mb-0">{{ $admissionInquiry->cnic }}</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block">Contact Number</label>
                                <h6 class="mb-0">{{ $admissionInquiry->contact_number }}</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block">Email Address</label>
                                <h6 class="mb-0">{{ $admissionInquiry->email ?: '—' }}</h6>
                            </div>
                            <div class="col-md-6">
                                <label class="text-muted d-block">Created At</label>
                                <h6 class="mb-0">{{ $admissionInquiry->created_at?->format(setting('date_format', 'd-m-Y') . ', ' . setting('time_format', 'H:i')) ?? '—' }}</h6>
                            </div>
                            <div class="col-12">
                                <label class="text-muted d-block">Address</label>
                                <p class="mb-0">{{ $admissionInquiry->address ?: '—' }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('admission-inquiries.index') }}" class="btn btn-outline-secondary">
                            <i class="ti ti-arrow-left me-1" aria-hidden="true"></i>Back to Admission Inquiries
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                @if ($admissionInquiry->applications->isNotEmpty())
                    <div class="card mb-4">
                        <div class="card-header"><h2 class="fs-17 mb-0">Applications</h2></div>
                        <ul class="list-group list-group-flush">
                            @foreach ($admissionInquiry->applications as $application)
                                <li class="list-group-item d-flex justify-content-between align-items-center gap-2">
                                    @if (auth()->user()->canAccessRoute('admission-applications.show'))<a href="{{ route('admission-applications.show', $application) }}">{{ format_date($application->created_at) }}</a>@else<span>{{ format_date($application->created_at) }}</span>@endif
                                    <x-status-badge :active="$application->badge()" :label="$application->label()" />
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="card mb-4">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Academic Session</h2>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="text-muted d-block">Session Name</label>
                            <h6 class="mb-0">{{ $admissionInquiry->session?->name ?? '—' }}</h6>
                        </div>
                        <div class="mb-3">
                            <label class="text-muted d-block">Session Code</label>
                            <h6 class="mb-0">{{ $admissionInquiry->session?->code ?? '—' }}</h6>
                        </div>
                        <div>
                            <label class="text-muted d-block">Session Dates</label>
                            <h6 class="mb-0">
                                @if ($admissionInquiry->session?->start_date || $admissionInquiry->session?->end_date)
                                    {{ $admissionInquiry->session?->start_date?->format(setting('date_format', 'd-m-Y')) ?? '—' }}
                                    to
                                    {{ $admissionInquiry->session?->end_date?->format(setting('date_format', 'd-m-Y')) ?? '—' }}
                                @else
                                    —
                                @endif
                            </h6>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h2 class="fs-17 mb-0">Interested Programs</h2>
                    </div>
                    <div class="card-body">
                        @forelse ($admissionInquiry->programs as $program)
                            <div @class(['d-flex align-items-start gap-2', 'border-bottom pb-2 mb-2' => ! $loop->last])>
                                <i class="ti ti-book text-primary mt-1" aria-hidden="true"></i>
                                <div>
                                    <div class="fw-semibold">{{ $program->title }}</div>
                                    @if ($program->code)
                                        <span class="small text-muted">{{ $program->code }}</span>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <p class="text-secondary mb-0">No programs selected.</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

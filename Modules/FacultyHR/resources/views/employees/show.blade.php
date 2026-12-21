@extends('layouts.app')

@section('title', $employee->name)

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Employee Profile</h4>
                <small class="text-muted">HR record for {{ $employee->name }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('facultyhr.edit', $employee) }}" class="btn btn-warning">
                    <i class="fas fa-edit me-1"></i> Edit Profile
                </a>
                <a href="{{ route('facultyhr.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <div class="row g-4">
            {{-- Left Column: Summary & Picture --}}
            <div class="col-lg-4">
                <div class="card shadow-sm text-center">
                    <div class="card-body py-4">
                        @if ($employee->photo_url)
                            <img src="{{ $employee->photo_url }}"
                                 alt="{{ $employee->name }}"
                                 class="rounded-circle border mb-3"
                                 style="width: 130px; height: 130px; object-fit: cover;">
                        @else
                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center border mb-3"
                                 style="width: 130px; height: 130px; font-size: 2.2rem;">
                                {{ strtoupper(substr($employee->name, 0, 2)) }}
                            </div>
                        @endif

                        <h5 class="mb-1">{{ $employee->name }}</h5>
                        <p class="text-muted mb-2">
                            {{ $employee->designation->title ?? 'Unassigned Designation' }}
                            @if ($employee->designation?->scale)
                                <span class="badge bg-light text-dark border ms-1">Scale {{ $employee->designation->scale }}</span>
                            @endif
                        </p>

                        @php
                            $badgeColor = match($employee->status) {
                                'active' => 'success',
                                'on_leave' => 'warning',
                                default => 'secondary',
                            };
                        @endphp
                        <span class="badge bg-{{ $badgeColor }} px-3 py-2">
                        {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                    </span>

                        <hr class="my-4">

                        <div class="text-start small">
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Employee ID:</span>
                                <span class="fw-semibold">{{ $employee->employee_code }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Department:</span>
                                <span class="fw-semibold">{{ $employee->department ?? '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Employment Type:</span>
                                <span class="fw-semibold text-capitalize">{{ $employee->employment_type }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Joining Date:</span>
                                <span class="fw-semibold">{{ $employee->joining_date ? $employee->joining_date->format(setting('date_format', 'd-m-Y')) : '—' }}</span>
                            </div>
                            <div class="d-flex justify-content-between py-1">
                                <span class="text-muted">Basic Salary:</span>
                                <span class="fw-semibold">{{ $employee->basic_salary ? format_currency($employee->basic_salary) : '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Right Column: Detailed Info --}}
            <div class="col-lg-8">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-semibold">Personal & Contact Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Full Name</label>
                                <div class="fw-semibold">{{ $employee->name }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Father / Guardian Name</label>
                                <div class="fw-semibold">{{ $employee->father_name ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">CNIC</label>
                                <div class="fw-semibold">{{ $employee->cnic ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Gender</label>
                                <div class="fw-semibold text-capitalize">{{ $employee->gender ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Date of Birth</label>
                                <div class="fw-semibold">{{ $employee->date_of_birth ? $employee->date_of_birth->format(setting('date_format', 'd-m-Y')) : '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Email Address</label>
                                <div class="fw-semibold">{{ $employee->email }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Phone Number</label>
                                <div class="fw-semibold">{{ $employee->phone ?? '—' }}</div>
                            </div>
                            <div class="col-12">
                                <label class="small text-muted d-block">Address</label>
                                <div class="fw-semibold">{{ $employee->address ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Academic & Service Information</div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Designation</label>
                                <div class="fw-semibold">{{ $employee->designation->title ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Grade / Scale</label>
                                <div class="fw-semibold">{{ $employee->designation?->scale ? 'Scale ' . $employee->designation->scale : '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Department</label>
                                <div class="fw-semibold">{{ $employee->department ?? '—' }}</div>
                            </div>
                            <div class="col-md-6">
                                <label class="small text-muted d-block">Highest Qualification</label>
                                <div class="fw-semibold">{{ $employee->qualification ?? '—' }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
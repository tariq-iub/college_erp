@extends('layouts.app')

@section('title', 'Student Details')
@section('page-title', 'Student Details')

@section('content')
    <div class="content">
        <x-page-header title="Student Profile: {{ trim($student->first_name . ' ' . $student->last_name) }}">
            <x-slot:actions>
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary me-2">
                    <i class="ti ti-arrow-left me-1"></i> Back to List
                </a>
                <a href="{{ route('students.edit', $student->id) }}" class="btn btn-primary">
                    <i class="ti ti-edit me-1"></i> Edit Student
                </a>
            </x-slot:actions>
        </x-page-header>

        @include('partials.alerts')

        <div class="row g-4">
            <!-- Personal Info & Profile Picture -->
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            @if($student->getFirstMediaUrl())
                                <img src="{{ $student->getFirstMediaUrl() }}" alt="Profile Picture"
                                    class="rounded-circle img-thumbnail"
                                    style="width: 150px; height: 150px; object-fit: cover;">
                            @else
                                <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center text-secondary"
                                    style="width: 150px; height: 150px;">
                                    <i class="ti ti-user fs-1"></i>
                                </div>
                            @endif
                        </div>
                        <h4 class="mb-1">{{ trim($student->first_name . ' ' . $student->last_name) }}</h4>
                        <p class="text-muted mb-3">Father: {{ $student->father_name }}</p>
                        <x-status-badge :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)" :label="ucfirst($student->status)" />
                    </div>

                    <ul class="list-group list-group-flush border-top">
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">CNIC / B-Form</span>
                            <span class="fw-medium">{{ $student->cnic }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Gender</span>
                            <span class="fw-medium">{{ $student->gender }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Date of Birth</span>
                            <span class="fw-medium">{{ $student->dob?->format('d M Y') ?? '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Domicile</span>
                            <span class="fw-medium">{{ $student->domicile_title ?: '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Religion</span>
                            <span class="fw-medium">{{ $student->religion_title }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Blood Group</span>
                            <span class="fw-medium">{{ $student->blood_group ?? '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Phone</span>
                            <span class="fw-medium">{{ $student->contact_no ?: '—' }}</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between">
                            <span class="text-muted">Email</span>
                            <span class="fw-medium">{{ $student->email ?: '—' }}</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Academic Records & Addresses -->
            <div class="col-lg-8">
                <div class="card mb-4">
                    <div class="card-header">
                        <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Academic Records & Documents</h5>
                                <span class="meta-chip d-flex justify-content-end align-items-center mt-2">{{ $student->academics->count() }} Records</span>
                            </div>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Degree Level</th>
                                        <th>Board / University</th>
                                        <th>Year</th>
                                        <th>Roll No</th>
                                        <th>Marks</th>
                                        <th>%</th>
                                        <th>Document</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($student->academics as $academic)
                                        <tr>
                                            <td>{{ $academic->degree_level }}</td>
                                            <td>{{ $academic->board_university }}</td>
                                            <td>{{ $academic->passing_year }}</td>
                                            <td>{{ $academic->roll_no }}</td>
                                            <td>{{ $academic->obtained_marks }} / {{ $academic->total_marks }}</td>
                                            <td>{{ $academic->percentage }}%</td>
                                            <td>
                                                @if($academic->getFirstMediaUrl())
                                                    <a href="{{ $academic->getFirstMediaUrl() }}" target="_blank"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="ti ti-file-text me-1"></i> View Doc
                                                    </a>
                                                @else
                                                    <span class="text-muted small">No File</span>
                                                @endif
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center text-muted py-3">No academic records found.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                @if ($tests_history)
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="d-flex justify-content-between align-items-center">
                                <h5 class="card-title mb-0">Admission Test Records</h5>
                                <span class="meta-chip d-flex justify-content-end align-items-center mt-2">{{ $testCount }} Test</span>
                            </div>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-striped align-middle mb-0">
                                    <thead>
                                        <tr>
                                            <th>Session</th>
                                            <th>Session Program</th>
                                            <th>Test Title</th>
                                            <th>Roll No</th>
                                            <th>Obtaion Marks</th>
                                            <th>Total Marks</th>
                                            <th>Status</th>
                                            <th>Test Date</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($tests_history as $test)
                                            <tr>
                                                <td>{{ $test->session_title }}</td>
                                                <td>{{ $test->session_programs }}</td>
                                                <td>{{ $test->test_title }}</td>
                                                <td>{{ $test->roll_no }}</td>
                                                <td>{{ $test->obtained_marks }}</td>
                                                <td>{{ $test->total_marks }}</td>
                                                <td>
                                                    @if($test->status)
                                                        <span class="badge bg-success">Passed</span>
                                                    @else
                                                        <span class="badge bg-danger">Failed</span>
                                                    @endif
                                                </td>
                                                <td>{{ \Carbon\Carbon::parse($test->test_date)->format('Y-m-d') }}</td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="8" class="text-center text-muted py-3">No admission test records found.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header">
                        <h5 class="card-title mb-0">Addresses & Emergency Contact</h5>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @forelse($student->addresses as $address)
                                <div class="col-md-6">
                                    <div class="border rounded p-3 h-100 bg-light">
                                        <h6 class="text-capitalize fw-bold text-primary mb-2">{{ $address->address_type }}
                                            Address</h6>
                                        <p class="mb-1 text-dark">{{ $address->address_line }}</p>
                                        @if($address->mis_city_id && isset($cities[$address->mis_city_id]))
                                            <span class="badge bg-secondary">{{ $cities[$address->mis_city_id] }}</span>
                                        @endif
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-muted">No addresses recorded.</div>
                            @endforelse
                        </div>

                        <hr class="my-4">

                        <h6 class="fw-bold mb-3">Emergency Contact Info</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <span class="text-muted d-block">Contact Person Name</span>
                                <span class="fw-medium">{{ $student->emergency_contact_name ?? '—' }}</span>
                            </div>
                            <div class="col-md-6">
                                <span class="text-muted d-block">Emergency Phone</span>
                                <span class="fw-medium">{{ $student->emergency_contact_phone ?? '—' }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
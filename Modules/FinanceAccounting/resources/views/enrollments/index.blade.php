@extends('layouts.app')

@section('title', 'Student Program Enrollments')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Student Program Enrollments</h4>
                <small class="text-muted">Manage student registrations, roll numbers, and assigned fee packages</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Fee Challans</a>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Payments</a>
                <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Register Student
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <form method="GET" action="{{ route('enrollments.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search by Reg No, Roll No, or Student Name...">
                    </div>
                    <div class="col-md-4">
                        <select name="session_program_id" class="form-select form-select-sm">
                            <option value="">All Session Programs</option>
                            @foreach ($sessionPrograms as $sp)
                                <option value="{{ $sp->id }}" @selected(request('session_program_id') == $sp->id)>
                                    {{ $sp->academicSession?->name }} — {{ $sp->program?->title }} ({{ $sp->university?->name }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                            <option value="frozen" @selected(request('status') === 'frozen')>Frozen</option>
                            <option value="dropped" @selected(request('status') === 'dropped')>Dropped</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                        @if(request()->hasAny(['search', 'session_program_id', 'status']))
                            <a href="{{ route('enrollments.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Reg. No / Roll No</th>
                            <th>Student</th>
                            <th>Session & Program</th>
                            <th>Net Fee</th>
                            <th>Paid / Balance</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr>
                                <td>
                                    <div class="fw-semibold">{{ $enrollment->registration_no }}</div>
                                    <small class="text-muted">Roll: {{ $enrollment->roll_no }}</small>
                                </td>
                                <td>
                                    <a href="{{ route('enrollments.show', $enrollment) }}" class="fw-semibold text-decoration-none text-dark">
                                        {{ $enrollment->student?->name }}
                                    </a>
                                    <div class="small text-muted">{{ $enrollment->enrollment_date->format('d M, Y') }}</div>
                                </td>
                                <td>
                                    <div>{{ $enrollment->sessionProgram?->program?->title }}</div>
                                    <small class="text-muted">{{ $enrollment->sessionProgram?->academicSession?->name }}</small>
                                </td>
                                <td class="fw-semibold">{{ number_format($enrollment->feePackage?->net_amount ?? 0, 2) }}</td>
                                <td>
                                    <div class="text-success small">Paid: {{ number_format($enrollment->feePackage?->paid_amount ?? 0, 2) }}</div>
                                    <div class="text-danger small">Due: {{ number_format($enrollment->feePackage?->balance ?? 0, 2) }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-{{ $enrollment->status === 'active' ? 'success' : 'secondary' }}">
                                        {{ ucfirst($enrollment->status) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-sm btn-outline-info">Ledger</a>
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No student enrollments found.</td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($enrollments->hasPages())
                <div class="card-footer bg-white">{{ $enrollments->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
@endsection
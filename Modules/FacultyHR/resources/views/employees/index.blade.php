@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Employees Directory</h4>
                <small class="text-muted">Manage faculty and staff records, pictures, designations, and statuses</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('designations.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-id-badge me-1"></i> Designations
                </a>
                <a href="{{ route('facultyhr.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Employee
                </a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <form method="GET" action="{{ route('facultyhr.index') }}" class="row g-2 align-items-center">
                    <div class="col-md-4">
                        <input type="text"
                               name="search"
                               value="{{ request('search') }}"
                               class="form-control form-control-sm"
                               placeholder="Search by ID, name, CNIC, email, or department...">
                    </div>
                    <div class="col-md-3">
                        <select name="designation_id" class="form-select form-select-sm">
                            <option value="">All Designations</option>
                            @foreach ($designations as $designation)
                                <option value="{{ $designation->id }}" @selected(request('designation_id') == $designation->id)>
                                    {{ $designation->title }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="on_leave" @selected(request('status') === 'on_leave')>On Leave</option>
                            <option value="inactive" @selected(request('status') === 'inactive')>Inactive</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                        @if(request()->hasAny(['search', 'designation_id', 'status']))
                            <a href="{{ route('facultyhr.index') }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </div>

            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                        <tr>
                            <th>Employee</th>
                            <th>Employee ID</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Contact</th>
                            <th>Status</th>
                            <th class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($employees as $employee)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center gap-3">
                                        @if ($employee->photo_url)
                                            <img src="{{ $employee->photo_url }}"
                                                 alt="{{ $employee->name }}"
                                                 class="rounded-circle border"
                                                 style="width: 44px; height: 44px; object-fit: cover;">
                                        @else
                                            <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-flex align-items-center justify-content-center border"
                                                 style="width: 44px; height: 44px; font-size: 0.9rem;">
                                                {{ strtoupper(substr($employee->name, 0, 2)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <a href="{{ route('facultyhr.show', $employee) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $employee->name }}
                                            </a>
                                            <div class="small text-muted">{{ $employee->qualification ?? '' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold">{{ $employee->employee_code }}</td>
                                <td>{{ $employee->department ?? '—' }}</td>
                                <td>
                                    <div>{{ $employee->designation->title ?? 'Unassigned' }}</div>
                                    @if ($employee->designation?->scale)
                                        <small class="text-muted">Scale {{ $employee->designation->scale }}</small>
                                    @endif
                                </td>
                                <td>
                                    <div>{{ $employee->email }}</div>
                                    <small class="text-muted">{{ $employee->phone ?? '—' }}</small>
                                </td>
                                <td>
                                    @php
                                        $badgeColor = match($employee->status) {
                                            'active' => 'success',
                                            'on_leave' => 'warning',
                                            default => 'secondary',
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $badgeColor }}">
                                        {{ ucfirst(str_replace('_', ' ', $employee->status)) }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('facultyhr.show', $employee) }}" class="btn btn-sm btn-outline-info">View</a>
                                    <a href="{{ route('facultyhr.edit', $employee) }}" class="btn btn-sm btn-outline-warning">Edit</a>
                                    <form action="{{ route('facultyhr.destroy', $employee) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this employee record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">
                                    No employee records found.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            @if ($employees->hasPages())
                <div class="card-footer bg-white">
                    {{ $employees->withQueryString()->links() }}
                </div>
            @endif
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Employees')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Employees" subtitle="Manage faculty and staff records, pictures, designations, and statuses." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('designations.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-id-badge me-1"></i> Designations
                </a>
                <a href="{{ route('facultyhr.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Add Employee
                </a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
        @endif

        <x-directory-table title="Employee Directory" :records="$employees" record-label="employee">
            <x-slot:tools>
                <form method="GET" action="{{ route('facultyhr.index') }}" class="row g-2 align-items-center">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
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
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                        @if(request()->hasAny(['search', 'designation_id', 'status']))
                            <a href="{{ route('facultyhr.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </x-slot:tools>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Employee</th><th scope="col">Employee ID</th><th scope="col">Department</th><th scope="col">Designation</th><th scope="col">Contact</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($employees as $employee)
                            <tr @class(['table-light' => $employee->trashed()])>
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
                                            @if($employee->trashed())<span class="fw-semibold">{{ $employee->name }}</span>@else<a href="{{ route('facultyhr.show', $employee) }}" class="fw-semibold text-decoration-none text-dark">
                                                {{ $employee->name }}
                                            </a>@endif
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
                                    @if($employee->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$employee->status === 'active' ? true : ($employee->status === 'inactive' ? false : null)" :label="\Illuminate\Support\Str::headline($employee->status)" /> @endif
                                </td>
                                <td class="text-end">
                                    <div class="action-group">@if($employee->trashed())<form method="POST" action="{{ route('facultyhr.restore', $employee->id) }}" onsubmit="return confirm('Restore this employee?')">@csrf<button type="submit" class="action-btn action-success" title="Restore Employee" aria-label="Restore Employee"><i class="ti ti-restore" aria-hidden="true"></i></button></form>@else<a href="{{ route('facultyhr.show', $employee) }}" class="action-btn" title="View Employee" aria-label="View Employee"><i class="ti ti-eye" aria-hidden="true"></i></a>
                                    <a href="{{ route('facultyhr.edit', $employee) }}" class="action-btn" title="Edit Employee" aria-label="Edit Employee"><i class="ti ti-edit" aria-hidden="true"></i></a>
                                    <form action="{{ route('facultyhr.destroy', $employee) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Delete this employee record?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="action-btn action-danger" title="Delete Employee" aria-label="Delete Employee"><i class="ti ti-trash" aria-hidden="true"></i></button>
                                    </form>
                                    @endif</div>
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="7" title="No Employees Found" icon="ti-users-off">Adjust the filters to broaden your search.</x-directory-empty>
                        @endforelse
                        </tbody>
        </x-directory-table>
    </div>
@endsection

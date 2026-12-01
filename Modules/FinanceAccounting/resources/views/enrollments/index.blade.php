@extends('layouts.app')

@section('title', 'Student Program Enrollments')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Student Program Enrollments" subtitle="Manage student registrations, roll numbers, and assigned fee packages." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Fee Challans</a>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Payments</a>
                <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus me-1"></i> Register Student
                </a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <x-directory-table title="Enrollment Directory" :records="$enrollments" record-label="enrollment">
            <x-slot:tools>
                <form method="GET" action="{{ route('enrollments.index') }}" class="row g-2 align-items-center">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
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
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                        @if(request()->hasAny(['search', 'session_program_id', 'status']))
                            <a href="{{ route('enrollments.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-link text-decoration-none">Reset</a>
                        @endif
                    </div>
                </form>
            </x-slot:tools>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Reg. No / Roll No</th><th scope="col">Student</th><th scope="col">Session & Program</th><th scope="col">Net Fee</th><th scope="col">Paid / Balance</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr @class(['table-light' => $enrollment->trashed()])>
                                <td>
                                    <div class="fw-semibold">{{ $enrollment->registration_no }}</div>
                                    <small class="text-muted">Roll: {{ $enrollment->roll_no }}</small>
                                </td>
                                <td>
                                    @if($enrollment->trashed())<span class="fw-semibold">{{ trim(($enrollment->student?->first_name ?? '') . ' ' . ($enrollment->student?->last_name ?? '')) ?: '—' }}</span>@else<a href="{{ route('enrollments.show', $enrollment) }}" class="fw-semibold text-decoration-none text-dark">
                                        {{ trim(($enrollment->student?->first_name ?? '') . ' ' . ($enrollment->student?->last_name ?? '')) ?: '—' }}
                                    </a>@endif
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
                                    @if($enrollment->trashed()) <x-status-badge label="Deleted" /> @else <x-status-badge :active="$enrollment->status === 'active' ? true : null" :label="ucfirst($enrollment->status)" /> @endif
                                </td>
                                <td class="text-end">
                                    @unless($enrollment->trashed())<div class="action-group"><a href="{{ route('enrollments.show', $enrollment) }}" class="action-btn" title="View Ledger" aria-label="View Ledger"><i class="ti ti-eye" aria-hidden="true"></i></a>
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="action-btn" title="Edit Enrollment" aria-label="Edit Enrollment"><i class="ti ti-edit" aria-hidden="true"></i></a></div>@endunless
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="7" title="No Enrollments Found" icon="ti-users-off">Adjust the filters to broaden your search.</x-directory-empty>
                        @endforelse
                        </tbody>
        </x-directory-table>
    </div>
@endsection

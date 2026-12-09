@extends('layouts.app')

@section('title', 'Manage Fee Package')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Manage Fee Package" subtitle="Manage fee packages assigned to registered students.">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Fee Challans</a>
                <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Payments</a>
                <a href="{{ route('enrollments.create') }}" class="btn btn-primary">
                    <i class="ti ti-plus me-2"></i>Assign Fee Package
                </a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        <x-directory-table title="Fee Package Directory" :records="$enrollments" record-label="package">
            <x-slot:tools>
                <form method="GET" action="{{ route('enrollments.index') }}" class="d-flex flex-wrap align-items-center justify-content-end gap-2 ms-auto" role="search">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm w-auto" aria-label="Search Fee Packages" placeholder="Search by Reg No, Roll No, or Student Name...">
                        <select name="session_program_id" class="form-select form-select-sm w-auto" aria-label="Filter by Session Program">
                            <option value="">All Session Programs</option>
                            @foreach ($sessionPrograms as $sp)
                                <option value="{{ $sp->id }}" @selected(request('session_program_id') == $sp->id)>
                                    {{ $sp->academicSession?->name }} — {{ $sp->program?->title }} ({{ $sp->university?->name }})
                                </option>
                            @endforeach
                        </select>
                        <select name="status" class="form-select form-select-sm w-auto" aria-label="Filter by Status">
                            <option value="">All Statuses</option>
                            <option value="active" @selected(request('status') === 'active')>Active</option>
                            <option value="completed" @selected(request('status') === 'completed')>Completed</option>
                            <option value="frozen" @selected(request('status') === 'frozen')>Frozen</option>
                            <option value="dropped" @selected(request('status') === 'dropped')>Dropped</option>
                        </select>
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                </form>
            </x-slot:tools>
                        <thead class="table-light">
                        <tr>
                            <th scope="col">Student</th><th scope="col">Roll / Registration</th><th scope="col">Session & Program</th><th scope="col">Net Fee</th><th scope="col">Paid / Balance</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @forelse ($enrollments as $enrollment)
                            <tr @class(['table-light' => $enrollment->trashed()])>
                                <td>
                                    <div class="d-flex align-items-center gap-2">
                                        @if($enrollment->student?->getFirstMediaUrl())
                                            <img src="{{ $enrollment->student->getFirstMediaUrl() }}" alt="" class="rounded flex-shrink-0" style="width: 40px; height: 40px; object-fit: cover;">
                                        @else
                                            <span class="bg-light rounded d-inline-flex flex-shrink-0 align-items-center justify-content-center text-secondary" style="width: 40px; height: 40px;"><i class="ti ti-user" aria-hidden="true"></i></span>
                                        @endif
                                        <div>
                                            @if($enrollment->trashed())<span class="text-uppercase fw-bold">{{ trim(($enrollment->student?->first_name ?? '') . ' ' . ($enrollment->student?->last_name ?? '')) ?: '—' }}</span>@else<a href="{{ route('enrollments.show', $enrollment) }}" class="text-uppercase fw-bold text-decoration-none text-dark">
                                                {{ trim(($enrollment->student?->first_name ?? '') . ' ' . ($enrollment->student?->last_name ?? '')) ?: '—' }}
                                            </a>@endif
                                            <div class="small text-muted">{{ $enrollment->student?->cnic ?: '—' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-semibold">{{ $enrollment->college_roll_number ?: '—' }}</div>
                                    @if($enrollment->registration_no)<div class="small text-muted">Registration: {{ $enrollment->registration_no }}</div>@endif
                                    @if($enrollment->roll_no)<div class="small text-muted">Roll: {{ $enrollment->roll_no }}</div>@endif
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
                                    <a href="{{ route('enrollments.edit', $enrollment) }}" class="action-btn" title="Edit Fee Package" aria-label="Edit Fee Package"><i class="ti ti-edit" aria-hidden="true"></i></a></div>@endunless
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="7" title="No Enrollments Found" icon="ti-users-off">Adjust the filters to broaden your search.</x-directory-empty>
                        @endforelse
                        </tbody>
        </x-directory-table>
    </div>
@endsection

@extends('layouts.app')
@section('title', 'Admission Applications')
@section('page-title', 'Admission Applications')

@section('content')
<div class="content">
    <x-page-header title="Admission Applications" subtitle="Follow applicants from application to confirmed admission.">
        <x-slot:actions>
            <a href="{{ route('admission-applications.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Application</a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Applications</h2></div>
        <div class="card-body">
            <form method="GET" action="{{ route('admission-applications.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-3">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Name, CNIC, or Contact">
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="session_id" class="form-label">Academic Session</label>
                    <select id="session_id" name="session_id" class="form-select">
                        <option value="">All Sessions</option>
                        @foreach ($sessions as $id => $name)
                            <option value="{{ $id }}" @selected((int) ($filters['session_id'] ?? 0) === $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3">
                    <label for="status" class="form-label">Status</label>
                    <select id="status" name="status" class="form-select">
                        <option value="">All Statuses</option>
                        @foreach (\Modules\Admissions\Models\AdmissionApplication::STATUSES as $value => $label)
                            <option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6 col-xl-3 d-flex justify-content-xl-end gap-2 filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button>
                    <a href="{{ route('admission-applications.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <x-directory-table title="Application Directory" :records="$applications" record-label="application">
        <thead>
        <tr>
            <th scope="col">Applicant</th>
            <th scope="col">Contact</th>
            <th scope="col">Program</th>
            <th scope="col">Status</th>
            <th scope="col" class="text-end">Created</th>
            <th scope="col" class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($applications as $application)
            @php($offering = $offerings->get($application->session_program_id))
            <tr>
                <td><span class="fw-bold">{{ trim($application->student->first_name.' '.$application->student->last_name) }}</span><span class="d-block small text-muted">{{ $application->student->cnic }}</span></td>
                <td>{{ $application->student->contact_no ?: '—' }}</td>
                <td>{{ $offering?->program ?? '—' }}<span class="d-block small text-muted">{{ collect([$offering?->session, $offering?->university])->filter()->join(' · ') }}</span></td>
                <td>
                    <x-status-badge :active="$application->badge()" :label="$application->label()" />
                    @if ($application->status === 'offered' && $application->offer_expires_on)<span class="d-block small text-muted mt-1">Until {{ format_date($application->offer_expires_on) }}</span>@endif
                </td>
                <td class="text-end text-nowrap">{{ format_date($application->created_at) }}<span class="d-block small text-muted">{{ format_time($application->created_at) }}</span></td>
                <td class="text-end">
                    <div class="action-group">
                        <a href="{{ route('admission-applications.show', $application) }}" class="action-btn" title="View Application" aria-label="View Application"><i class="ti ti-eye" aria-hidden="true"></i></a>
                    </div>
                </td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Admission Applications Found" icon="ti-list-search" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

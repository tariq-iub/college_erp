@extends('layouts.app')
@section('title', 'Semester Enrollment')
@section('page-title', 'Semester Enrollment')

@section('content')
<div class="content">
    <x-page-header title="Semester Enrollment" subtitle="Record each student's semester, section, and courses, and promote students." />

    @include('partials.alerts')

    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Programs</h2></div>
        <div class="card-body">
            <form method="GET" action="{{ route('student-semesters.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-4">
                    <label for="search" class="form-label">Search</label>
                    <input id="search" type="search" name="search" value="{{ $filters['search'] ?? '' }}" class="form-control" placeholder="Program Title or Code">
                </div>
                <div class="col-md-6 col-xl-4">
                    <label for="session_id" class="form-label">Academic Session</label>
                    <select id="session_id" name="session_id" class="form-select">
                        <option value="">All Sessions</option>
                        @foreach ($sessions as $id => $name)
                            <option value="{{ $id }}" @selected((int) ($filters['session_id'] ?? 0) === $id)>{{ $name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-xl-4 d-flex justify-content-xl-end gap-2 filter-actions">
                    <button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button>
                    <a href="{{ route('student-semesters.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <x-directory-table title="Program Directory" :records="$programs" record-label="program">
        <thead>
        <tr>
            <th scope="col">Program</th>
            <th scope="col">University</th>
            <th scope="col" class="text-end">Active Students</th>
            <th scope="col">Current Semesters</th>
            <th scope="col" class="text-end">Actions</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($programs as $program)
            @php($count = $counts->get($program->id))
            <tr>
                <td><span class="fw-bold">{{ $program->program?->title ?? '—' }}</span><span class="d-block small text-muted">{{ $program->academicSession?->name }}</span></td>
                <td>{{ $program->university?->name ?? '—' }}</td>
                <td class="text-end">{{ $count?->students ?? 0 }}</td>
                <td>
                    <div class="d-flex flex-wrap gap-1">
                        @foreach ($count?->semesters ?? [] as $number => $total)<span class="meta-chip">Semester {{ $number }}: {{ $total }}</span>@endforeach
                        @if ($count?->not_started)<x-status-badge :active="false" :label="'Not Started: '.$count->not_started" />@endif
                        @unless ($count)—@endunless
                    </div>
                </td>
                <td class="text-end">
                    <div class="action-group">
                        <a href="{{ route('student-semesters.show', $program) }}" class="action-btn" title="Manage Students" aria-label="Manage Students"><i class="ti ti-users" aria-hidden="true"></i></a>
                    </div>
                </td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Programs Found" icon="ti-list-search" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Class Allocation')
@section('page-title', 'Class Allocation')

@section('content')
<div class="content">
    <x-page-header title="Class Allocation" subtitle="Decide who teaches each course, and when.">
        <x-slot:actions><a href="{{ route('teaching.classes.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Allocate Classes</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Classes</h2></div>
        <div class="card-body">
            <form method="GET" action="{{ route('teaching.classes.index') }}" class="row g-3 align-items-end">
                <div class="col-md-4"><label for="program_id" class="form-label">Program</label><select id="program_id" name="program_id" class="form-select"><option value="">All Programs</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></div>
                <div class="col-md-3"><label for="teacher_id" class="form-label">Teacher</label><select id="teacher_id" name="teacher_id" class="form-select"><option value="">All Teachers</option>@foreach ($teachers as $id => $name)<option value="{{ $id }}" @selected((int) ($filters['teacher_id'] ?? 0) === $id)>{{ $name }}</option>@endforeach</select></div>
                <div class="col-md-2"><label for="status" class="form-label">Status</label><select id="status" name="status" class="form-select"><option value="">All</option><option value="open" @selected(($filters['status'] ?? '') === 'open')>Open</option><option value="closed" @selected(($filters['status'] ?? '') === 'closed')>Closed</option></select></div>
                <div class="col-md-3 d-flex justify-content-md-end gap-2 filter-actions"><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button><a href="{{ route('teaching.classes.index') }}" class="btn btn-outline-secondary">Reset</a></div>
            </form>
        </div>
    </div>

    <x-directory-table title="Class Directory" :records="$classes" record-label="class">
        <thead><tr><th scope="col">Course</th><th scope="col">Students</th><th scope="col">Teacher</th><th scope="col">Periods</th><th scope="col">Dates</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($classes as $class)
            @php($detail = $details[$class->id])
            <tr>
                <td><span class="fw-bold">{{ $detail->code }}</span><span class="d-block small text-muted">{{ $detail->title }}</span></td>
                <td>{{ $detail->group }}<span class="d-block small text-muted">{{ $detail->program }}, {{ $detail->session }}</span></td>
                <td>{{ $detail->teacher }}</td>
                <td>{{ $class->slots->count() ?: '—' }}</td>
                <td class="text-nowrap">{{ format_date($class->starts_on) }}<span class="d-block small text-muted">to {{ format_date($class->ends_on) }}</span></td>
                <td><x-status-badge :active="$class->closed_at === null" :label="$class->closed_at ? 'Closed' : 'Open'" /></td>
                <td class="text-end"><div class="action-group">
                    @if (auth()->user()->canAccessRoute('teaching.my.show'))<a href="{{ route('teaching.my.show', $class) }}" class="action-btn" title="Open Class" aria-label="Open Class"><i class="ti ti-eye" aria-hidden="true"></i></a>@endif
                    <a href="{{ route('teaching.classes.edit', $class) }}" class="action-btn" title="Edit Class and Periods" aria-label="Edit Class and Periods"><i class="ti ti-edit" aria-hidden="true"></i></a>
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Classes Found" icon="ti-list-search" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

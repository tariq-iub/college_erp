@extends('layouts.app')
@section('title', $detail->code)
@section('page-title', 'My Classes')

@section('content')
<div class="content">
    <x-page-header :title="$detail->code.' — '.$detail->title" :subtitle="$detail->teacher.' · '.$detail->group">
        <x-slot:actions><a href="{{ route('student.classes.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to My Classes</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <x-directory-table title="Assessments" :records="$assessments" record-label="assessment" class="mb-4">
        <thead><tr><th scope="col">Assessment</th><th scope="col">Date or Deadline</th><th scope="col">My Work</th><th scope="col">Marks</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($assessments as $assessment)
            @php($work = $submissions->get($assessment->id))
            <tr>
                <td><span class="fw-bold">{{ $assessment->title }}</span><span class="d-block small text-muted">{{ $assessment::TYPES[$assessment->type] }}</span></td>
                <td class="text-nowrap">{{ $assessment->due_at ? format_date($assessment->due_at) : '—' }}@if ($assessment->due_at)<span class="d-block small text-muted">{{ format_time($assessment->due_at) }}</span>@endif</td>
                <td>{{ $assessment->mode === 'marks' ? 'Held in Class' : ($work?->submitted_at ? 'Submitted' : ($work?->started_at ? 'Started' : ($assessment->isOpen() && ! $class->closed_at ? 'To Do' : 'Not Submitted'))) }}</td>
                <td>@include('teaching::student.marks')</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('student.classes.assessments.show', [$class, $assessment]) }}" class="action-btn" title="Open Assessment" aria-label="Open Assessment"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="5" title="No Assessments Yet" icon="ti-clipboard-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="Course Materials" :records="$class->materials" record-label="material" class="mb-4">
        <thead><tr><th scope="col">Material</th><th scope="col">File or Link</th></tr></thead>
        <tbody>
        @forelse ($class->materials as $material)
            <tr><td><span class="fw-bold">{{ $material->title }}</span>@if ($material->description)<span class="d-block small text-muted">{{ $material->description }}</span>@endif</td><td>@if ($material->file_path)<a href="{{ route('student.classes.materials.show', [$class, $material]) }}">{{ $material->file_name }}</a>@endif @if ($material->link)<a href="{{ $material->link }}" target="_blank" rel="noopener noreferrer" class="d-block">Open Link</a>@endif</td></tr>
        @empty
            <x-directory-empty columns="2" title="No Materials Yet" icon="ti-files-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="My Attendance" :description="$summary?->percent !== null ? $summary->attended.' of '.$summary->held.' lectures attended ('.$summary->percent.'%). Leave is not counted.' : null" :records="$lectures" record-label="lecture">
        <thead><tr><th scope="col">Date</th><th scope="col">Topic</th><th scope="col">Attendance</th></tr></thead>
        <tbody>
        @forelse ($lectures as $lecture)
            <tr><td class="text-nowrap">{{ format_date($lecture->held_on) }}<span class="d-block small text-muted">{{ format_time($lecture->starts_at) }}</span></td><td>{{ $lecture->topic ?? '—' }}</td><td><x-status-badge :active="['present' => true, 'late' => true, 'absent' => false, 'leave' => null][$lecture->status]" :label="$lecture::STATUSES[$lecture->status]" /></td></tr>
        @empty
            <x-directory-empty columns="3" title="No Attendance Yet" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

@extends('layouts.app')
@section('title', $detail->code)
@section('page-title', 'My Classes')

@section('content')
@php($open = $class->closed_at === null)
<div class="content">
    <x-page-header :title="$detail->code.' — '.$detail->title" :subtitle="collect([$detail->group, $detail->program, $detail->session, $detail->teacher])->join(' · ')">
        <x-slot:actions><a href="{{ route('teaching.my.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to My Classes</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @unless ($open)<div class="alert alert-info">This class is closed. Its records can be viewed but not changed.</div>@endunless

    <x-directory-table title="Assessments" :records="$class->assessments" record-label="assessment" class="mb-4">
        <x-slot:tools>@if ($open)<a href="{{ route('teaching.my.assessments.create', $class) }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Assessment</a>@endif</x-slot:tools>
        <thead><tr><th scope="col">Assessment</th><th scope="col">Method</th><th scope="col">Date or Deadline</th><th scope="col">Total Marks</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($class->assessments as $assessment)
            <tr>
                <td><span class="fw-bold">{{ $assessment->title }}</span><span class="d-block small text-muted">{{ $assessment::TYPES[$assessment->type] }}</span></td>
                <td>{{ $assessment::MODES[$assessment->mode] }}</td>
                <td class="text-nowrap">{{ $assessment->due_at ? format_date($assessment->due_at) : '—' }}@if ($assessment->due_at)<span class="d-block small text-muted">{{ format_time($assessment->due_at) }}</span>@endif</td>
                <td>{{ $assessment->total_marks }}</td>
                <td><x-status-badge :active="$assessment->published_at ? true : null" :label="$assessment->marks_released_at ? 'Marks Released' : ($assessment->published_at ? 'Published' : 'Hidden')" /></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('teaching.my.assessments.show', [$class, $assessment]) }}" class="action-btn" title="Open Assessment" aria-label="Open Assessment"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Assessments Yet" icon="ti-clipboard-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="Lectures" :records="$lectures" record-label="lecture" class="mb-4">
        <x-slot:tools>@if ($open)<a href="{{ route('teaching.my.lectures.create', $class) }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Take Attendance</a>@endif</x-slot:tools>
        <thead><tr><th scope="col">Date</th><th scope="col">Topic</th><th scope="col">Absent</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($lectures as $lecture)
            <tr>
                <td class="text-nowrap">{{ format_date($lecture->held_on) }}<span class="d-block small text-muted">{{ format_time($lecture->starts_at) }}</span></td><td>{{ $lecture->topic ?? '—' }}</td><td>{{ $lecture->absent_count }} of {{ $lecture->attendance_count }}</td>
                <td class="text-end"><div class="action-group">
                    <a href="{{ route('teaching.my.lectures.edit', [$class, $lecture]) }}" class="action-btn" title="{{ $open ? 'Edit Attendance' : 'View Attendance' }}" aria-label="{{ $open ? 'Edit Attendance' : 'View Attendance' }}"><i class="ti {{ $open ? 'ti-edit' : 'ti-eye' }}" aria-hidden="true"></i></a>
                    @if ($open)<form method="POST" action="{{ route('teaching.my.lectures.destroy', [$class, $lecture]) }}" data-confirm-delete="Delete this lecture and its attendance? This cannot be undone." data-confirm-title="Delete Lecture?" data-confirm-button="Delete Lecture">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Lecture" aria-label="Delete Lecture"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endif
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="4" title="No Lectures Recorded" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="Students" description="Late counts as attended. Leave is not counted. Marks include every assessment marked so far." :records="$students" record-label="student" class="mb-4">
        <thead><tr><th scope="col">Student</th><th scope="col">Lectures Attended</th><th scope="col">Attendance</th><th scope="col">Marks</th></tr></thead>
        <tbody>
        @forelse ($students as $student)
            @php($present = $attendance[$student->id] ?? null)
            <tr>
                <td><span class="fw-bold">{{ $student->name }}</span><span class="d-block small text-muted">{{ $student->roll ?? '—' }}</span></td>
                <td>{{ $present ? $present->attended.' of '.$present->held : '—' }}</td><td>{{ $present?->percent !== null ? $present->percent.'%' : '—' }}</td>
                <td>{{ $totalMarks ? ($marks[$student->id] ?? 0).' / '.$totalMarks : '—' }}</td>
            </tr>
        @empty
            <x-directory-empty columns="4" title="No Students in This Class" icon="ti-users-off">Students appear once they are in this semester{{ $class->section_id ? ' and section' : '' }} and registered in the course.</x-directory-empty>
        @endforelse
        </tbody>
    </x-directory-table>

    <x-directory-table title="Course Materials" :records="$class->materials" record-label="material" class="mb-4">
        <thead><tr><th scope="col">Material</th><th scope="col">File or Link</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($class->materials as $material)
            <tr>
                <td><span class="fw-bold">{{ $material->title }}</span>@if ($material->description)<span class="d-block small text-muted">{{ $material->description }}</span>@endif</td>
                <td>@if ($material->file_path)<a href="{{ route('teaching.my.materials.show', [$class, $material]) }}">{{ $material->file_name }}</a>@endif @if ($material->link)<a href="{{ $material->link }}" target="_blank" rel="noopener noreferrer" class="d-block">Open Link</a>@endif</td>
                <td class="text-end text-nowrap">{{ format_date($material->created_at) }}<span class="d-block small text-muted">{{ format_time($material->created_at) }}</span></td>
                <td class="text-end"><div class="action-group">@if ($open)<form method="POST" action="{{ route('teaching.my.materials.destroy', [$class, $material]) }}" data-confirm-delete="Delete this material? This cannot be undone." data-confirm-title="Delete Material?" data-confirm-button="Delete Material">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Delete Material" aria-label="Delete Material"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endif</div></td>
            </tr>
        @empty
            <x-directory-empty columns="4" title="No Materials Yet" icon="ti-files-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    @if ($open)
        <form method="POST" action="{{ route('teaching.my.materials.store', $class) }}" enctype="multipart/form-data" class="card">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Add Material</h2></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-6"><label class="form-label" for="title">Title <span class="text-danger">*</span></label><input id="title" name="title" maxlength="255" value="{{ old('title') }}" class="form-control @error('title') is-invalid @enderror" required></div>
                <div class="col-md-6"><label class="form-label" for="link">Link</label><input type="url" id="link" name="link" maxlength="2000" value="{{ old('link') }}" class="form-control @error('link') is-invalid @enderror" placeholder="https://"></div>
                <div class="col-md-6"><label class="form-label" for="file">File</label><input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror"><div class="form-text">{{ \Modules\Teaching\Services\ClassFiles::hint() }}</div></div>
                <div class="col-md-6"><label class="form-label" for="description">Description</label><textarea id="description" name="description" rows="2" maxlength="2000" class="form-control">{{ old('description') }}</textarea></div>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Material</button></div>
        </form>
    @endif
</div>
@endsection

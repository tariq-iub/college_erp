@extends('layouts.app')
@section('title', 'Allocate Classes')
@section('page-title', 'Class Allocation')

@section('content')
<div class="content">
    <x-page-header title="Allocate Classes" subtitle="Choose a program and semester, then a teacher for each course.">
        <x-slot:actions><a href="{{ route('teaching.classes.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Classes</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <form method="GET" action="{{ route('teaching.classes.create') }}" class="card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Program and Semester</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="program_id">Program</label><select id="program_id" name="program_id" class="form-select" required><option value="">Select Program</option>@foreach ($programs as $item)<option value="{{ $item->id }}" data-semesters="{{ $semesters[$item->id] }}" @selected($program?->id === $item->id)>{{ collect([$item->program, $item->session, $item->university])->filter()->join(' — ') }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label" for="semester">Semester</label><input type="number" id="semester" name="semester" min="1" max="{{ $program ? $semesters[$program->id] : 255 }}" value="{{ $semester }}" class="form-control" required></div>
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary">Show Courses</button></div>
    </form>

    @if ($program)
        <form method="POST" action="{{ route('teaching.classes.store') }}" class="card">
            @csrf
            <input type="hidden" name="session_program_id" value="{{ $program->id }}"><input type="hidden" name="semester_number" value="{{ $semester }}">
            <div class="card-header"><h2 class="fs-17 mb-1">{{ $program->program }}, Semester {{ $semester }}</h2><p class="small text-muted mb-0">Leave a course without a teacher to skip it. A teacher needs a login linked to their employee record, with the Teacher role, to open their classes.</p></div>
            <div class="card-body"><div class="row g-3">
                <div class="col-md-4"><label class="form-label" for="section_id">Section</label><select id="section_id" name="section_id" class="form-select"><option value="">Whole Semester</option>@foreach ($sections as $id => $name)<option value="{{ $id }}" @selected((int) old('section_id') === $id)>Section {{ $name }}</option>@endforeach</select></div>
                <div class="col-md-4"><label class="form-label" for="starts_on">First Day <span class="text-danger">*</span></label><input type="date" id="starts_on" name="starts_on" value="{{ old('starts_on', today()->toDateString()) }}" class="form-control @error('starts_on') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label" for="ends_on">Last Day <span class="text-danger">*</span></label><input type="date" id="ends_on" name="ends_on" value="{{ old('ends_on', today()->addMonths(5)->toDateString()) }}" class="form-control @error('ends_on') is-invalid @enderror" required></div>
            </div></div>
            <div class="card-body p-0"><div class="table-responsive">
                <table class="table erp-directory-table mb-0 align-middle" aria-label="Courses">
                    <thead><tr><th scope="col">Course</th><th scope="col">Already Allocated</th><th scope="col">Teacher</th></tr></thead>
                    <tbody>
                    @forelse ($courses as $course)
                        <tr>
                            <td><span class="fw-bold">{{ $course->code }}</span><span class="d-block small text-muted">{{ $course->title }}</span></td>
                            <td>@forelse ($existing->get($course->id, []) as $class)<div class="small">{{ $details[$class->id]->group }}: {{ $details[$class->id]->teacher }}</div>@empty—@endforelse</td>
                            <td><select name="teachers[{{ $course->id }}]" class="form-select" aria-label="Teacher of {{ $course->code }}"><option value="">Not Now</option>@foreach ($teachers as $teacher)<option value="{{ $teacher->id }}" @selected((int) old("teachers.{$course->id}") === $teacher->id)>{{ $teacher->name }} ({{ $teacher->code }}){{ $teacher->has_login ? '' : ' — No Login' }}</option>@endforeach</select></td>
                        </tr>
                    @empty
                        <x-directory-empty columns="3" title="No Courses in This Semester" icon="ti-book-off">Add courses to the study plan or register them for students first.</x-directory-empty>
                    @endforelse
                    </tbody>
                </table>
            </div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary" @disabled($courses === [])><i class="ti ti-plus me-2" aria-hidden="true"></i>Allocate Classes</button></div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.getElementById('program_id').addEventListener('change', event => {
    document.getElementById('semester').max = event.target.selectedOptions[0].dataset.semesters || 255;
});
</script>
@endpush

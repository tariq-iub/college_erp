@extends('layouts.app')
@section('title', 'Exams')
@section('page-title', 'Exams')

@section('content')
<div class="content">
    <x-page-header title="Exams" subtitle="Date sheets, roll number slips, marks, and results of university exams.">
        <x-slot:actions><a href="{{ route('examinations.exams.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Exam</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <div class="card filter-card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Filter Exams</h2></div>
        <div class="card-body"><form method="GET" action="{{ route('examinations.exams.index') }}" class="row g-3 align-items-end">
            <div class="col-md-4"><label for="program_id" class="form-label">Program</label><select id="program_id" name="program_id" class="form-select"><option value="">All Programs</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></div>
            <div class="col-md-2"><label for="kind" class="form-label">Type</label><select id="kind" name="kind" class="form-select"><option value="">All</option>@foreach (\Modules\Examinations\Models\Exam::KINDS as $value => $label)<option value="{{ $value }}" @selected(($filters['kind'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-3"><label for="status" class="form-label">Results</label><select id="status" name="status" class="form-select"><option value="">All</option><option value="open" @selected(($filters['status'] ?? '') === 'open')>Not Published</option><option value="published" @selected(($filters['status'] ?? '') === 'published')>Published</option></select></div>
            <div class="col-md-3 d-flex justify-content-md-end gap-2 filter-actions"><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filter</button><a href="{{ route('examinations.exams.index') }}" class="btn btn-outline-secondary">Reset</a></div>
        </form></div>
    </div>
    <x-directory-table title="Exam Directory" :records="$exams" record-label="exam">
        <thead><tr><th scope="col">Exam</th><th scope="col">Program</th><th scope="col">Papers</th><th scope="col">Dates</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($exams as $exam)
            <tr>
                <td><span class="fw-bold">{{ $exam->title }}</span><span class="d-block small text-muted">{{ $exam::KINDS[$exam->kind] }} · Semester {{ $exam->semester_number }}</span></td>
                <td>{{ $programs->get($exam->session_program_id)?->program }}<span class="d-block small text-muted">{{ $programs->get($exam->session_program_id)?->session }}</span></td>
                <td>{{ $exam->papers_count }}</td><td class="text-nowrap">{{ format_date($exam->starts_on) }}<span class="d-block small text-muted">to {{ format_date($exam->ends_on) }}</span></td>
                <td><x-status-badge :active="$exam->published_at ? true : null" :label="$exam->statusLabel()" /></td>
                <td class="text-end"><div class="action-group">
                    <a href="{{ route('examinations.exams.show', $exam) }}" class="action-btn" title="Open Exam" aria-label="Open Exam"><i class="ti ti-eye" aria-hidden="true"></i></a>
                    @unless ($exam->published_at)<a href="{{ route('examinations.exams.edit', $exam) }}" class="action-btn" title="Edit Exam and Date Sheet" aria-label="Edit Exam and Date Sheet"><i class="ti ti-edit" aria-hidden="true"></i></a>@endunless
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Exams Found" icon="ti-clipboard-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

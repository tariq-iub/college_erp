@extends('layouts.app')
@section('title', 'Add Exam')
@section('page-title', 'Exams')

@section('content')
<div class="content">
    <x-page-header title="Add Exam" subtitle="A paper is added for every course of the semester. A supply exam gets papers only for failed courses.">
        <x-slot:actions><a href="{{ route('examinations.exams.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exams</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if ($schemes->isEmpty())<div class="alert alert-info">Add a grade scheme before creating an exam.@if (auth()->user()->canAccessRoute('examinations.schemes.create')) <a href="{{ route('examinations.schemes.create') }}">Add Grade Scheme</a>@endif</div>@endif
    <form method="POST" action="{{ route('examinations.exams.store') }}" class="card">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Exam Details</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="session_program_id">Program <span class="text-danger">*</span></label><select id="session_program_id" name="session_program_id" class="form-select @error('session_program_id') is-invalid @enderror" required><option value="">Select Program</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) old('session_program_id') === $program->id)>{{ collect([$program->program, $program->session, $program->university])->filter()->join(' — ') }}</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="semester_number">Semester <span class="text-danger">*</span></label><input type="number" id="semester_number" name="semester_number" min="1" max="255" value="{{ old('semester_number', 1) }}" class="form-control @error('semester_number') is-invalid @enderror" required></div>
            <div class="col-md-3"><label class="form-label" for="kind">Type <span class="text-danger">*</span></label><select id="kind" name="kind" class="form-select">@foreach (\Modules\Examinations\Models\Exam::KINDS as $value => $label)<option value="{{ $value }}" @selected(old('kind') === $value)>{{ $label }}</option>@endforeach</select></div>
            @include('examinations::exams.fields', ['exam' => null])
            <div class="col-md-3"><label class="form-label" for="sessional_total">Sessional Marks per Paper <span class="text-danger">*</span></label><input type="number" id="sessional_total" name="sessional_total" min="0" max="1000" step="0.01" value="{{ old('sessional_total', 40) }}" class="form-control @error('sessional_total') is-invalid @enderror" required></div>
            <div class="col-md-3"><label class="form-label" for="final_total">Final Marks per Paper <span class="text-danger">*</span></label><input type="number" id="final_total" name="final_total" min="0.01" max="1000" step="0.01" value="{{ old('final_total', 60) }}" class="form-control @error('final_total') is-invalid @enderror" required></div>
            <div class="col-12"><p class="small text-muted mb-0">You can change the marks of each paper later. Supply papers keep the marks of the earlier exam, so that sessional marks carry over.</p></div>
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary" @disabled($schemes->isEmpty())><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Exam</button></div>
    </form>
</div>
@endsection

@extends('layouts.app')
@section('title', 'My Results')
@section('page-title', 'My Results')

@section('content')
<div class="content">
    <x-page-header title="My Results" subtitle="Exam schedules, published results, and your transcript." />
    @include('partials.alerts')
    @foreach ($slips as $slip)
        <section class="card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-1">{{ $slip->exam->title }}</h2><p class="small text-muted mb-0">Semester {{ $slip->exam->semester_number }} exam schedule</p></div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table erp-directory-table mb-0 align-middle" aria-label="Exam Schedule">
                <thead><tr><th scope="col">Course</th><th scope="col">Date and Time</th><th scope="col">Venue</th></tr></thead>
                <tbody>@foreach ($slip->papers as $paper)<tr><td><span class="fw-bold">{{ $courses[$slip->exam->id][$paper->course_id]->code }}</span><span class="d-block small text-muted">{{ $courses[$slip->exam->id][$paper->course_id]->title }}</span></td><td>{{ $paper->held_on ? format_date($paper->held_on) : '—' }}<span class="d-block small text-muted">{{ format_time($paper->starts_at) }} – {{ format_time($paper->ends_at) }}</span></td><td>{{ $paper->venue ?? '—' }}</td></tr>@endforeach</tbody>
            </table></div></div>
            <div class="card-footer d-flex justify-content-end">@if ($slip->held)<span class="text-danger">Your roll number slip is held for unpaid fees. Contact the accounts office.</span>@else<a href="{{ route('student.exams.slip', $slip->exam) }}" class="btn btn-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download Roll Number Slip</a>@endif</div>
        </section>
    @endforeach
    @forelse ($transcripts as $id => $transcript)
        @include('examinations::partials.transcript', ['heading' => collect([$transcript->program?->program, $transcript->program?->session])->filter()->join(' · '), 'download' => route('student.exams.transcript', $id)])
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">Published semester results and transcripts will appear here.</div></div>
    @endforelse
</div>
@endsection

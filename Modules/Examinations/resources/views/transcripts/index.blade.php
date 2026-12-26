@extends('layouts.app')
@section('title', 'Transcripts')
@section('page-title', 'Transcripts')

@section('content')
<div class="content">
    <x-page-header title="Transcripts" subtitle="Semester-by-semester results of students with at least one published result." />
    @include('partials.alerts')
    <x-directory-table title="Transcript Directory" :records="$transcripts" record-label="student">
        <x-slot:tools><x-directory-search :action="route('examinations.transcripts.index')" placeholder="Name, CNIC, or roll number"><label for="program_id" class="visually-hidden">Program</label><select id="program_id" name="program_id" class="form-select w-auto"><option value="">All Programs</option>@foreach ($programs as $program)<option value="{{ $program->id }}" @selected((int) ($filters['program_id'] ?? 0) === $program->id)>{{ $program->program }} — {{ $program->session }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Student</th><th scope="col">Program</th><th scope="col">CGPA</th><th scope="col">Credits Passed</th><th scope="col">Courses to Pass</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($transcripts as $transcript)
            <tr>
                <td><span class="fw-bold">{{ $transcript->student?->name }}</span><span class="d-block small text-muted">{{ $transcript->registration->college_roll_number ?? '—' }}</span></td>
                <td>{{ $transcript->program?->program }}<span class="d-block small text-muted">{{ $transcript->program?->session }}</span></td>
                <td class="fw-bold">{{ $transcript->cgpa !== null ? number_format($transcript->cgpa, 2) : '—' }}</td><td>{{ $transcript->credits }}</td><td>{{ count($transcript->outstanding) ?: '—' }}</td>
                <td class="text-end"><div class="action-group">
                    <a href="{{ route('examinations.transcripts.show', $transcript->registration->id) }}" class="action-btn" title="View Transcript" aria-label="View Transcript"><i class="ti ti-eye" aria-hidden="true"></i></a>
                    <a href="{{ route('examinations.transcripts.print', $transcript->registration->id) }}" target="_blank" class="action-btn" title="Print Transcript" aria-label="Print Transcript"><i class="ti ti-printer" aria-hidden="true"></i></a>
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Transcripts Found" icon="ti-certificate-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

@extends('layouts.app')
@section('title', 'Exam Results')
@section('page-title', 'Exams')

@section('content')
<div class="content">
    <x-page-header :title="$exam->title.' Results'" :subtitle="collect([$program?->program, $program?->session, 'Semester '.$exam->semester_number, 'Published '.format_date($exam->result_date)])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('examinations.exams.show', $exam) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exam</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Results" description="GPA and semester status include every result published so far for the semester." :records="$students" record-label="student">
        <thead><tr><th scope="col">Student</th>@foreach ($exam->papers as $paper)<th scope="col">{{ $courses[$paper->course_id]->code }}</th>@endforeach<th scope="col">GPA</th><th scope="col">Semester</th></tr></thead>
        <tbody>
        @foreach ($students as $id => $student)
            <tr>
                <td><span class="fw-bold">{{ $student->name }}</span><span class="d-block small text-muted">{{ $student->college_roll_number ?? '—' }}</span></td>
                @foreach ($exam->papers as $paper)
                    @php($result = $results[$id][$paper->id] ?? null)
                    <td @class(['text-danger' => $result && ! $result->is_passing])>{{ $result?->grade ?? '—' }}@if ($result)<span class="d-block small text-muted">{{ $result->is_absent ? 'Absent' : $result->sessional_marks + $result->final_marks.' / '.($paper->sessional_total + $paper->final_total) }}</span>@endif</td>
                @endforeach
                <td class="fw-bold">{{ $semesters[$id]?->gpa !== null ? number_format($semesters[$id]->gpa, 2) : '—' }}</td>
                <td>@include('examinations::partials.status', ['status' => $semesters[$id]->status])</td>
            </tr>
        @endforeach
        </tbody>
    </x-directory-table>
</div>
@endsection

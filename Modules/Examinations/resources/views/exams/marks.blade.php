@extends('layouts.app')
@section('title', 'Exam Marks')
@section('page-title', 'Exams')

@section('content')
@php($open = $exam->published_at === null)
<div class="content">
    <x-page-header :title="$course->code.' — '.$course->title" :subtitle="$exam->title">
        <x-slot:actions>
            @if ($open && $paper->sessional_total > 0)<form method="POST" action="{{ route('examinations.exams.marks.fill', [$exam, $paper]) }}">@csrf<button type="submit" class="btn btn-outline-primary" title="Fill blank sessional marks from released quizzes, assignments, and midterms">Fill Sessional From Coursework</button></form>@endif
            <a href="{{ route('examinations.exams.show', $exam) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exam</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ route('examinations.exams.marks.update', [$exam, $paper]) }}" class="card">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-0">Marks</h2>@if ($carried && $open)<p class="small text-muted mt-1 mb-0">Sessional marks are filled in from the earlier exam. They are kept when you save.</p>@endif</div>
        <div class="card-body p-0"><fieldset class="table-responsive" @disabled(! $open)><table class="table erp-directory-table mb-0 align-middle" aria-label="Marks">
            <thead><tr><th scope="col">Student</th><th scope="col">Roll Number</th>@if ($paper->sessional_total > 0)<th scope="col">Sessional out of {{ $paper->sessional_total }}</th>@endif<th scope="col">Final out of {{ $paper->final_total }}</th><th scope="col">Absent</th>@unless ($open)<th scope="col">Grade</th>@endunless</tr></thead>
            <tbody>
            @forelse ($candidates as $student)
                @php($result = $results->get($student->id))
                <tr>
                    <td><span class="fw-bold">{{ $student->name }}</span><span class="d-block small text-muted">{{ $student->college_roll_number ?? '—' }}</span></td><td>{{ $student->roll_no ?? '—' }}</td>
                    @foreach (['sessional' => $paper->sessional_total, 'final' => $paper->final_total] as $part => $total)
                        @continue($part === 'sessional' && $total == 0)
                        @php($value = $result ? $result->{$part.'_marks'} : ($part === 'sessional' ? $carried[$student->id] ?? null : null))
                        <td><input type="number" name="rows[{{ $student->id }}][{{ $part }}_marks]" min="0" max="{{ $total }}" step="0.01" value="{{ old("rows.{$student->id}.{$part}_marks", $value) }}" class="form-control @error("rows.{$student->id}.{$part}_marks") is-invalid @enderror" style="min-width: 90px" aria-label="{{ Str::title($part) }} Marks of {{ $student->name }}"></td>
                    @endforeach
                    <td><input type="hidden" name="rows[{{ $student->id }}][is_absent]" value="0"><input type="checkbox" name="rows[{{ $student->id }}][is_absent]" value="1" class="form-check-input" @checked(old("rows.{$student->id}.is_absent", $result?->is_absent)) aria-label="{{ $student->name }} Was Absent"></td>
                    @unless ($open)<td class="fw-bold">{{ $result?->grade }}</td>@endunless
                </tr>
            @empty
                <x-directory-empty columns="6" title="No Students for This Paper" icon="ti-users-off">Students appear once they are registered in this course in this semester.</x-directory-empty>
            @endforelse
            </tbody>
        </table></fieldset></div>
        <input type="hidden" name="count" value="{{ $candidates->count() }}">
        @if ($open && $candidates->isNotEmpty())<div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Marks</button></div>@endif
    </form>
</div>
@endsection

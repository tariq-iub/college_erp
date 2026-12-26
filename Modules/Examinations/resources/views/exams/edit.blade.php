@extends('layouts.app')
@section('title', 'Edit Exam')
@section('page-title', 'Exams')

@section('content')
<div class="content">
    <x-page-header title="Edit Exam" :subtitle="collect([$exam::KINDS[$exam->kind], $program?->program, $program?->session, 'Semester '.$exam->semester_number])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('examinations.exams.show', $exam) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exam</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ route('examinations.exams.update', $exam) }}" id="exam-form">
        @csrf @method('PUT')
        <section class="card mb-4">
            <div class="card-header"><h2 class="fs-17 mb-0">Exam Details</h2></div>
            <div class="card-body"><div class="row g-3">@include('examinations::exams.fields')<div class="col-12"><label class="form-label" for="instructions">Instructions on Roll Number Slips</label><textarea id="instructions" name="instructions" rows="3" maxlength="3000" class="form-control">{{ old('instructions', $exam->instructions) }}</textarea></div></div></div>
        </section>
    </form>
    <section class="card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Date Sheet and Marks</h2></div>
        <div class="card-body p-0"><div class="table-responsive"><table class="table erp-directory-table mb-0 align-middle" aria-label="Date Sheet">
            <thead><tr><th scope="col">Course</th><th scope="col">Date</th><th scope="col">Starts</th><th scope="col">Ends</th><th scope="col">Venue</th><th scope="col">Sessional</th><th scope="col">Final</th><th scope="col" class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($exam->papers as $paper)
                @php($code = $courses[$paper->course_id]->code)
                <tr>
                    <td><span class="fw-bold">{{ $code }}</span></td>
                    @foreach ([['held_on', 'date', 'Date', $paper->held_on?->toDateString()], ['starts_at', 'time', 'Start Time', $paper->starts_at], ['ends_at', 'time', 'End Time', $paper->ends_at], ['venue', 'text', 'Venue', $paper->venue], ['sessional_total', 'number', 'Sessional Marks', $paper->sessional_total], ['final_total', 'number', 'Final Marks', $paper->final_total]] as [$field, $type, $label, $value])
                        <td><input form="exam-form" type="{{ $type }}" name="papers[{{ $paper->id }}][{{ $field }}]" value="{{ old("papers.{$paper->id}.{$field}", $value) }}" class="form-control px-2 @error("papers.{$paper->id}.{$field}") is-invalid @enderror" style="min-width: {{ ['date' => 135, 'time' => 105, 'text' => 90, 'number' => 75][$type] }}px" aria-label="{{ $label }} of {{ $code }}" @if ($type === 'number') min="0" max="1000" step="0.01" required @elseif ($type === 'text') maxlength="100" @endif></td>
                    @endforeach
                    <td class="text-end"><div class="action-group"><form method="POST" action="{{ route('examinations.exams.papers.destroy', [$exam, $paper]) }}" data-confirm-delete="Remove the {{ $code }} paper from this exam? Save other changes first.">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Paper" aria-label="Remove Paper"><i class="ti ti-trash" aria-hidden="true"></i></button></form></div></td>
                </tr>
            @empty
                <x-directory-empty columns="8" title="No Papers" icon="ti-file-off" />
            @endforelse
            </tbody>
        </table></div></div>
        <div class="card-footer text-end"><button type="submit" form="exam-form" class="btn btn-primary" @disabled($exam->papers->isEmpty())><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Exam</button></div>
    </section>
    @if ($missing)
        <form method="POST" action="{{ route('examinations.exams.papers.store', $exam) }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Add Paper</h2></div>
            <div class="card-body"><label class="form-label" for="course_id">Course <span class="text-danger">*</span></label><select id="course_id" name="course_id" class="form-select" required>@foreach ($missing as $course)<option value="{{ $course->id }}">{{ $course->code }} — {{ $course->title }}</option>@endforeach</select></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Paper</button></div>
        </form>
    @endif
</div>
@endsection

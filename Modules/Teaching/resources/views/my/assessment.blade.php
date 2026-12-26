@extends('layouts.app')
@section('title', $assessment->title)
@section('page-title', 'My Classes')

@section('content')
@php($open = $class->closed_at === null)
@php($online = $assessment->mode === 'online')
<div class="content">
    <x-page-header :title="$assessment->title" :subtitle="$assessment::TYPES[$assessment->type].' · '.$detail->code.' · '.$detail->group">
        <x-slot:actions>
            @if ($open)<a href="{{ route('teaching.my.assessments.edit', [$class, $assessment]) }}" class="btn btn-outline-primary">Edit Assessment</a>@endif
            <a href="{{ route('teaching.my.show', $class) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Class</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Assessment Details</h2><x-status-badge :active="$assessment->published_at ? true : null" :label="$assessment->marks_released_at ? 'Marks Released' : ($assessment->published_at ? 'Published' : 'Hidden')" /></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3"><small class="text-muted d-block">Method</small>{{ $assessment::MODES[$assessment->mode] }}</div>
                <div class="col-md-3"><small class="text-muted d-block">Total Marks</small>{{ $assessment->total_marks }}</div>
                @if ($assessment->opens_at)<div class="col-md-3"><small class="text-muted d-block">Opens At</small>{{ format_date($assessment->opens_at) }}, {{ format_time($assessment->opens_at) }}</div>@endif
                @if ($assessment->due_at)<div class="col-md-3"><small class="text-muted d-block">{{ ['marks' => 'Held On', 'upload' => 'Deadline', 'online' => 'Closes At'][$assessment->mode] }}</small>{{ format_date($assessment->due_at) }}, {{ format_time($assessment->due_at) }}</div>@endif
                @if ($online)<div class="col-md-3"><small class="text-muted d-block">Duration</small>{{ $assessment->duration_minutes }} minutes</div>@endif
                @if ($assessment->file_path)<div class="col-md-3"><small class="text-muted d-block">Attachment</small><a href="{{ route('teaching.my.assessments.file', [$class, $assessment]) }}">{{ $assessment->file_name }}</a></div>@endif
            </div>
            @if ($assessment->instructions)<div class="mt-3" style="white-space: pre-line">{{ $assessment->instructions }}</div>@endif
        </div>
        @if ($open)
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                @if ($submissions->isEmpty())<form method="POST" action="{{ route('teaching.my.assessments.destroy', [$class, $assessment]) }}" data-confirm-delete="Delete this assessment? This cannot be undone." data-confirm-title="Delete Assessment?" data-confirm-button="Delete Assessment">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete Assessment</button></form>@endif
                @if (! $assessment->published_at || $submissions->isEmpty())<form method="POST" action="{{ route('teaching.my.assessments.publish', [$class, $assessment]) }}">@csrf @method('PUT')<input type="hidden" name="on" value="{{ $assessment->published_at ? 0 : 1 }}"><button type="submit" class="btn btn-outline-primary">{{ $assessment->published_at ? 'Hide From Students' : 'Publish to Students' }}</button></form>@endif
                <form method="POST" action="{{ route('teaching.my.assessments.release', [$class, $assessment]) }}">@csrf @method('PUT')<input type="hidden" name="on" value="{{ $assessment->marks_released_at ? 0 : 1 }}"><button type="submit" class="btn btn-primary">{{ $assessment->marks_released_at ? 'Hide Marks' : 'Release Marks' }}</button></form>
            </div>
        @endif
    </section>

    @if ($online)
        <x-directory-table title="Questions" :records="$assessment->questions" record-label="question" class="mb-4">
            <thead><tr><th scope="col">Question</th><th scope="col">Options</th><th scope="col">Marks</th><th scope="col" class="text-end">Actions</th></tr></thead>
            <tbody>
            @forelse ($assessment->questions as $question)
                <tr>
                    <td style="white-space: pre-line">{{ $question->question }}</td>
                    <td><ol type="A" class="mb-0 ps-3">@foreach ($question->options as $index => $option)<li @class(['fw-bold text-success' => $index === $question->answer])>{{ $option }}{{ $index === $question->answer ? ' (Correct)' : '' }}</li>@endforeach</ol></td>
                    <td>{{ $question->marks }}</td>
                    <td class="text-end"><div class="action-group">@if ($open && $submissions->isEmpty())<form method="POST" action="{{ route('teaching.my.assessments.questions.destroy', [$class, $assessment, $question]) }}" data-confirm-delete="Remove this question?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Question" aria-label="Remove Question"><i class="ti ti-trash" aria-hidden="true"></i></button></form>@endif</div></td>
                </tr>
            @empty
                <x-directory-empty columns="4" title="No Questions Yet" icon="ti-help-off" />
            @endforelse
            </tbody>
        </x-directory-table>
        @if ($open && $submissions->isEmpty())
            <form method="POST" action="{{ route('teaching.my.assessments.questions.store', [$class, $assessment]) }}" class="card mb-4">
                @csrf
                <div class="card-header"><h2 class="fs-17 mb-1">Add Question</h2><p class="small text-muted mb-0">Questions cannot change once a student has started the quiz.</p></div>
                <div class="card-body"><div class="row g-3">
                    <div class="col-12"><label class="form-label" for="question">Question <span class="text-danger">*</span></label><textarea id="question" name="question" rows="2" maxlength="2000" class="form-control" required>{{ old('question') }}</textarea></div>
                    @foreach (['A', 'B', 'C', 'D'] as $index => $letter)<div class="col-md-6"><label class="form-label" for="option-{{ $index }}">Option {{ $letter }}@if ($index < 2) <span class="text-danger">*</span>@endif</label><input id="option-{{ $index }}" name="options[{{ $index }}]" maxlength="500" value="{{ old("options.$index") }}" class="form-control" @required($index < 2)></div>@endforeach
                    <div class="col-md-6"><label class="form-label" for="answer">Correct Option <span class="text-danger">*</span></label><select id="answer" name="answer" class="form-select">@foreach (['A', 'B', 'C', 'D'] as $index => $letter)<option value="{{ $index }}" @selected((int) old('answer') === $index)>Option {{ $letter }}</option>@endforeach</select></div>
                    <div class="col-md-6"><label class="form-label" for="marks">Marks <span class="text-danger">*</span></label><input type="number" id="marks" name="marks" min="0.01" max="100" step="0.01" value="{{ old('marks', 1) }}" class="form-control" required></div>
                </div></div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Question</button></div>
            </form>
        @endif
    @endif

    <form method="POST" action="{{ route('teaching.my.assessments.marks', [$class, $assessment]) }}" id="marks-form">@csrf @method('PUT')</form>
    <section class="card">
        <div class="card-header"><h2 class="fs-17 mb-0">{{ $assessment->mode === 'marks' ? 'Marks' : 'Submissions and Marks' }}</h2>@if ($online)<p class="small text-muted mt-1 mb-0">Quizzes are marked automatically. Enter marks only for students who did not take the quiz online.</p>@endif</div>
        <div class="card-body p-0"><fieldset class="table-responsive" @disabled(! $open)>
            <table class="table erp-directory-table mb-0 align-middle" aria-label="Marks">
                <thead><tr><th scope="col">Student</th>@if ($assessment->mode !== 'marks')<th scope="col">Work</th>@endif<th scope="col">Marks out of {{ $assessment->total_marks }}</th><th scope="col">Absent</th><th scope="col">Remarks</th></tr></thead>
                <tbody>
                @forelse ($students as $student)
                    @php($work = $submissions->get($student->id))
                    @php($taken = $online && $work?->started_at)
                    <tr>
                        <td><span class="fw-bold">{{ $student->name }}</span><span class="d-block small text-muted">{{ $student->roll ?? '—' }}</span></td>
                        @if ($assessment->mode !== 'marks')
                            <td>
                                @if ($work?->submitted_at)
                                    {{ format_date($work->submitted_at) }}, {{ format_time($work->submitted_at) }}@if (! $online && $assessment->due_at && $work->submitted_at->gt($assessment->due_at)) <span class="text-danger">Late</span>@endif
                                    @if ($work->file_path)<a class="d-block" href="{{ route('teaching.my.assessments.submissions.file', [$class, $assessment, $work]) }}">{{ $work->file_name }}</a>@endif
                                    @if ($work->response)<details><summary>Read Response</summary><div style="white-space: pre-line">{{ $work->response }}</div></details>@endif
                                @elseif ($work?->started_at)<span class="text-muted">{{ $work->endsAt($assessment)->isFuture() ? 'In Progress' : 'Started but Not Submitted' }}</span>
                                @else—@endif
                                @if ($taken && $open)<form method="POST" action="{{ route('teaching.my.assessments.submissions.reset', [$class, $assessment, $work]) }}" data-confirm-delete="The answers and marks of {{ $student->name }} will be removed." data-confirm-title="Reset Attempt?" data-confirm-button="Reset Attempt">@csrf @method('DELETE')<button type="submit" class="btn btn-link btn-sm p-0">Reset Attempt</button></form>@endif
                            </td>
                        @endif
                        @if ($taken)
                            <td>{{ $work->marks ?? '—' }}</td><td>—</td><td>—</td>
                        @else
                            <td><input form="marks-form" type="number" name="rows[{{ $student->id }}][marks]" min="0" max="{{ $assessment->total_marks }}" step="0.01" value="{{ old("rows.{$student->id}.marks", $work?->marks) }}" class="form-control @error("rows.{$student->id}.marks") is-invalid @enderror" style="min-width: 90px" aria-label="Marks of {{ $student->name }}"></td>
                            <td>@unless ($work?->submitted_at)<input form="marks-form" type="checkbox" name="rows[{{ $student->id }}][is_absent]" value="1" class="form-check-input" @checked(old("rows.{$student->id}.is_absent", $work?->is_absent)) aria-label="{{ $student->name }} Was Absent">@endunless</td>
                            <td><input form="marks-form" name="rows[{{ $student->id }}][remarks]" maxlength="500" value="{{ old("rows.{$student->id}.remarks", $work?->remarks) }}" class="form-control" style="min-width: 140px" aria-label="Remarks for {{ $student->name }}"></td>
                        @endif
                    </tr>
                @empty
                    <x-directory-empty :columns="$assessment->mode === 'marks' ? 4 : 5" title="No Students in This Class" icon="ti-users-off" />
                @endforelse
                </tbody>
            </table>
        </fieldset></div>
        @if ($open && $students->isNotEmpty())<div class="card-footer text-end"><button type="submit" form="marks-form" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Marks</button></div>@endif
    </section>
</div>
@endsection

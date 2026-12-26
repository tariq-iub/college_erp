@extends('layouts.app')
@section('title', $assessment->title)
@section('page-title', 'My Classes')

@section('content')
@php($opened = ! $assessment->opens_at || $assessment->opens_at->isPast())
@php($canWork = $assessment->isOpen() && ! $class->closed_at && ! $assessment->marks_released_at && $submission?->marks === null && ! $submission?->is_absent)
<div class="content">
    <x-page-header :title="$assessment->title" :subtitle="$assessment::TYPES[$assessment->type].' · '.$detail->code.' — '.$detail->title">
        <x-slot:actions><a href="{{ route('student.classes.show', $class) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Class</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <section class="card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Assessment Details</h2></div>
        <div class="card-body">
            <div class="row g-3">
                @unless ($opened)<div class="col-md-3"><small class="text-muted d-block">Opens At</small>{{ format_date($assessment->opens_at) }}, {{ format_time($assessment->opens_at) }}</div>@endunless
                @if ($assessment->due_at)<div class="col-md-3"><small class="text-muted d-block">{{ ['marks' => 'Held On', 'upload' => 'Deadline', 'online' => 'Closes At'][$assessment->mode] }}</small>{{ format_date($assessment->due_at) }}, {{ format_time($assessment->due_at) }}</div>@endif
                @if ($assessment->duration_minutes)<div class="col-md-3"><small class="text-muted d-block">Duration</small>{{ $assessment->duration_minutes }} minutes</div>@endif
                <div class="col-md-3"><small class="text-muted d-block">Total Marks</small>{{ $assessment->total_marks }}</div>
                <div class="col-md-3"><small class="text-muted d-block">My Marks</small>@include('teaching::student.marks', ['work' => $submission])</div>
                @if ($opened && $assessment->file_path)<div class="col-md-3"><small class="text-muted d-block">Attachment</small><a href="{{ route('student.classes.assessments.file', [$class, $assessment]) }}">{{ $assessment->file_name }}</a></div>@endif
            </div>
            @if ($opened && $assessment->instructions)<div class="mt-3" style="white-space: pre-line">{{ $assessment->instructions }}</div>@endif
            @if ($assessment->marks_released_at && $submission?->remarks)<div class="mt-3"><small class="text-muted d-block">Teacher's Remarks</small>{{ $submission->remarks }}</div>@endif
        </div>
    </section>

    @if ($assessment->mode === 'upload')
        @if ($submission?->submitted_at)
            <section class="card mb-4">
                <div class="card-header"><h2 class="fs-17 mb-0">My Submission</h2></div>
                <div class="card-body"><p class="text-muted">Submitted {{ format_date($submission->submitted_at) }}, {{ format_time($submission->submitted_at) }}</p>@if ($submission->file_path)<a href="{{ route('student.classes.assessments.submission', [$class, $assessment]) }}">{{ $submission->file_name }}</a>@endif @if ($submission->response)<div class="mt-2" style="white-space: pre-line">{{ $submission->response }}</div>@endif</div>
            </section>
        @endif
        @if ($canWork)
            <form method="POST" action="{{ route('student.classes.assessments.submit', [$class, $assessment]) }}" enctype="multipart/form-data" class="card">
                @csrf
                <div class="card-header"><h2 class="fs-17 mb-1">{{ $submission?->submitted_at ? 'Replace My Submission' : 'Submit My Work' }}</h2><p class="small text-muted mb-0">You can replace your work until {{ $assessment->allow_late ? 'it is marked' : 'the deadline' }}.</p></div>
                <div class="card-body">
                    <div class="mb-3"><label class="form-label" for="file">File</label><input type="file" id="file" name="file" class="form-control @error('file') is-invalid @enderror"><div class="form-text">{{ \Modules\Teaching\Services\ClassFiles::hint() }}</div></div>
                    <label class="form-label" for="response">Written Response</label><textarea id="response" name="response" rows="5" maxlength="20000" class="form-control">{{ old('response', $submission?->response) }}</textarea>
                </div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Submit Work</button></div>
            </form>
        @endif
    @elseif ($inProgress)
        <form method="POST" id="quiz" action="{{ route('student.classes.assessments.submit', [$class, $assessment]) }}" class="card" data-seconds="{{ (int) max(0, now()->diffInSeconds($submission->endsAt($assessment), false)) }}">
            @csrf
            <div class="card-header d-flex justify-content-between align-items-center gap-2 sticky-top bg-white"><h2 class="fs-17 mb-0">Questions</h2><span class="meta-chip" id="time-left" role="timer"></span></div>
            <div class="card-body">
                <p class="text-muted">Your answers are sent when you submit, or when the time is over. Keep this page open.</p>
                @foreach ($questions as $question)
                    <fieldset class="mb-4">
                        <legend class="fs-16"><div style="white-space: pre-line">{{ $loop->iteration }}. {{ $question->question }}</div><small class="text-muted">{{ $question->marks }} {{ Str::plural('mark', $question->marks) }}</small></legend>
                        @foreach ($question->options as $index => $option)<div class="form-check"><input type="radio" class="form-check-input" id="q-{{ $question->id }}-{{ $index }}" name="answers[{{ $question->id }}]" value="{{ $index }}"><label class="form-check-label" for="q-{{ $question->id }}-{{ $index }}">{{ $option }}</label></div>@endforeach
                    </fieldset>
                @endforeach
            </div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Submit Quiz</button></div>
        </form>
    @elseif ($assessment->mode === 'online')
        <section class="card">
            <div class="card-header"><h2 class="fs-17 mb-0">Quiz</h2></div>
            @if ($assessment->marks_released_at)
                <div class="card-body">
                    @foreach ($questions as $question)
                        @php($chosen = $submission?->answers[$question->id] ?? null)
                        <div class="mb-4"><div class="fw-bold" style="white-space: pre-line">{{ $loop->iteration }}. {{ $question->question }}</div><ol type="A" class="mb-0">@foreach ($question->options as $index => $option)<li @class(['text-success fw-bold' => $index === $question->answer, 'text-danger' => $index === $chosen && $index !== $question->answer])>{{ $option }}{{ $index === $question->answer ? ' (Correct)' : '' }}{{ $index === $chosen ? ' (Your Answer)' : '' }}</li>@endforeach</ol></div>
                    @endforeach
                </div>
            @elseif ($submission?->submitted_at)<div class="card-body">You submitted this quiz on {{ format_date($submission->submitted_at) }}, {{ format_time($submission->submitted_at) }}. Your marks appear when your teacher releases them.</div>
            @elseif ($submission?->started_at)<div class="card-body">The time for this quiz is over and no answers were received. Contact your teacher.</div>
            @elseif ($canWork)
                <div class="card-body">You have {{ $assessment->duration_minutes }} minutes from when you start, or until the quiz closes if that is sooner. You can take it once.</div>
                <div class="card-footer text-end"><form method="POST" action="{{ route('student.classes.assessments.start', [$class, $assessment]) }}">@csrf<button type="submit" class="btn btn-primary">Start Quiz</button></form></div>
            @else<div class="card-body">{{ $opened ? 'This quiz is closed.' : 'This quiz is not open yet.' }}</div>@endif
        </section>
    @endif
</div>
@endsection

@if ($inProgress)
@push('scripts')
<script>
(() => {
    const form = document.getElementById('quiz');
    const label = document.getElementById('time-left');
    const end = Date.now() + Number(form.dataset.seconds) * 1000;
    let sent = false;
    form.addEventListener('submit', event => { if (sent) event.preventDefault(); sent = true; });
    const tick = () => {
        const left = Math.max(0, Math.ceil((end - Date.now()) / 1000));
        label.textContent = `${Math.floor(left / 60)}:${String(left % 60).padStart(2, '0')} left`;
        if (left === 0 && !sent) form.requestSubmit();
    };
    tick();
    setInterval(tick, 1000);
})();
</script>
@endpush
@endif

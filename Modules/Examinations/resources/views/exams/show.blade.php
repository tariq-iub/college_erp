@extends('layouts.app')
@section('title', $exam->title)
@section('page-title', 'Exams')

@section('content')
@php($open = $exam->published_at === null)
<div class="content">
    <x-page-header :title="$exam->title" :subtitle="collect([$exam::KINDS[$exam->kind], $program?->program, $program?->session, 'Semester '.$exam->semester_number])->filter()->join(' · ')">
        <x-slot:actions>
            @if ($open)<a href="{{ route('examinations.exams.edit', $exam) }}" class="btn btn-outline-primary">Edit Exam</a>@else<a href="{{ route('examinations.exams.results', $exam) }}" class="btn btn-primary">View Results</a>@endif
            <a href="{{ route('examinations.exams.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Exams</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Exam Details</h2><x-status-badge :active="$open ? null : true" :label="$exam->statusLabel()" /></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><small class="text-muted d-block">Dates</small>{{ format_date($exam->starts_on) }} – {{ format_date($exam->ends_on) }}</div>
            <div class="col-md-4"><small class="text-muted d-block">Grade Scheme</small>{{ $exam->scheme->name }}</div>
            <div class="col-md-4"><small class="text-muted d-block">Result Date</small>{{ $exam->result_date ? format_date($exam->result_date) : '—' }}</div>
        </div></div>
        <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
            @if ($open && $entered->sum() === 0)<form method="POST" action="{{ route('examinations.exams.destroy', $exam) }}" data-confirm-delete="Delete this exam and its date sheet? This cannot be undone." data-confirm-title="Delete Exam?" data-confirm-button="Delete Exam">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete Exam</button></form>@endif
            <a href="{{ route('examinations.exams.slips.index', $exam) }}" class="btn btn-outline-primary">Roll Number Slips</a>
        </div>
    </section>

    <x-directory-table title="Papers" :records="$exam->papers" record-label="paper" class="mb-4">
        <thead><tr><th scope="col">Course</th><th scope="col">Date and Time</th><th scope="col">Venue</th><th scope="col">Marks</th><th scope="col">Marks Entered</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($exam->papers as $paper)
            <tr>
                <td><span class="fw-bold">{{ $courses[$paper->course_id]->code }}</span><span class="d-block small text-muted">{{ $courses[$paper->course_id]->title }}</span></td>
                <td class="text-nowrap">{{ $paper->held_on ? format_date($paper->held_on) : 'Not Set' }}@if ($paper->held_on)<span class="d-block small text-muted">{{ format_time($paper->starts_at) }} – {{ format_time($paper->ends_at) }}</span>@endif</td>
                <td>{{ $paper->venue ?? '—' }}</td><td>{{ $paper->sessional_total }} + {{ $paper->final_total }}</td><td>{{ $entered[$paper->id] }} of {{ $candidates[$paper->id]->count() }}</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('examinations.exams.marks.edit', [$exam, $paper]) }}" class="action-btn" title="{{ $open ? 'Enter Marks' : 'View Marks' }}" aria-label="{{ $open ? 'Enter Marks' : 'View Marks' }}"><i class="ti {{ $open ? 'ti-edit' : 'ti-eye' }}" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Papers" icon="ti-file-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    @if ($open)
        <form method="POST" action="{{ route('examinations.exams.sheet.import', $exam) }}" enctype="multipart/form-data" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-1">Import University Marks</h2><p class="small text-muted mb-0">Download the mark sheet, fill it in a spreadsheet program, and save it as CSV. Enter A for a student who was absent. Blank cells leave marks as they are, and nothing is saved if any row has a problem.</p></div>
            <div class="card-body"><label class="form-label" for="sheet">Mark Sheet <span class="text-danger">*</span></label><input type="file" id="sheet" name="sheet" accept=".csv" class="form-control @error('sheet') is-invalid @enderror" required><div class="form-text">CSV, up to 2 MB.</div></div>
            <div class="card-footer d-flex justify-content-end gap-2"><a href="{{ route('examinations.exams.sheet.download', $exam) }}" class="btn btn-outline-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download Mark Sheet</a><button type="submit" class="btn btn-primary"><i class="ti ti-upload me-2" aria-hidden="true"></i>Import Marks</button></div>
        </form>
    @endif

    @if (auth()->user()->canAccessRoute('examinations.publication.store'))
        @if ($open)
            <form method="POST" action="{{ route('examinations.publication.store', $exam) }}" class="card">
                @csrf
                <div class="card-header"><h2 class="fs-17 mb-1">Publish Results</h2><p class="small text-muted mb-0">Publishing works out grades, shows results to students, and locks the marks. Every student needs marks or an absence in each paper.</p></div>
                <div class="card-body"><label class="form-label" for="result_date">Result Date <span class="text-danger">*</span></label><input type="date" id="result_date" name="result_date" max="{{ today()->toDateString() }}" value="{{ old('result_date', today()->toDateString()) }}" class="form-control @error('result_date') is-invalid @enderror" required></div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-lock me-2" aria-hidden="true"></i>Publish Results</button></div>
            </form>
        @else
            <form method="POST" action="{{ route('examinations.publication.destroy', $exam) }}" class="card" data-confirm-delete="Students will no longer see these results, and transcripts will leave them out until they are published again." data-confirm-title="Withdraw Results?" data-confirm-button="Withdraw Results">
                @csrf @method('DELETE')
                <div class="card-header"><h2 class="fs-17 mb-1">Withdraw Results</h2><p class="small text-muted mb-0">Withdraw the results to correct marks, then publish them again.</p></div>
                <div class="card-body"><label class="form-label" for="reason">Reason <span class="text-danger">*</span></label><input id="reason" name="reason" maxlength="500" value="{{ old('reason') }}" class="form-control @error('reason') is-invalid @enderror" required></div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-outline-danger">Withdraw Results</button></div>
            </form>
        @endif
    @endif
</div>
@endsection

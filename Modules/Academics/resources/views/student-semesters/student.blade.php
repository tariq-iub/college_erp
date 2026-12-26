@extends('layouts.app')
@section('title', 'Student Semesters')
@section('page-title', 'Semester Enrollment')

@section('content')
<div class="content">
    <x-page-header :title="$student?->name ?? 'Student'" :subtitle="collect([$registration->college_roll_number, $sessionProgram->program?->title, $sessionProgram->academicSession?->name, $sessionProgram->university?->name])->filter()->join(' · ')">
        <x-slot:actions>
            @if (auth()->user()->canAccessRoute('registrations.show'))<a href="{{ route('registrations.show', $registration->id) }}" class="btn btn-outline-primary">View Registration</a>@endif
            @unless ($sessionProgram->trashed())<a href="{{ route('student-semesters.show', $sessionProgram) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Students</a>@endunless
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    @if ($canChange)
        <form method="POST" action="{{ route('student-semesters.courses.store', $registration->id) }}" class="card mb-4">
            @csrf
            <input type="hidden" name="semester_id" value="{{ $current->id }}">
            <div class="card-header"><h2 class="fs-17 mb-0">Register a Course in Semester {{ $current->semester_number }}</h2></div>
            <div class="card-body">
                <label class="form-label" for="course_id">Course <span class="text-danger">*</span></label>
                <select id="course_id" name="course_id" class="form-select erp-select2" required>
                    <option value="">Select Course</option>
                    @foreach ($courses as $course)<option value="{{ $course->id }}">{{ $course->course_code }} — {{ $course->title }} ({{ isset($planned[$course->id]) ? 'Semester '.$planned[$course->id] : 'Not in Study Plan' }})</option>@endforeach
                </select>
            </div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Register Course</button></div>
        </form>
    @endif

    @forelse ($semesters as $semester)
        @php($registered = $semester->courses->where('status', 'registered'))
        <section class="card mb-4">
            <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div>
                    <h2 class="fs-17 mb-1">Semester {{ $semester->semester_number }}</h2>
                    <p class="small text-muted mb-0">{{ format_date($semester->started_on) }} – {{ $semester->ended_on ? format_date($semester->ended_on) : 'Present' }} · {{ $semester->section ? 'Section '.$semester->section->name : 'No Section' }} · {{ $registered->count() }} {{ Str::plural('course', $registered->count()) }}, {{ $registered->sum('credit_hours') }} credits</p>
                </div>
                <x-status-badge :active="$semester->status === 'repeated' ? false : ($semester->status === 'current' ? null : true)" :label="\Modules\Academics\Models\StudentSemester::STATUSES[$semester->status]" />
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table erp-directory-table mb-0 align-middle" aria-label="Courses in Semester {{ $semester->semester_number }}">
                        <thead><tr><th scope="col">Course</th><th scope="col">Credits</th><th scope="col">Category</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
                        <tbody>
                        @forelse ($semester->courses as $item)
                            <tr>
                                <td><span class="fw-bold">{{ $item->course?->course_code }}</span><span class="d-block small text-muted">{{ $item->course?->title }}</span></td>
                                <td>{{ $item->credit_hours }}</td>
                                <td>{{ $item->course_category ? Str::headline($item->course_category) : 'Not in Study Plan' }}@if ($item->is_repeat)<span class="d-block small text-muted">Repeat</span>@endif</td>
                                <td><x-status-badge :active="$item->status === 'registered'" :label="Str::headline($item->status)" /></td>
                                <td class="text-end">
                                    <div class="action-group">
                                        @if ($canChange && $semester->is($current) && $item->status === 'registered')
                                            <form method="POST" action="{{ route('student-semesters.courses.destroy', [$registration->id, $item->id]) }}" data-confirm-delete="Drop {{ $item->course?->course_code }} from this semester?" data-confirm-title="Drop Course?" data-confirm-button="Drop Course">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Drop Course" aria-label="Drop Course"><i class="ti ti-x" aria-hidden="true"></i></button></form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <x-directory-empty columns="5" title="No Courses Registered" icon="ti-book-off" />
                        @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
            @if ($loop->first && $registration->status === 'active')
                <div class="card-footer d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="small text-muted">Entered by mistake? {{ $semester->status === 'completed' ? 'Undoing reopens this semester.' : ($semesters->count() > 1 ? 'Undoing removes this semester and its courses, and reopens the previous one.' : 'Undoing removes this semester and its courses.') }}</span>
                    <form method="POST" action="{{ route('student-semesters.undo', [$registration->id, $semester->id]) }}" data-confirm-delete="{{ $semester->status === 'completed' ? 'This semester will be reopened.' : 'Semester '.$semester->semester_number.' and its course registrations will be removed.' }}" data-confirm-title="Undo Last Change?" data-confirm-button="Undo">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Undo Last Change</button></form>
                </div>
            @endif
        </section>
    @empty
        <div class="card"><div class="card-body text-center text-muted py-5">No semester has been started for this student.</div></div>
    @endforelse
</div>
@endsection

@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>$(() => $('select.erp-select2').select2({width: '100%', selectionCssClass: 'form-select erp-select2-selection', dropdownCssClass: 'erp-select2-dropdown'}));</script>
@endpush

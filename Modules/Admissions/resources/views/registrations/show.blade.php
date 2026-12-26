@extends('layouts.app')

@section('title', 'View Registration')
@section('page-title', 'Student Registration')

@section('content')
<div class="content">
    <x-page-header title="Student Registration" subtitle="View the student's program and registration details.">
        <x-slot:actions>
            <a href="{{ route('registrations.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Registrations</a>
            @if($registration->status !== 'pending' && auth()->user()->canAccessRoute('student-semesters.student'))<a href="{{ route('student-semesters.student', $registration->id) }}" class="btn btn-outline-primary">View Semesters</a>@endif
            <a href="{{ route('registrations.edit', $registration) }}" class="btn btn-primary"><i class="ti ti-edit me-2" aria-hidden="true"></i>Edit Registration</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if($application && auth()->user()->canAccessRoute('admission-applications.show'))
        <div class="alert alert-info" role="status">{{ $registration->status === 'pending' ? 'This registration becomes active when the admission is confirmed.' : 'This registration came from an admission application.' }} <a class="alert-link" href="{{ route('admission-applications.show', $application) }}">View Admission Application</a></div>
    @endif

    <div class="row g-4">
        <div class="col-lg-4">
            @if($student)
                @include('admissions::students.partials.profile-card', ['student' => $student])
            @else
                <div class="card"><div class="card-body text-muted">Student profile is unavailable.</div></div>
            @endif
        </div>

        <div class="col-lg-8">
            <section class="card" aria-labelledby="registration-details-title">
                <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="bg-primary bg-opacity-10 text-primary rounded p-2 d-inline-flex" aria-hidden="true"><i class="ti ti-school fs-20"></i></span>
                        <div><h2 id="registration-details-title" class="fs-17 mb-1">Registration Details</h2><p class="text-muted small mb-0">Program and academic session information</p></div>
                    </div>
                    <x-status-badge :active="$registration->status === 'active' ? true : ($registration->status === 'dropped' ? false : null)" :label="\Illuminate\Support\Str::headline($registration->status)" />
                </div>
                <div class="card-body">
                    <div class="border rounded bg-light p-3 mb-4">
                        <div class="d-flex align-items-start gap-3">
                            <span class="text-primary" aria-hidden="true"><i class="ti ti-book fs-20"></i></span>
                            <div><div class="text-muted small mb-1">Program</div><h3 class="fs-18 mb-1">{{ $registration->sessionProgram?->program?->title ?: '—' }}</h3><div class="text-muted"><i class="ti ti-calendar-event me-1" aria-hidden="true"></i>{{ $registration->sessionProgram?->academicSession?->name ?: '—' }}</div></div>
                        </div>
                    </div>

                    <h3 class="fs-16 mb-3">Registration Information</h3>
                    <div class="row g-3">
                        @foreach([
                            ['College Roll Number', $registration->college_roll_number, 'ti-id-badge-2'],
                            ['Registration Number', $registration->registration_no, 'ti-file-certificate'],
                            ['Roll Number', $registration->roll_no, 'ti-hash'],
                            ['Current Semester', $semester ? 'Semester '.$semester->number.($semester->section ? ' · Section '.$semester->section : '') : null, 'ti-stairs-up'],
                            ['Registration Date', $registration->enrollment_date?->format(setting('date_format', 'd-m-Y')), 'ti-calendar'],
                        ] as [$label, $value, $icon])
                            <div class="col-sm-6">
                                <div class="border rounded p-3 h-100 d-flex align-items-start gap-3">
                                    <span class="text-primary" aria-hidden="true"><i class="ti {{ $icon }} fs-20"></i></span>
                                    <div class="min-w-0"><div class="text-muted small mb-1">{{ $label }}</div><div class="fw-semibold text-gray-9 text-break">{{ $value ?: '—' }}</div></div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="border-top mt-4 pt-4">
                        <h3 class="fs-16 mb-2"><i class="ti ti-message-circle me-2 text-primary" aria-hidden="true"></i>Remarks</h3>
                        <p class="text-muted mb-0 text-break">{{ $registration->remarks ?: '—' }}</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</div>
@endsection

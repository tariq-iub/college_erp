@extends('layouts.app')
@section('title', 'Admission Application')
@section('page-title', 'Admission Application')

@section('content')
@php($student = $application->student)
@php($user = auth()->user())
@php($profileReady = ! $student->trashed() && $student->status !== 'draft')
<div class="content">
    <x-page-header title="Admission Application" :subtitle="trim($student->first_name.' '.$student->last_name)">
        <x-slot:actions>
            <a href="{{ route('admission-applications.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Applications</a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <div class="row g-4">
        <div class="col-lg-7">
            <section class="card mb-4">
                <div class="card-header d-flex justify-content-between align-items-center gap-2">
                    <h2 class="fs-17 mb-0">Application Details</h2>
                    <x-status-badge :active="$application->badge()" :label="$application->label()" />
                </div>
                <div class="card-body">
                    <div class="row g-4">
                        @foreach ([
                            'Program' => $offering?->program,
                            'Academic Session' => $offering?->session,
                            'Affiliated University' => $offering?->university,
                            'Seats Filled' => $offering ? $filled.' / '.($offering->allowed_seats ?: 'No Limit') : null,
                            'Father Name' => $student->father_name,
                            'CNIC / B-Form' => $student->cnic,
                            'Mobile Number' => $student->contact_no,
                            'Email Address' => $student->email,
                        ] as $label => $value)
                            <div class="col-md-6"><span class="text-muted d-block">{{ $label }}</span><span class="fw-semibold text-break">{{ $value ?: '—' }}</span></div>
                        @endforeach
                        @if ($application->remarks)<div class="col-12"><span class="text-muted d-block">Remarks</span>{{ $application->remarks }}</div>@endif
                    </div>
                </div>
                <div class="card-footer d-flex flex-wrap gap-2">
                    @if ($user->canAccessRoute('students.edit') && ! $student->trashed())
                        <a href="{{ $profileReady ? route('students.show', $student->id) : route('students.edit', $student->id) }}" class="btn btn-outline-primary">{{ $profileReady ? 'View Student Profile' : 'Complete Student Profile' }}</a>
                    @endif
                    @if ($application->inquiry && ! $application->inquiry->trashed() && $user->canAccessRoute('admission-inquiries.show'))
                        <a href="{{ route('admission-inquiries.show', $application->inquiry) }}" class="btn btn-outline-secondary">View Inquiry</a>
                    @endif
                </div>
            </section>

            <section class="card mb-4">
                <div class="card-header"><h2 class="fs-17 mb-0">Applicant Record</h2></div>
                <ul class="list-group list-group-flush">
                    <li class="list-group-item d-flex justify-content-between gap-3"><span>Student Profile</span><x-status-badge :active="$profileReady ? true : null" :label="$student->trashed() ? 'Deleted' : ($profileReady ? 'Complete' : 'Incomplete')" /></li>
                    <li class="list-group-item d-flex justify-content-between gap-3"><span>Documents Uploaded</span><span class="fw-semibold">{{ $documents }}</span></li>
                    @foreach ($student->academics as $academic)
                        <li class="list-group-item d-flex justify-content-between gap-3"><span>{{ $academic->degree_level }}<span class="d-block small text-muted">{{ $academic->board_university }}, {{ $academic->passing_year }}</span></span><span class="fw-semibold">{{ $academic->percentage }}%</span></li>
                    @endforeach
                    @forelse ($tests as $test)
                        <li class="list-group-item d-flex justify-content-between gap-3"><span>{{ $test->test_title }}<span class="d-block small text-muted">{{ $test->program?->title }}</span></span><span class="text-end"><span class="fw-semibold">{{ $test->percentage }}%</span><span class="d-block small text-muted">{{ Str::headline($test->status) }}</span></span></li>
                    @empty
                        <li class="list-group-item text-muted">No admission test results recorded.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        <div class="col-lg-5">
            @if (in_array($application->status, ['applied', 'offered'], true))
                <section class="card mb-4">
                    <div class="card-header"><h2 class="fs-17 mb-0">Admission Offer</h2></div>
                    <form method="POST" action="{{ route('admission-applications.offer', $application) }}">
                        @csrf
                        <div class="card-body">
                            @unless ($profileReady)<div class="alert alert-info" role="status">Complete the student profile before issuing an offer.</div>@endunless
                            <label class="form-label" for="offer_expires_on">Offer Expires On <span class="text-danger">*</span></label>
                            <input type="date" id="offer_expires_on" name="offer_expires_on" min="{{ today()->toDateString() }}" value="{{ old('offer_expires_on', $application->offer_expires_on?->toDateString() ?? today()->addDays(14)->toDateString()) }}" class="form-control @error('offer_expires_on') is-invalid @enderror" required>
                            @error('offer_expires_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            <div class="form-text">An offer does not hold a seat. The seat is taken when the offer is accepted.</div>
                        </div>
                        <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                            <button type="submit" @class(['btn', $application->status === 'applied' ? 'btn-primary' : 'btn-outline-primary']) @disabled(! $profileReady)>{{ $application->status === 'applied' ? 'Issue Offer' : 'Update Offer' }}</button>
                            @if ($application->status === 'offered')<button type="submit" form="accept-offer" class="btn btn-primary" @disabled($application->offerExpired())><i class="ti ti-check me-2" aria-hidden="true"></i>Accept Offer</button>@endif
                        </div>
                    </form>
                    @if ($application->status === 'offered')<form method="POST" id="accept-offer" action="{{ route('admission-applications.accept', $application) }}">@csrf</form>@endif
                </section>
            @endif

            @if ($registration)
                <section class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Registration and Fee</h2><x-status-badge :active="$registration->status === 'active' ? true : null" :label="Str::headline($registration->status)" /></div>
                    <ul class="list-group list-group-flush">
                        @foreach (['College Roll Number' => $registration->college_roll_number ?: 'Not Assigned', 'Billed' => format_currency($registration->billed), 'Paid and Discounted' => format_currency($registration->credited), 'Balance' => format_currency($registration->balance), 'Unpaid Challans' => $registration->unpaid_challans] as $label => $value)
                            <li class="list-group-item d-flex justify-content-between gap-3"><span class="text-muted">{{ $label }}</span><span class="fw-semibold">{{ $value }}</span></li>
                        @endforeach
                    </ul>
                    <div class="card-footer d-flex flex-wrap gap-2">
                        @if ($registration->status !== 'deleted' && $user->canAccessRoute('finance.ledgers.show'))<a href="{{ route('finance.ledgers.show', $application->registration_id) }}" class="btn btn-outline-primary">Open Student Ledger</a>@endif
                        @if ($registration->status !== 'deleted' && $user->canAccessRoute('registrations.edit'))<a href="{{ route('registrations.edit', $application->registration_id) }}" class="btn btn-outline-secondary">{{ $registration->college_roll_number ? 'Edit Registration' : 'Assign Roll Number' }}</a>@endif
                    </div>
                </section>
            @endif

            @if ($application->status === 'fee_pending')
                <section class="card mb-4">
                    <div class="card-header"><h2 class="fs-17 mb-0">Confirm Without Payment</h2></div>
                    <form method="POST" action="{{ route('admission-applications.confirm', $application) }}">
                        @csrf
                        <div class="card-body">
                            <p class="text-muted">The admission is confirmed automatically when Finance marks an admission challan as paid. Use this only when no payment is due now, such as a full scholarship.</p>
                            <label class="form-label" for="confirmation_reason">Reason <span class="text-danger">*</span></label>
                            <textarea id="confirmation_reason" name="confirmation_reason" rows="2" maxlength="1000" class="form-control @error('confirmation_reason') is-invalid @enderror" required>{{ old('confirmation_reason') }}</textarea>
                            @error('confirmation_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary">Confirm Admission</button></div>
                    </form>
                </section>
            @endif

            @if (in_array($application->status, ['applied', 'offered', 'fee_pending'], true))
                <section class="card mb-4">
                    <div class="card-header"><h2 class="fs-17 mb-0">Close Application</h2></div>
                    <form method="POST" action="{{ route('admission-applications.close', $application) }}" data-confirm-delete="{{ $application->status === 'fee_pending' ? 'The seat will be released and unpaid challans will be cancelled.' : 'The application will be closed.' }}" data-confirm-title="Close Application?" data-confirm-button="Close Application">
                        @csrf
                        <div class="card-body">
                            <div class="mb-3">
                                <label class="form-label" for="outcome">Outcome <span class="text-danger">*</span></label>
                                <select id="outcome" name="outcome" class="form-select @error('outcome') is-invalid @enderror" required>
                                    <option value="withdrawn" @selected(old('outcome') === 'withdrawn')>Withdrawn by Applicant</option>
                                    @if ($application->status !== 'fee_pending')<option value="rejected" @selected(old('outcome') === 'rejected')>Rejected by College</option>@endif
                                </select>
                                @error('outcome')<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <label class="form-label" for="reason">Reason <span class="text-danger">*</span></label>
                            <textarea id="reason" name="reason" rows="2" maxlength="1000" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
                            @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-danger">Close Application</button></div>
                    </form>
                </section>
            @endif

            <section class="card">
                <div class="card-header"><h2 class="fs-17 mb-0">Progress</h2></div>
                <ul class="list-group list-group-flush">
                    @foreach (['Applied' => $application->created_at, 'Offered' => $application->offered_at, 'Offer Accepted' => $application->accepted_at, 'Confirmed' => $application->confirmed_at, 'Closed' => $application->closed_at] as $label => $time)
                        @if ($time)<li class="list-group-item d-flex justify-content-between gap-3"><span>{{ $label }}@if ($label === 'Confirmed' && $application->confirmed_through)<span class="d-block small text-muted">{{ $application->confirmed_through }}</span>@endif</span><span class="text-end">{{ format_date($time) }}<span class="d-block small text-muted">{{ format_time($time) }}</span></span></li>@endif
                    @endforeach
                    @if ($application->decision_reason)<li class="list-group-item"><span class="text-muted d-block">Reason</span>{{ $application->decision_reason }}</li>@endif
                </ul>
            </section>
        </div>
    </div>
</div>
@endsection

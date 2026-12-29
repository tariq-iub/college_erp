@extends('layouts.app')
@section('title', 'Add Admission Application')
@section('page-title', 'Add Admission Application')

@section('content')
<div class="content">
    <x-page-header title="Add Admission Application" :subtitle="$inquiry ? 'From the inquiry of '.$inquiry->student_name.'.' : 'Start an application for an existing student.'">
        <x-slot:actions>
            <a href="{{ $inquiry ? route('admission-inquiries.show', $inquiry) : route('admission-applications.index') }}" class="btn btn-outline-secondary">{{ $inquiry ? 'Back to Inquiry' : 'Back to Applications' }}</a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <form method="POST" action="{{ route('admission-applications.store') }}" class="card">
        @csrf
        @if ($inquiry)<input type="hidden" name="admission_inquiry_id" value="{{ $inquiry->id }}">@endif
        <div class="card-header"><h2 class="fs-17 mb-0">Application Details</h2></div>
        <div class="card-body">
            <div class="row g-3">
                @if ($student)
                    <div class="col-12">
                        <div @class(['alert mb-0', $student->trashed() ? 'alert-danger' : 'alert-info']) role="status">
                            @if ($student->trashed())
                                A deleted student has the CNIC {{ $inquiry->cnic }}. Restore the student from the Student Directory first.
                            @else
                                {{ trim($student->first_name.' '.$student->last_name) }} already has a student record with the CNIC {{ $student->cnic }}. The application will use that record.
                            @endif
                        </div>
                    </div>
                @elseif ($inquiry)
                    @php([$firstName, $lastName] = array_pad(explode(' ', trim($inquiry->student_name), 2), 2, ''))
                    @foreach ([
                        'first_name' => ['First Name', $firstName, 'text', true],
                        'last_name' => ['Last Name', $lastName, 'text', false],
                        'father_name' => ['Father Name', $inquiry->father_name, 'text', true],
                        'cnic' => ['CNIC / B-Form', $inquiry->cnic, 'text', true],
                        'contact_no' => ['Mobile Number', $inquiry->contact_number, 'tel', true],
                        'email' => ['Email Address', $inquiry->email, 'email', false],
                        'dob' => ['Date of Birth', '', 'date', true],
                    ] as $field => [$label, $value, $type, $required])
                        <div class="col-md-4">
                            <label class="form-label" for="{{ $field }}">{{ $label }} @if ($required)<span class="text-danger">*</span>@endif</label>
                            <input type="{{ $type }}" id="{{ $field }}" name="{{ $field }}" value="{{ old($field, $value) }}" class="form-control @error($field) is-invalid @enderror" @required($required)
                                   @if ($field === 'cnic') data-mask="cnic" inputmode="numeric" maxlength="15" placeholder="00000-0000000-0" @elseif ($field === 'contact_no') data-mask="phone" inputmode="numeric" maxlength="12" placeholder="0300-1234567" @elseif ($field === 'dob') max="{{ today()->toDateString() }}" @else maxlength="255" @endif>
                            @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    @endforeach
                    <div class="col-md-4">
                        <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select Gender</option>
                            @foreach (['Male', 'Female', 'Other'] as $gender)<option @selected(old('gender') === $gender)>{{ $gender }}</option>@endforeach
                        </select>
                        @error('gender')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @else
                    <div class="col-md-6">
                        <label class="form-label" for="student_id">Student <span class="text-danger">*</span></label>
                        <select id="student_id" name="student_id" class="form-select erp-select2" required>
                            <option value="">Select Student</option>
                            @foreach ($students as $option)
                                <option value="{{ $option->id }}" @selected((int) old('student_id') === $option->id)>{{ trim($option->first_name.' '.$option->last_name) }} — {{ $option->cnic }}</option>
                            @endforeach
                        </select>
                        @error('student_id')<div class="text-danger small">{{ $message }}</div>@enderror
                        <div class="form-text">New applicants start from an admission inquiry or the Student Directory.</div>
                    </div>
                @endif
                <div class="col-md-6">
                    <label class="form-label" for="session_program_id">Program <span class="text-danger">*</span></label>
                    <select id="session_program_id" name="session_program_id" class="form-select erp-select2" required>
                        <option value="">Select Program</option>
                        @foreach ($offerings as $offering)
                            <option value="{{ $offering->id }}" data-program="{{ $offering->program }}" data-session="{{ $offering->session }}" data-university="{{ $offering->university }}" @selected((int) old('session_program_id', $preferred) === $offering->id)>{{ collect([$offering->program, $offering->session, $offering->university])->filter()->join(' — ') }}</option>
                        @endforeach
                    </select>
                    @error('session_program_id')<div class="text-danger small">{{ $message }}</div>@enderror
                    @if ($offerings->isEmpty())<div class="form-text">No programs are open for admission{{ $inquiry ? ' in the session of this inquiry' : '' }}.</div>@endif
                </div>
                <div class="col-12">
                    <label class="form-label" for="remarks">Remarks</label>
                    <textarea id="remarks" name="remarks" rows="2" maxlength="1000" class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks') }}</textarea>
                    @error('remarks')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <div class="card-footer d-flex justify-content-between">
            <a href="{{ route('admission-applications.index') }}" class="btn btn-outline-secondary">Cancel</a>
            <button type="submit" class="btn btn-primary" @disabled($student?->trashed())><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Application</button>
        </div>
    </form>
</div>
@endsection

@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
$(() => {
    const options = {width: '100%', selectionCssClass: 'form-select erp-select2-selection', dropdownCssClass: 'erp-select2-dropdown'};
    $('#student_id').select2(options);
    $('#session_program_id').select2({
        ...options,
        // Every word must appear somewhere in the program, session, or university.
        matcher: (params, item) => {
            const text = item.text.toLowerCase();
            return (params.term ?? '').toLowerCase().split(/\s+/).every(word => text.includes(word)) ? item : null;
        },
        templateResult: item => {
            if (!item.id) return item.text;
            const {program, session, university} = item.element.dataset;
            return $('<span>').addClass('d-flex flex-column').append(
                $('<span>').addClass('fw-semibold').text(program),
                [session, university].filter(Boolean).map(line => $('<small>').addClass('text-muted').text(line)),
            );
        },
        templateSelection: item => item.id ? item.element.dataset.program : item.text,
    });
});
</script>
@endpush

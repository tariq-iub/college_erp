@php
    $isEdit = $admissionInquiry->exists;
    $checkedProgramIds = array_map('intval', (array) old('programs', $selectedProgramIds));
@endphp

@if (! $session)
    <div class="alert alert-warning d-flex align-items-start" role="alert">
        <i class="ti ti-alert-triangle fs-20 me-2 mt-1" aria-hidden="true"></i>
        <div>No active academic session is available. Set a current active session before creating an admission inquiry.</div>
    </div>
@endif

<div class="card">
    <div class="card-header">
        <h2 class="fs-17 mb-0">Inquiry Information</h2>
    </div>

    <form method="POST" action="{{ $isEdit ? route('admission-inquiries.update', $admissionInquiry) : route('admission-inquiries.store') }}">
        @csrf
        @if ($isEdit)
            @method('PUT')
        @endif

        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <label for="student_name" class="form-label">Student Name <span class="text-danger">*</span></label>
                    <input type="text"
                           id="student_name"
                           name="student_name"
                           value="{{ old('student_name', $admissionInquiry->student_name) }}"
                           class="form-control @error('student_name') is-invalid @enderror"
                           placeholder="e.g., Muhammad Ali"
                           maxlength="255"
                           required>
                    @error('student_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="father_name" class="form-label">Father Name <span class="text-danger">*</span></label>
                    <input type="text"
                           id="father_name"
                           name="father_name"
                           value="{{ old('father_name', $admissionInquiry->father_name) }}"
                           class="form-control @error('father_name') is-invalid @enderror"
                           placeholder="e.g., Ahmed Ali"
                           maxlength="255"
                           required>
                    @error('father_name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="cnic" class="form-label">CNIC <span class="text-danger">*</span></label>
                    <input type="text"
                           id="cnic"
                           name="cnic"
                           value="{{ old('cnic', $admissionInquiry->cnic) }}"
                           class="form-control @error('cnic') is-invalid @enderror"
                           data-mask="cnic"
                           maxlength="15"
                           inputmode="numeric"
                           placeholder="31303-1234567-1"
                           required>
                    <div class="form-text">Enter 13 digits in the format 31303-1234567-1.</div>
                    @error('cnic')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="contact_number" class="form-label">Contact Number <span class="text-danger">*</span></label>
                    <input type="tel"
                           id="contact_number"
                           name="contact_number"
                           value="{{ old('contact_number', $admissionInquiry->contact_number) }}"
                           class="form-control @error('contact_number') is-invalid @enderror"
                           data-mask="phone"
                           maxlength="12"
                           inputmode="numeric"
                           placeholder="0300-1234567"
                           required>
                    <div class="form-text">Enter a Pakistani mobile number in the format 0300-1234567.</div>
                    @error('contact_number')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="email" class="form-label">Email Address</label>
                    <input type="email"
                           id="email"
                           name="email"
                           value="{{ old('email', $admissionInquiry->email) }}"
                           class="form-control @error('email') is-invalid @enderror"
                           placeholder="e.g., student@example.com"
                           maxlength="255">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="session_display" class="form-label">Academic Session</label>
                    <input type="text"
                           id="session_display"
                           class="form-control"
                           value="{{ $session ? $session->name . ($session->code ? ' (' . $session->code . ')' : '') : 'No Active Session' }}"
                           readonly>
                    <div class="form-text">{{ $isEdit ? 'The inquiry remains linked to its original academic session.' : 'The inquiry is automatically linked to the current active academic session.' }}</div>
                </div>

                <div class="col-12">
                    <label for="address" class="form-label">Address</label>
                    <textarea id="address"
                              name="address"
                              rows="3"
                              class="form-control @error('address') is-invalid @enderror"
                              placeholder="Optional residential or mailing address">{{ old('address', $admissionInquiry->address) }}</textarea>
                    @error('address')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-12">
                    <label class="form-label" id="interested-programs-label">Interested Programs <span class="text-danger">*</span></label>
                    @if ($programs->isEmpty())
                        <div class="alert alert-warning mb-0" role="alert">No programs are registered under this academic session yet. Assign programs to the session to enable program selection.</div>
                    @else
                        <div class="border rounded p-3" role="group" aria-labelledby="interested-programs-label">
                            <div class="row g-2">
                                @foreach ($programs as $program)
                                    <div class="col-md-6">
                                        <div class="form-check">
                                            <input class="form-check-input @error('programs') is-invalid @enderror"
                                                   type="checkbox"
                                                   name="programs[]"
                                                   id="program-{{ $program->id }}"
                                                   value="{{ $program->id }}"
                                                   @checked(in_array($program->id, $checkedProgramIds, true))>
                                            <label class="form-check-label" for="program-{{ $program->id }}">
                                                {{ $program->title }}@if ($program->code) <span class="text-secondary small">({{ $program->code }})</span>@endif
                                            </label>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    @endif
                    @error('programs')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                    @error('programs.*')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <div class="card-footer d-flex flex-wrap gap-2">
            <button type="submit" class="btn btn-primary" @disabled(! $session && ! $isEdit)>
                <i class="ti ti-device-floppy me-2" aria-hidden="true"></i>{{ $isEdit ? 'Update Inquiry' : 'Save Inquiry' }}
            </button>
            <a href="{{ route('admission-inquiries.index') }}" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

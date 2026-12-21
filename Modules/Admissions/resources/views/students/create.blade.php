@extends('layouts.app')

@php
    $isEdit = isset($student);
    $presentAddress = $isEdit ? $student->addresses->where('address_type', 'present')->first() : null;
    $permanentAddress = $isEdit ? $student->addresses->where('address_type', 'permanent')->first() : null;
    $existingPhoto = $isEdit ? $student->getFirstMediaUrl() : null;
    $academics = ($isEdit && $student->academics->count() > 0)
        ? $student->academics
        : collect([new \Modules\Admissions\Models\StudentAcademic()]);
@endphp

@section('title', $isEdit ? 'Edit Student' : 'Student Registration')
@section('page-title', $isEdit ? 'Edit Student' : 'Student Registration')

@section('content')
<div class="content">
    <x-page-header :title="$isEdit ? 'Edit Student: ' . trim($student->first_name . ' ' . $student->last_name) : 'Student Registration'">
        <x-slot:actions>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1"></i> Back to List
            </a>
        </x-slot:actions>
    </x-page-header>

    <noscript>
        <div class="alert alert-warning" role="alert">Enable JavaScript to register a student.</div>
    </noscript>

    <div class="card mb-4">
        <h2 class="card-header">{{ $isEdit ? 'Update Student Information' : 'New Student Registration' }}</h2>
        <div class="card-body">
            <div id="wizard-error" class="alert alert-danger d-none" role="alert" tabindex="-1"></div>

            <!-- Wizard Navigation Steps Tabs -->
            <ul class="nav nav-pills nav-fill mb-4" id="wizardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1"
                        type="button" role="tab" aria-controls="step1" aria-selected="true">1. Personal Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button"
                        role="tab" aria-controls="step2" aria-selected="false" {{ $isEdit ? '' : 'disabled' }}>2. Academic Record</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button"
                        role="tab" aria-controls="step3" aria-selected="false" {{ $isEdit ? '' : 'disabled' }}>3. Address & Finalize</button>
                </li>
            </ul>

            <div class="tab-content" id="wizardContent">

                <!-- ================= STEP 1: PERSONAL INFO ================= -->
                <div class="tab-pane fade show active" id="step1" role="tabpanel" aria-labelledby="step1-tab">
                    <form id="formStep1" method="POST" action="{{ route('students.wizard.step1') }}" enctype="multipart/form-data">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-8">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                                        <input id="first_name" type="text" class="form-control" name="first_name"
                                            value="{{ $student->first_name ?? '' }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="last_name">Last Name</label>
                                        <input id="last_name" type="text" class="form-control" name="last_name"
                                            value="{{ $student->last_name ?? '' }}">
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="cnic">CNIC / B-Form <span class="text-danger">*</span></label>
                                        <input id="cnic" type="text" class="form-control" name="cnic" data-mask="cnic" maxlength="15" inputmode="numeric"
                                            value="{{ $student->cnic ?? '' }}" placeholder="00000-0000000-0" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="father_name">Father Name <span class="text-danger">*</span></label>
                                        <input id="father_name" type="text" class="form-control" name="father_name"
                                            value="{{ $student->father_name ?? '' }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="dob">Date of Birth <span class="text-danger">*</span></label>
                                        <input id="dob" type="date" class="form-control" name="dob"
                                            value="{{ isset($student->dob) ? $student->dob->format('Y-m-d') : '' }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                                        <select id="gender" class="form-select erp-select2" name="gender" required>
                                            <option value="">Select Gender</option>
                                            @foreach(['Male', 'Female', 'Other'] as $g)
                                                <option value="{{ $g }}" {{ ($student->gender ?? '') === $g ? 'selected' : '' }}>{{ $g }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="domicile">Domicile</label>
                                              <select id="domicile" name="domicile" class="form-select erp-select2">
                                                <option value="">Select Domicile</option>
                                                @foreach($cities as $city)
                                                    <option value="{{ $city->id }}"
                                                        {{ old('domicile', $student->domicile ?? '') == $city->id ? 'selected' : '' }}>
                                                        {{ $city->title }}
                                                    </option>
                                                @endforeach
                                            </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="religion_id">Religion</label>
                                        <select id="religion_id" class="form-select erp-select2" name="religion_id">
                                            <option value="">Select Religion</option>
                                            @foreach($religions as $religion)
                                                <option value="{{ $religion->id }}" {{ ($student->religion_id ?? '') == $religion->id ? 'selected' : '' }}>
                                                    {{ $religion->title }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="blood_group">Blood Group</label>
                                        <select id="blood_group" class="form-select erp-select2" name="blood_group">
                                            <option value="">Select</option>
                                            @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
                                                <option value="{{ $bg }}" {{ ($student->blood_group ?? '') === $bg ? 'selected' : '' }}>{{ $bg }}</option>
                                            @endforeach
                                        </select>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                                        <input id="phone" type="tel" class="form-control" name="phone" data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567"
                                            value="{{ $student->contact_no ?? '' }}" required>
                                    </div>

                                    <div class="col-md-6">
                                        <label class="form-label" for="email">Email Address</label>
                                        <input id="email" type="email" class="form-control" name="email"
                                            value="{{ $student->email ?? '' }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Profile Picture Upload & Preview -->
                            <div class="col-md-4">
                                <div class="mb-3">
                                    <label class="form-label" for="profile_picture">
                                        Profile Picture <span class="text-secondary fw-normal">(Optional)</span>
                                    </label>
                                    <input type="file" id="profile_picture" name="document"
                                        accept="image/jpeg,image/png,image/webp" class="form-control">
                                    <div class="form-text">JPG, PNG or WebP, up to 2 MB.</div>
                                </div>

                                <div class="border rounded-3 p-3 bg-light text-center">
                                    <strong class="d-block mb-2">Image Preview</strong>
                                    <div class="bg-white border rounded-3 p-3">
                                        <img id="profile-preview-image"
                                            src="{{ $existingPhoto ?: '' }}"
                                            alt="Student Profile Picture Preview"
                                            class="img-fluid rounded-3 {{ $existingPhoto ? '' : 'd-none' }}"
                                            style="width:180px;height:180px;object-fit:cover;">

                                        <div id="profile-preview-empty" class="text-secondary py-4 {{ $existingPhoto ? 'd-none' : '' }}">
                                            <i class="ti ti-user-circle fs-1 d-block mb-2"></i>
                                            Select a profile picture to preview it here.
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary" id="btnStep1Next">
                                Save & Next <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ================= STEP 2: ACADEMIC RECORD ================= -->
                <div class="tab-pane fade" id="step2" role="tabpanel" aria-labelledby="step2-tab">
                    <form id="formStep2" method="POST" action="{{ route('students.wizard.step2') }}" enctype="multipart/form-data">
                        @csrf
                        <div id="academicRowsContainer">
                            @foreach ($academics as $index => $academic)
                                @php $docUrl = $academic->id ? $academic->getFirstMediaUrl() : null; @endphp
                                <div class="card mb-3 academic-row p-3 border bg-light-subtle">
                                    @if($academic->id)
                                        <input type="hidden" name="academics[{{ $index }}][id]" value="{{ $academic->id }}" class="academic-id">
                                    @endif

                                    <div class="row g-3">
                                        <div class="col-md-3">
                                            <label class="form-label" for="academics-{{ $index }}-degree_level">Degree Level <span class="text-danger">*</span></label>
                                            <select id="academics-{{ $index }}-degree_level" class="form-select erp-select2"
                                                name="academics[{{ $index }}][degree_level]" required>
                                                <option value="Matric" {{ $academic->degree_level === 'Matric' ? 'selected' : '' }}>Matric / O-Level</option>
                                                <option value="Intermediate" {{ $academic->degree_level === 'Intermediate' ? 'selected' : '' }}>FSc / HSSC / Equivalent</option>
                                                <option value="Bachelor" {{ $academic->degree_level === 'Bachelor' ? 'selected' : '' }}>Bachelor / BS</option>
                                                <option value="Master" {{ $academic->degree_level === 'Master' ? 'selected' : '' }}>Master / MS</option>
                                            </select>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label" for="academics-{{ $index }}-board_university">Board / University <span class="text-danger">*</span></label>
                                            <input id="academics-{{ $index }}-board_university" type="text" class="form-control"
                                                name="academics[{{ $index }}][board_university]"
                                                value="{{ $academic->board_university }}" placeholder="e.g. BISE Bahawalpur" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label" for="academics-{{ $index }}-passing_year">Passing Year <span class="text-danger">*</span></label>
                                            <input id="academics-{{ $index }}-passing_year" type="number" class="form-control"
                                                name="academics[{{ $index }}][passing_year]" min="1901" max="{{ now()->year }}"
                                                value="{{ $academic->passing_year }}" placeholder="2023" required>
                                        </div>

                                        <div class="col-md-3">
                                            <label class="form-label" for="academics-{{ $index }}-roll_no">Roll No <span class="text-danger">*</span></label>
                                            <input id="academics-{{ $index }}-roll_no" type="text" class="form-control"
                                                name="academics[{{ $index }}][roll_no]" value="{{ $academic->roll_no }}" required>
                                        </div>

                                        <div class="col-12">
                                            <div class="row g-3 align-items-end">
                                                <div class="col-6 col-sm-4 col-md-2">
                                                    <label class="form-label" for="academics-{{ $index }}-total_marks">Total Marks <span class="text-danger">*</span></label>
                                                    <input id="academics-{{ $index }}-total_marks" type="number" step="0.01"
                                                        class="form-control total-marks" name="academics[{{ $index }}][total_marks]"
                                                        min="0.01" max="999999.99" value="{{ $academic->total_marks }}" required>
                                                </div>

                                                <div class="col-6 col-sm-4 col-md-2">
                                                    <label class="form-label" for="academics-{{ $index }}-obtained_marks">Obtained Marks <span class="text-danger">*</span></label>
                                                    <input id="academics-{{ $index }}-obtained_marks" type="number" step="0.01"
                                                        class="form-control obtained-marks" name="academics[{{ $index }}][obtained_marks]"
                                                        aria-describedby="academics-{{ $index }}-obtained_marks-warning"
                                                        min="0" value="{{ $academic->obtained_marks }}" required>
                                                </div>

                                                <div class="col-12 col-sm-4 col-md-2">
                                                    <label class="form-label" for="academics-{{ $index }}-percentage">Percentage</label>
                                                    <input id="academics-{{ $index }}-percentage" type="number" step="0.01"
                                                        class="form-control percentage bg-body-secondary" name="academics[{{ $index }}][percentage]"
                                                        value="{{ $academic->percentage }}" title="Calculated automatically from the marks." readonly>
                                                </div>

                                                <div class="col-7 col-sm-8 col-md-4">
                                                    <label class="form-label" for="academics-{{ $index }}-document">
                                                        Result Card / Document
                                                        @if($docUrl)
                                                            <a href="{{ $docUrl }}" target="_blank" class="badge bg-info text-white ms-1 existing-doc-link">View Uploaded</a>
                                                        @endif
                                                    </label>
                                                    <input id="academics-{{ $index }}-document" type="file"
                                                        class="form-control" name="academics[{{ $index }}][document]"
                                                        accept=".pdf,image/jpeg,image/png">
                                                </div>

                                                <div class="col-5 col-sm-4 col-md-2">
                                                    <button type="button" class="btn btn-outline-danger btn-sm w-100 text-nowrap remove-academic">
                                                        <i class="ti ti-trash me-1" aria-hidden="true"></i> Remove
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="row gx-3">
                                                <div class="col-7 col-sm-8 col-md-4 offset-md-6">
                                                    <div class="form-text">PDF, JPG or PNG, up to 5 MB.</div>
                                                </div>
                                            </div>
                                            <div id="academics-{{ $index }}-obtained_marks-warning" class="academic-marks-warning small text-warning-emphasis mt-1" role="status"></div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        <button type="button" class="btn btn-secondary btn-sm mb-3" id="btnAddMoreAcademic">
                            <i class="fas fa-plus me-1"></i> Add More Qualification
                        </button>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" data-step-back="1">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </button>
                            <button type="submit" class="btn btn-primary" id="btnStep2Next">
                                Save & Next <i class="fas fa-arrow-right ms-1"></i>
                            </button>
                        </div>
                    </form>
                </div>

                <!-- ================= STEP 3: ADDRESS & FINALIZE ================= -->
                <div class="tab-pane fade" id="step3" role="tabpanel" aria-labelledby="step3-tab">
                    <form id="formStep3" method="POST" action="{{ route('students.wizard.step3') }}">
                        @csrf
                        <h5 class="mb-3">Present Address</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label" for="present_address_line">Address Line <span class="text-danger">*</span></label>
                                <textarea id="present_address_line" class="form-control" name="present_address_line"
                                    rows="2" required>{{ $presentAddress->address_line ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="present_mis_city_id">City</label>
                                <select id="present_mis_city_id" class="form-select erp-select2" name="present_mis_city_id">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}" {{ optional($presentAddress)->mis_city_id == $city->id ? 'selected' : '' }}>
                                            {{ $city->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Permanent Address</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label" for="permanent_address_line">Address Line <span class="text-danger">*</span></label>
                                <textarea id="permanent_address_line" class="form-control" name="permanent_address_line"
                                    rows="2" required>{{ $permanentAddress->address_line ?? '' }}</textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="permanent_mis_city_id">City</label>
                                <select id="permanent_mis_city_id" class="form-select erp-select2" name="permanent_mis_city_id">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}" {{ optional($permanentAddress)->mis_city_id == $city->id ? 'selected' : '' }}>
                                            {{ $city->title }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Emergency Contact</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="emergency_contact_name">Contact Person Name <span class="text-danger">*</span></label>
                                <input id="emergency_contact_name" type="text" class="form-control"
                                    name="emergency_contact_name" value="{{ $student->emergency_contact_name ?? '' }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emergency_contact_phone">Emergency Phone <span class="text-danger">*</span></label>
                                <input id="emergency_contact_phone" type="tel" class="form-control" data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567"
                                    name="emergency_contact_phone" value="{{ $student->emergency_contact_phone ?? '' }}" required>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" data-step-back="2">
                                <i class="fas fa-arrow-left me-1"></i> Back
                            </button>
                            <button type="submit" class="btn btn-success" id="btnSubmitFinal">
                                <i class="fas fa-check-circle me-1"></i> {{ $isEdit ? 'Update & Finish' : 'Complete Registration' }}
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
(() => {
    const error = document.getElementById('wizard-error');
    const rows = document.getElementById('academicRowsContainer');
    let studentId = @json($student->id ?? null);
    let academicIndex = {{ $academics->count() }};

    function initializeSelects(container) {
        $(container).find('select.erp-select2').not('.select2-hidden-accessible').select2({
            width: '100%',
            selectionCssClass: 'form-select erp-select2-selection',
            dropdownCssClass: 'erp-select2-dropdown',
        });
    }
    initializeSelects(document);

    document.addEventListener('invalid', event => {
        if (event.target.matches('select.erp-select2')) {
            event.preventDefault();
            $(event.target).select2('open');
        }
    }, true);

    function showStep(step) {
        const tab = document.getElementById('step' + step + '-tab');
        tab.disabled = false;
        bootstrap.Tab.getOrCreateInstance(tab).show();
    }

    document.querySelectorAll('[data-step-back]').forEach(button => {
        button.addEventListener('click', () => showStep(button.dataset.stepBack));
    });

    // Add More Qualification
    document.getElementById('btnAddMoreAcademic').addEventListener('click', () => {
        const template = rows.querySelector('.academic-row');
        const row = template.cloneNode(true);
        row.querySelectorAll('.select2-container').forEach(container => container.remove());
        row.querySelectorAll('select.erp-select2').forEach(select => {
            select.classList.remove('select2-hidden-accessible');
            select.removeAttribute('data-select2-id');
            select.removeAttribute('aria-hidden');
            select.removeAttribute('tabindex');
            select.querySelectorAll('option').forEach(option => option.removeAttribute('data-select2-id'));
        });

        // Remove hidden ID & existing doc badge from cloned row
        const hiddenId = row.querySelector('.academic-id');
        if (hiddenId) hiddenId.remove();
        const badge = row.querySelector('.existing-doc-link');
        if (badge) badge.remove();

        row.querySelectorAll('input, select').forEach(field => {
            field.name = field.name.replace(/\[\d+\]/, '[' + academicIndex + ']');
            if (field.id) {
                const oldId = field.id;
                field.id = field.id.replace(/-\d+-/, '-' + academicIndex + '-');
                const label = row.querySelector('label[for="' + oldId + '"]');
                if (label) label.htmlFor = field.id;
            }
            if (field.tagName === 'SELECT') {
                field.selectedIndex = 0;
            } else {
                field.value = '';
            }
        });

        const obtained = row.querySelector('.obtained-marks');
        const warning = row.querySelector('.academic-marks-warning');
        warning.id = obtained.id + '-warning';
        obtained.setAttribute('aria-describedby', warning.id);
        updateAcademicMarks(row);

        rows.append(row);
        initializeSelects(row);
        academicIndex++;
    });

    // Remove Qualification (Event Delegation)
    let removingAcademic = false;
    rows.addEventListener('click', async event => {
        if (event.target.closest('.remove-academic')) {
            if (removingAcademic) return;
            const allRows = rows.querySelectorAll('.academic-row');
            if (allRows.length <= 1) {
                alert('At least one academic qualification is required.');
                return;
            }
            const row = event.target.closest('.academic-row');
            removingAcademic = true;
            try {
                const message = row.querySelector('.academic-id') ? 'This qualification will be removed when you save.' : 'Remove this qualification?';
                const confirmed = window.erpConfirmDelete
                    ? await window.erpConfirmDelete({ title: 'Remove Qualification?', message, button: 'Remove' })
                    : window.confirm(message);
                if (confirmed && row.isConnected && rows.querySelectorAll('.academic-row').length > 1) {
                    $(row).find('select.select2-hidden-accessible').select2('destroy');
                    row.remove();
                }
            } finally {
                removingAcademic = false;
            }
        }
    });

    function updateAcademicMarks(row) {
        const total = row.querySelector('.total-marks');
        const obtained = row.querySelector('.obtained-marks');
        const warning = row.querySelector('.academic-marks-warning');
        const limit = total.valueAsNumber;
        const hasTotal = total.validity.valid && limit > 0;

        if (hasTotal) {
            obtained.max = total.value;
        } else {
            obtained.removeAttribute('max');
        }

        if (hasTotal && obtained.valueAsNumber > limit) {
            obtained.value = total.value;
            warning.textContent = `Obtained marks cannot exceed total marks. Reduced to ${total.value}.`;
        } else if (!hasTotal || obtained.valueAsNumber !== limit) {
            // Keep the warning when keyup or change follows the input that clamped the value.
            warning.textContent = '';
        }

        row.querySelector('.percentage').value = hasTotal && obtained.validity.valid
            ? ((obtained.valueAsNumber / limit) * 100).toFixed(2)
            : '';
    }

    rows.querySelectorAll('.academic-row').forEach(updateAcademicMarks);
    for (const type of ['input', 'keyup', 'change']) {
        rows.addEventListener(type, event => {
            if (event.target.matches('.total-marks, .obtained-marks')) {
                updateAcademicMarks(event.target.closest('.academic-row'));
            }
        });
    }

    // AJAX Form Submissions for Step 1, 2, 3
    for (const step of [1, 2, 3]) {
        const form = document.getElementById('formStep' + step);
        form.addEventListener('submit', async event => {
            event.preventDefault();
            const button = form.querySelector('[type="submit"]');
            if (button.disabled) return;

            error.classList.add('d-none');
            button.disabled = true;

            const body = new FormData(form);
            if (studentId) body.set('student_id', studentId);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    headers: { Accept: 'application/json' },
                    body,
                });
                const data = await response.json();

                if (!response.ok) {
                    throw new Error(Object.values(data.errors ?? {}).flat().join(' ') || data.message);
                }

                if (step === 1) studentId = data.student_id;
                if (step === 3) {
                    window.location.assign(data.redirect);
                } else {
                    showStep(step + 1);
                }
            } catch (failure) {
                error.textContent = failure instanceof SyntaxError || failure instanceof TypeError
                    ? 'Could not save this step. Please try again.'
                    : failure.message || 'Could not save this step. Please try again.';
                error.classList.remove('d-none');
                error.focus();
            } finally {
                button.disabled = false;
            }
        });
    }

    // Profile Picture Live Preview
    const input = document.getElementById('profile_picture');
    const image = document.getElementById('profile-preview-image');
    const empty = document.getElementById('profile-preview-empty');
    let objectUrl = null;

    input.addEventListener('change', () => {
        if (objectUrl) URL.revokeObjectURL(objectUrl);
        const file = input.files[0];

        if (file) {
            objectUrl = URL.createObjectURL(file);
            image.src = objectUrl;
            image.classList.remove('d-none');
            empty.classList.add('d-none');
        }
    });
})();
</script>
@endpush

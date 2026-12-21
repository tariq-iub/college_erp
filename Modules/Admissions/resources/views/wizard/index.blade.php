@extends('layouts.app')

@section('title', 'Student Registration')
@section('page-title', 'Student Registration')
@section('content')
<div class="content">
    <x-page-header title="Student Registration">
        <x-slot:actions>
            <a href="{{ route('students.wizard.index') }}" class="btn btn-outline-secondary">Back</a>
        </x-slot:actions>
    </x-page-header>
    <noscript><div class="alert alert-warning" role="alert">Enable JavaScript to register a student.</div></noscript>
    <div class="card mb-4">
        <h2 class="card-header">New Student Registration</h2>
        <div class="card-body">
            <div id="wizard-error" class="alert alert-danger d-none" role="alert" tabindex="-1"></div>
            
            <!-- Wizard Navigation Steps Tabs -->
            <ul class="nav nav-pills nav-fill mb-4" id="wizardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1" type="button" role="tab" aria-controls="step1" aria-selected="true">1. Personal Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button" role="tab" aria-controls="step2" aria-selected="false" disabled>2. Academic Record</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button" role="tab" aria-controls="step3" aria-selected="false" disabled>3. Address & Finalize</button>
                </li>
            </ul>

            <div class="tab-content" id="wizardContent">


                <!-- ================= STEP 1: PERSONAL INFO ================= -->
                <div class="tab-pane fade show active" id="step1" role="tabpanel" aria-labelledby="step1-tab">
                    <form id="formStep1" method="POST" action="{{ route('students.wizard.step1') }}">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                                <input id="first_name" type="text" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="last_name">Last Name</label>
                                <input id="last_name" type="text" class="form-control" name="last_name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="father_name">Father Name <span class="text-danger">*</span></label>
                                <input id="father_name" type="text" class="form-control" name="father_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="cnic">CNIC / B-Form <span class="text-danger">*</span></label>
                                <input id="cnic" type="text" class="form-control" name="cnic" data-mask="cnic" maxlength="15" inputmode="numeric" placeholder="00000-0000000-0" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="dob">Date of Birth <span class="text-danger">*</span></label>
                                <input id="dob" type="date" class="form-control" name="dob" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                                <select id="gender" class="form-select" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="blood_group">Blood Group</label>
                                <select id="blood_group" class="form-select" name="blood_group">
                                    <option value="">Select</option>
                                    <option value="A+">A+</option><option value="A-">A-</option>
                                    <option value="B+">B+</option><option value="B-">B-</option>
                                    <option value="O+">O+</option><option value="O-">O-</option>
                                    <option value="AB+">AB+</option><option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="phone">Phone Number <span class="text-danger">*</span></label>
                                <input id="phone" type="tel" class="form-control" name="phone" data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="email">Email Address</label>
                                <input id="email" type="email" class="form-control" name="email">
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="submit" class="btn btn-primary" id="btnStep1Next">Save & Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>

                <!-- ================= STEP 2: ACADEMIC RECORD ================= -->
                <div class="tab-pane fade" id="step2" role="tabpanel" aria-labelledby="step2-tab">
                    <form id="formStep2" method="POST" action="{{ route('students.wizard.step2') }}">
                        @csrf
                        <div id="academicRowsContainer">
                            <div class="card mb-3 academic-row p-3 border">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label" for="academics-0-degree_level">Degree Level <span class="text-danger">*</span></label>
                                        <select id="academics-0-degree_level" class="form-select" name="academics[0][degree_level]" required>
                                            <option value="Matric">Matric / O-Level</option>
                                            <option value="Intermediate">FSc / HSSC / Equivalent</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label" for="academics-0-board_university">Board / University <span class="text-danger">*</span></label>
                                        <input id="academics-0-board_university" type="text" class="form-control" name="academics[0][board_university]" placeholder="e.g. BISE Bahawalpur" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="academics-0-passing_year">Passing Year <span class="text-danger">*</span></label>
                                        <input id="academics-0-passing_year" type="number" class="form-control" name="academics[0][passing_year]" min="1901" max="{{ now()->year }}" placeholder="2023" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="academics-0-roll_no">Roll No <span class="text-danger">*</span></label>
                                        <input id="academics-0-roll_no" type="text" class="form-control" name="academics[0][roll_no]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="academics-0-total_marks">Total Marks <span class="text-danger">*</span></label>
                                        <input id="academics-0-total_marks" type="number" step="0.01" class="form-control total-marks" name="academics[0][total_marks]" min="0.01" max="999999.99" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="academics-0-obtained_marks">Obtained Marks <span class="text-danger">*</span></label>
                                        <input id="academics-0-obtained_marks" type="number" step="0.01" class="form-control obtained-marks" name="academics[0][obtained_marks]" min="0" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label" for="academics-0-percentage">Percentage <span class="text-danger">*</span></label>
                                        <input id="academics-0-percentage" type="number" step="0.01" class="form-control percentage" name="academics[0][percentage]" readonly required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-secondary btn-sm mb-3" id="btnAddMoreAcademic"><i class="fas fa-plus"></i> Add More Qualification</button>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" data-step-back="1"><i class="fas fa-arrow-left"></i> Back</button>
                            <button type="submit" class="btn btn-primary" id="btnStep2Next">Save & Next <i class="fas fa-arrow-right"></i></button>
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
                                <textarea id="present_address_line" class="form-control" name="present_address_line" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="present_mis_city_id">City</label>
                                <select id="present_mis_city_id" class="form-select" name="present_mis_city_id">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Permanent Address</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label" for="permanent_address_line">Address Line <span class="text-danger">*</span></label>
                                <textarea id="permanent_address_line" class="form-control" name="permanent_address_line" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label" for="permanent_mis_city_id">City</label>
                                <select id="permanent_mis_city_id" class="form-select" name="permanent_mis_city_id">
                                    <option value="">Select City</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->title }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <h5 class="mb-3">Emergency Contact</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label" for="emergency_contact_name">Contact Person Name <span class="text-danger">*</span></label>
                                <input id="emergency_contact_name" type="text" class="form-control" name="emergency_contact_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label" for="emergency_contact_phone">Emergency Phone <span class="text-danger">*</span></label>
                                <input id="emergency_contact_phone" type="tel" class="form-control" name="emergency_contact_phone" data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567" required>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" data-step-back="2"><i class="fas fa-arrow-left"></i> Back</button>
                            <button type="submit" class="btn btn-success" id="btnSubmitFinal"><i class="fas fa-check-circle"></i> Complete Registration</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const error = document.getElementById('wizard-error');
    const rows = document.getElementById('academicRowsContainer');
    let studentId = null;
    let academicIndex = 1;

    function showStep(step) {
        const tab = document.getElementById('step' + step + '-tab');
        tab.disabled = false;
        bootstrap.Tab.getOrCreateInstance(tab).show();
    }

    document.querySelectorAll('[data-step-back]').forEach(button => {
        button.addEventListener('click', () => showStep(button.dataset.stepBack));
    });

    document.getElementById('btnAddMoreAcademic').addEventListener('click', () => {
        const row = rows.firstElementChild.cloneNode(true);
        row.querySelectorAll('input, select').forEach(field => {
            field.name = field.name.replace('[0]', '[' + academicIndex + ']');
            const label = row.querySelector('label[for="' + field.id + '"]');
            field.id = field.id.replace('academics-0-', 'academics-' + academicIndex + '-');
            label.htmlFor = field.id;
            field.value = field.tagName === 'SELECT' ? field.options[0].value : '';
        });

        const remove = document.createElement('button');
        remove.type = 'button';
        remove.className = 'btn btn-outline-danger btn-sm align-self-start mt-3';
        remove.textContent = 'Remove Qualification';
        remove.addEventListener('click', () => row.remove());
        row.append(remove);
        rows.append(row);
        academicIndex++;
    });

    rows.addEventListener('input', event => {
        if (!event.target.matches('.total-marks, .obtained-marks')) return;

        const row = event.target.closest('.academic-row');
        const total = row.querySelector('.total-marks').valueAsNumber;
        const obtained = row.querySelector('.obtained-marks');
        const marks = obtained.valueAsNumber;
        obtained.setCustomValidity(marks > total ? 'Obtained marks cannot exceed total marks.' : '');
        row.querySelector('.percentage').value = total > 0 && marks >= 0 && marks <= total
            ? ((marks / total) * 100).toFixed(2)
            : '';
    });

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
                if (step === 3) window.location.assign(data.redirect);
                else showStep(step + 1);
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
})();
</script>
@endpush

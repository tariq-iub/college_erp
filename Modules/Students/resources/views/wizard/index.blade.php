@extends('layouts.app') {{-- Aap ke project ka main layout file name --}}

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">Student Registration Wizard</h1>
    <ol class="breadcrumb mb-4">
        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
        <li class="breadcrumb-item active">Add Student</li>
    </ol>

    <div class="card mb-4">
        <div class="card-header">
            <i class="fas fa-user-plus me-1"></i> New Student Registration (3-Step Wizard)
        </div>
        <div class="card-body">
            
            <!-- Wizard Navigation Steps Tabs -->
            <ul class="nav nav-pills nav-fill mb-4" id="wizardTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active" id="step1-tab" data-bs-toggle="pill" data-bs-target="#step1" type="button" role="tab" disabled>1. Personal Info</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step2-tab" data-bs-toggle="pill" data-bs-target="#step2" type="button" role="tab" disabled>2. Academic Record</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link" id="step3-tab" data-bs-toggle="pill" data-bs-target="#step3" type="button" role="tab" disabled>3. Address & Finalize</button>
                </li>
            </ul>

            <div class="tab-content" id="wizardContent">
                
                <!-- HIDDEN STUDENT ID ACROSS STEPS -->
                <input type="hidden" id="student_id" name="student_id" value="">

                <!-- ================= STEP 1: PERSONAL INFO ================= -->
                <div class="tab-pane fade show active" id="step1" role="tabpanel">
                    <form id="formStep1">
                        @csrf
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label class="form-label">First Name *</label>
                                <input type="text" class="form-control" name="first_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Last Name</label>
                                <input type="text" class="form-control" name="last_name">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Father Name *</label>
                                <input type="text" class="form-control" name="father_name" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">CNIC / B-Form *</label>
                                <input type="text" class="form-control" name="cnic" placeholder="31202-xxxxxxx-x" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Date of Birth *</label>
                                <input type="date" class="form-control" name="dob" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Gender *</label>
                                <select class="form-select" name="gender" required>
                                    <option value="">Select Gender</option>
                                    <option value="Male">Male</option>
                                    <option value="Female">Female</option>
                                    <option value="Other">Other</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Blood Group</label>
                                <select class="form-select" name="blood_group">
                                    <option value="">Select</option>
                                    <option value="A+">A+</option><option value="A-">A-</option>
                                    <option value="B+">B+</option><option value="B-">B-</option>
                                    <option value="O+">O+</option><option value="O-">O-</option>
                                    <option value="AB+">AB+</option><option value="AB-">AB-</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Phone Number *</label>
                                <input type="text" class="form-control" name="phone" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Email Address</label>
                                <input type="email" class="form-control" name="email">
                            </div>
                        </div>
                        <div class="mt-4 text-end">
                            <button type="button" class="btn btn-primary" id="btnStep1Next">Save & Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>

                <!-- ================= STEP 2: ACADEMIC RECORD ================= -->
                <div class="tab-pane fade" id="step2" role="tabpanel">
                    <form id="formStep2">
                        @csrf
                        <div id="academicRowsContainer">
                            <div class="card mb-3 academic-row p-3 border">
                                <div class="row g-3">
                                    <div class="col-md-3">
                                        <label class="form-label">Degree Level *</label>
                                        <select class="form-select" name="academics[0][degree_level]" required>
                                            <option value="Matric">Matric / O-Level</option>
                                            <option value="Intermediate">FSc / HSSC / Equivalent</option>
                                        </select>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Board / University *</label>
                                        <input type="text" class="form-control" name="academics[0][board_university]" placeholder="e.g. BISE Bahawalpur" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Passing Year *</label>
                                        <input type="number" class="form-control" name="academics[0][passing_year]" placeholder="2023" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Roll No *</label>
                                        <input type="text" class="form-control" name="academics[0][roll_no]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Total Marks *</label>
                                        <input type="number" step="0.01" class="form-control total-marks" name="academics[0][total_marks]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Obtained Marks *</label>
                                        <input type="number" step="0.01" class="form-control obtained-marks" name="academics[0][obtained_marks]" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Percentage *</label>
                                        <input type="number" step="0.01" class="form-control percentage" name="academics[0][percentage]" readonly required>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <button type="button" class="btn btn-secondary btn-sm mb-3" id="btnAddMoreAcademic"><i class="fas fa-plus"></i> Add More Qualification</button>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="switchTab('step1-tab')"><i class="fas fa-arrow-left"></i> Back</button>
                            <button type="button" class="btn btn-primary" id="btnStep2Next">Save & Next <i class="fas fa-arrow-right"></i></button>
                        </div>
                    </form>
                </div>

                <!-- ================= STEP 3: ADDRESS & FINALIZE ================= -->
                <div class="tab-pane fade" id="step3" role="tabpanel">
                    <form id="formStep3">
                        @csrf
                        <h5 class="mb-3">Present Address</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label">Address Line *</label>
                                <textarea class="form-control" name="present_address_line" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City ID / Name</label>
                                <input type="number" class="form-control" name="present_mis_city_id" placeholder="City ID">
                            </div>
                        </div>

                        <h5 class="mb-3">Permanent Address</h5>
                        <div class="row g-3 mb-4">
                            <div class="col-md-8">
                                <label class="form-label">Address Line *</label>
                                <textarea class="form-control" name="permanent_address_line" rows="2" required></textarea>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">City ID / Name</label>
                                <input type="number" class="form-control" name="permanent_mis_city_id" placeholder="City ID">
                            </div>
                        </div>

                        <h5 class="mb-3">Emergency Contact</h5>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label">Contact Person Name *</label>
                                <input type="text" class="form-control" name="emergency_contact_name" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label">Emergency Phone *</label>
                                <input type="text" class="form-control" name="emergency_contact_phone" required>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-between">
                            <button type="button" class="btn btn-outline-secondary" onclick="switchTab('step2-tab')"><i class="fas fa-arrow-left"></i> Back</button>
                            <button type="button" class="btn btn-success" id="btnSubmitFinal"><i class="fas fa-check-circle"></i> Complete Registration</button>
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
    // Tab Switching Helper
    function switchTab(tabId) {
        var triggerEl = document.getElementById(tabId);
        var tab = new bootstrap.Tab(triggerEl);
        tab.show();
    }

    // ================= STEP 1 AJAX =================
    document.getElementById('btnStep1Next').addEventListener('click', function () {
        let form = document.getElementById('formStep1');
        let formData = new FormData(form);
        let studentId = document.getElementById('student_id').value;
        if(studentId) formData.append('student_id', studentId);

        fetch("{{ route('students.wizard.step1') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                document.getElementById('student_id').value = data.student_id;
                alert(data.message);
                switchTab('step2-tab');
            } else {
                alert('Validation Error: ' + JSON.stringify(data.message));
            }
        })
        .catch(error => console.error('Error:', error));
    });

    // ================= DYNAMIC ACADEMIC ROWS =================
    let academicIndex = 1;
    document.getElementById('btnAddMoreAcademic').addEventListener('click', function () {
        let container = document.getElementById('academicRowsContainer');
        let html = `
            <div class="card mb-3 academic-row p-3 border">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label">Degree Level *</label>
                        <select class="form-select" name="academics[${academicIndex}][degree_level]" required>
                            <option value="Matric">Matric / O-Level</option>
                            <option value="Intermediate">FSc / HSSC / Equivalent</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Board / University *</label>
                        <input type="text" class="form-control" name="academics[${academicIndex}][board_university]" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Passing Year *</label>
                        <input type="number" class="form-control" name="academics[${academicIndex}][passing_year]" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Roll No *</label>
                        <input type="text" class="form-control" name="academics[${academicIndex}][roll_no]" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Total Marks *</label>
                        <input type="number" step="0.01" class="form-control total-marks" name="academics[${academicIndex}][total_marks]" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Obtained Marks *</label>
                        <input type="number" step="0.01" class="form-control obtained-marks" name="academics[${academicIndex}][obtained_marks]" required>
                    </div>
                    <div class="col-md-2">
                        <label class="form-label">Percentage *</label>
                        <input type="number" step="0.01" class="form-control percentage" name="academics[${academicIndex}][percentage]" readonly required>
                    </div>
                    <div class="col-md-2 d-flex align-items-end">
                        <button type="button" class="btn btn-danger btn-sm remove-row">Remove</button>
                    </div>
                </div>
            </div>`;
        container.insertAdjacentHTML('beforeend', html);
        academicIndex++;
    });

    // Calculate Percentage automatically
    document.addEventListener('input', function (e) {
        if (e.target.classList.contains('total-marks') || e.target.classList.contains('obtained-marks')) {
            let row = e.target.closest('.academic-row');
            let total = row.querySelector('.total-marks').value;
            let obtained = row.querySelector('.obtained-marks').value;
            let percentageField = row.querySelector('.percentage');

            if (total > 0 && obtained >= 0) {
                let perc = (obtained / total) * 100;
                percentageField.value = perc.toFixed(2);
            }
        }
    });

    // Remove row
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-row')) {
            e.target.closest('.academic-row').remove();
        }
    });

    // ================= STEP 2 AJAX =================
    document.getElementById('btnStep2Next').addEventListener('click', function () {
        let form = document.getElementById('formStep2');
        let formData = new FormData(form);
        formData.append('student_id', document.getElementById('student_id').value);

        fetch("{{ route('students.wizard.step2') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alert(data.message);
                switchTab('step3-tab');
            } else {
                alert('Error: ' + data.message);
            }
        });
    });

    // ================= STEP 3 FINAL AJAX =================
    document.getElementById('btnSubmitFinal').addEventListener('click', function () {
        let form = document.getElementById('formStep3');
        let formData = new FormData(form);
        formData.append('student_id', document.getElementById('student_id').value);

        fetch("{{ route('students.wizard.step3') }}", {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}',
                'Accept': 'application/json'
            },
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if(data.status === 'success') {
                alert(data.message);
                window.location.href = data.redirect;
            } else {
                alert('Error: ' + data.message);
            }
        });
    });
</script>
@endpush
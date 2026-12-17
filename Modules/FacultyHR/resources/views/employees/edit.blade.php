@extends('layouts.app')

@section('title', 'Edit Employee')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Edit Employee</h4>
                <small class="text-muted">Update record for {{ $employee->name }}</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('facultyhr.show', $employee) }}" class="btn btn-outline-info">View Profile</a>
                <a href="{{ route('facultyhr.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-1"></i> Back to List
                </a>
            </div>
        </div>

        <form action="{{ route('facultyhr.update', $employee) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row g-4">
                {{-- Left Column: Employee Picture --}}
                <div class="col-lg-3">
                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-semibold">Employee Picture</div>
                        <div class="card-body text-center">
                            <div class="mb-3">
                                <img id="photoPreview"
                                     src="{{ $employee->photo_url ?? "data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='140' height='140' viewBox='0 0 140 140'%3E%3Crect width='140' height='140' rx='70' fill='%23e9ecef'/%3E%3Ctext x='50%25' y='54%25' dominant-baseline='middle' text-anchor='middle' fill='%236c757d' font-family='sans-serif' font-size='14'%3ENo Photo%3C/text%3E%3C/svg%3E" }}"
                                     alt="{{ $employee->name }}"
                                     class="rounded-circle border"
                                     style="width: 140px; height: 140px; object-fit: cover;">
                            </div>

                            <label for="photo" class="visually-hidden">Employee Picture</label>
                            <input type="file"
                                   id="photo"
                                   name="photo"
                                   accept="image/png,image/jpeg,image/jpg,image/webp"
                                   class="form-control @error('photo') is-invalid @enderror"
                                   onchange="previewEmployeePhoto(event)">
                            @error('photo')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                            @enderror
                            <small class="text-muted d-block mt-2">Leave empty to keep current picture</small>

                            @if ($employee->photo)
                                <div class="form-check d-inline-block mt-3 text-start">
                                    <input class="form-check-input" type="checkbox" id="remove_photo" name="remove_photo" value="1">
                                    <label class="form-check-label small text-danger" for="remove_photo">
                                        Remove current picture
                                    </label>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                {{-- Right Column: Employee Forms --}}
                <div class="col-lg-9">
                    <div class="card shadow-sm mb-4">
                        <div class="card-header bg-white fw-semibold">Personal & Contact Information</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-4"><label for="biometric_id" class="form-label">Biometric ID</label><input id="biometric_id" name="biometric_id" class="form-control" value="{{ old('biometric_id', $employee->biometric_id) }}"></div>
                                <div class="col-md-4"><label for="user_id" class="form-label">Login Account</label><select id="user_id" name="user_id" class="form-select erp-select2"><option value="">No Linked Account</option>@foreach($users as $account)<option value="{{ $account->id }}" @selected(old('user_id', $employee->user_id) == $account->id)>{{ $account->name }} — {{ $account->email }}</option>@endforeach</select><div class="form-text">Optional account for self-service attendance.</div></div>
                                <div class="col-md-4">
                                    <label for="employee_code" class="form-label">Employee ID <span class="text-danger">*</span></label>
                                    <input type="text"
                                           id="employee_code"
                                           name="employee_code"
                                           value="{{ old('employee_code', $employee->employee_code) }}"
                                           class="form-control @error('employee_code') is-invalid @enderror"
                                           required>
                                    @error('employee_code')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                                    <input type="text"
                                           id="name"
                                           name="name"
                                           value="{{ old('name', $employee->name) }}"
                                           class="form-control @error('name') is-invalid @enderror"
                                           required>
                                    @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="father_name" class="form-label">Father / Guardian Name</label>
                                    <input type="text"
                                           id="father_name"
                                           name="father_name"
                                           value="{{ old('father_name', $employee->father_name) }}"
                                           class="form-control @error('father_name') is-invalid @enderror">
                                    @error('father_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="cnic" class="form-label">CNIC</label>
                                    <input type="text"
                                           id="cnic"
                                           name="cnic" data-mask="cnic" maxlength="15" inputmode="numeric" placeholder="00000-0000000-0"
                                           value="{{ old('cnic', $employee->cnic) }}"
                                           class="form-control @error('cnic') is-invalid @enderror">
                                    @error('cnic')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="gender" class="form-label">Gender</label>
                                    <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror">
                                        <option value="">Select Gender</option>
                                        <option value="male" @selected(old('gender', $employee->gender) === 'male')>Male</option>
                                        <option value="female" @selected(old('gender', $employee->gender) === 'female')>Female</option>
                                        <option value="other" @selected(old('gender', $employee->gender) === 'other')>Other</option>
                                    </select>
                                    @error('gender')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="date_of_birth" class="form-label">Date of Birth</label>
                                    <input type="date"
                                           id="date_of_birth"
                                           name="date_of_birth"
                                           value="{{ old('date_of_birth', optional($employee->date_of_birth)->format('Y-m-d')) }}"
                                           class="form-control @error('date_of_birth') is-invalid @enderror">
                                    @error('date_of_birth')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="email" class="form-label">Email Address <span class="text-danger">*</span></label>
                                    <input type="email"
                                           id="email"
                                           name="email"
                                           value="{{ old('email', $employee->email) }}"
                                           class="form-control @error('email') is-invalid @enderror"
                                           required>
                                    @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input type="tel"
                                           id="phone"
                                           name="phone" data-mask="phone" maxlength="12" inputmode="numeric" placeholder="0300-1234567"
                                           value="{{ old('phone', $employee->phone) }}"
                                           class="form-control @error('phone') is-invalid @enderror">
                                    @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-12">
                                    <label for="address" class="form-label">Address</label>
                                    <textarea id="address"
                                              name="address"
                                              rows="2"
                                              class="form-control @error('address') is-invalid @enderror">{{ old('address', $employee->address) }}</textarea>
                                    @error('address')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card shadow-sm">
                        <div class="card-header bg-white fw-semibold">Employment & Service Details</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label for="designation_id" class="form-label">Designation</label>
                                    <select id="designation_id" name="designation_id" class="form-select @error('designation_id') is-invalid @enderror">
                                        <option value="">Select Designation</option>
                                        @foreach ($designations as $designation)
                                            <option value="{{ $designation->id }}" @selected(old('designation_id', $employee->designation_id) == $designation->id)>
                                                {{ $designation->title }} {{ $designation->scale ? '(Scale ' . $designation->scale . ')' : '' }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('designation_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-6">
                                    <label for="department" class="form-label">Department</label>
                                    <input type="text"
                                           id="department"
                                           name="department"
                                           value="{{ old('department', $employee->department) }}"
                                           class="form-control @error('department') is-invalid @enderror">
                                    @error('department')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="qualification" class="form-label">Highest Qualification</label>
                                    <input type="text"
                                           id="qualification"
                                           name="qualification"
                                           value="{{ old('qualification', $employee->qualification) }}"
                                           class="form-control @error('qualification') is-invalid @enderror">
                                    @error('qualification')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="employment_type" class="form-label">Employment Type <span class="text-danger">*</span></label>
                                    <select id="employment_type" name="employment_type" class="form-select @error('employment_type') is-invalid @enderror" required>
                                        <option value="permanent" @selected(old('employment_type', $employee->employment_type) === 'permanent')>Permanent</option>
                                        <option value="contract" @selected(old('employment_type', $employee->employment_type) === 'contract')>Contract</option>
                                        <option value="visiting" @selected(old('employment_type', $employee->employment_type) === 'visiting')>Visiting</option>
                                    </select>
                                    @error('employment_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="joining_date" class="form-label">Joining Date</label>
                                    <input type="date"
                                           id="joining_date"
                                           name="joining_date"
                                           value="{{ old('joining_date', optional($employee->joining_date)->format('Y-m-d')) }}"
                                           class="form-control @error('joining_date') is-invalid @enderror">
                                    @error('joining_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="basic_salary" class="form-label">Basic Salary</label>
                                    <input type="number"
                                           step="0.01"
                                           id="basic_salary"
                                           name="basic_salary"
                                           value="{{ old('basic_salary', $employee->basic_salary) }}"
                                           class="form-control @error('basic_salary') is-invalid @enderror">
                                    @error('basic_salary')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                        <option value="active" @selected(old('status', $employee->status) === 'active')>Active</option>
                                        <option value="on_leave" @selected(old('status', $employee->status) === 'on_leave')>On Leave</option>
                                        <option value="inactive" @selected(old('status', $employee->status) === 'inactive')>Inactive</option>
                                    </select>
                                    @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mt-4 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Update Employee</button>
                                <a href="{{ route('facultyhr.index') }}" class="btn btn-light">Cancel</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>

    <script>
        function previewEmployeePhoto(event) {
            const file = event.target.files[0];
            if (!file) return;
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('photoPreview').src = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    </script>
@endsection
@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script><script>$(function() {$('#user_id').select2({width:'100%',selectionCssClass:'form-select erp-select2-selection',dropdownCssClass:'erp-select2-dropdown'});});</script>@endpush

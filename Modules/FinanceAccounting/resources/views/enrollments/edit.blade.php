@extends('layouts.app')

@section('title', 'Edit Enrollment')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Edit Student Enrollment</h4>
                <small class="text-muted">{{ $enrollment->student?->name }} — {{ $enrollment->sessionProgram?->program?->title }}</small>
            </div>
            <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-outline-secondary">Back to Ledger</a>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('enrollments.update', $enrollment) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="registration_no" class="form-label">Registration No <span class="text-danger">*</span></label>
                            <input type="text" id="registration_no" name="registration_no" value="{{ old('registration_no', $enrollment->registration_no) }}" class="form-control @error('registration_no') is-invalid @enderror" required>
                            @error('registration_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="roll_no" class="form-label">Roll No <span class="text-danger">*</span></label>
                            <input type="text" id="roll_no" name="roll_no" value="{{ old('roll_no', $enrollment->roll_no) }}" class="form-control @error('roll_no') is-invalid @enderror" required>
                            @error('roll_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="enrollment_date" class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" id="enrollment_date" name="enrollment_date" value="{{ old('enrollment_date', $enrollment->enrollment_date->format('Y-m-d')) }}" class="form-control @error('enrollment_date') is-invalid @enderror" required>
                            @error('enrollment_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-4">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                                @foreach (['active', 'completed', 'frozen', 'dropped'] as $st)
                                    <option value="{{ $st }}" @selected(old('status', $enrollment->status) === $st)>{{ ucfirst($st) }}</option>
                                @endforeach
                            </select>
                            @error('status')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>

                        <div class="col-md-8">
                            <label for="remarks" class="form-label">Remarks</label>
                            <input type="text" id="remarks" name="remarks" value="{{ old('remarks', $enrollment->remarks) }}" class="form-control">
                        </div>
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Update Enrollment</button>
                        <a href="{{ route('enrollments.show', $enrollment) }}" class="btn btn-light">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
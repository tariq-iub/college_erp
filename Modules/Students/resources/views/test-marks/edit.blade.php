@extends('layouts.app')

@section('title', 'Admission Test Marks')
@section('page-title', 'Admission Test Marks')

@section('content')
<div class="content">
    <x-page-header
        title="Admission Test Marks"
        subtitle="Add or update the student's admission test result."
    >
        <x-slot:actions>
            <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">
                <i class="ti ti-arrow-left me-1" aria-hidden="true"></i> Back to Students
            </a>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <br/>
    <div class="card">
        <div class="card-header">
            <div class="row g-3">  
                <div class="col-md-6">
                    <h5 class="mb-0">Student Information</h5>  
                </div>
                  <div class="col-md-6 text-end">
                        @if($testRecord && $testRecord->percentage !== null)
                            <span class="badge bg-primary">Current Result: {{ $testRecord->percentage }}%</span>
                        @endif
                  </div>
            </div>
            
        </div>
        <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="name" class="form-label">Name : </label>
                        <label class="mb-0">{{ $student->first_name .' '. $student->last_name ?? ('Student #' . $student->id) }}</label>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label" for="cnic">CNIC : </label>
                        <label class="mb-0">{{ $student->cnic ?? ('CNIC #' . $student->id) }}</label>
                    </div>
                </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Test Result Details</h5>
        </div>

        <form action="{{ route('students.test-marks.update', $student->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label for="academic_session_id" class="form-label">Active Academic Session <span class="text-danger">*</span></label>
                        <select name="academic_session_id" id="academic_session_id" class="form-select erp-select2 @error('academic_session_id') is-invalid @enderror" required>
                            <option value="">-- Select Active Session --</option>
                            @foreach($sessions as $session)
                                <option value="{{ $session->id }}" @selected((string) $selectedSessionId === (string) $session->id)>
                                    {{ $session->name ?? $session->title ?? ('Session #' . $session->id) }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_session_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="session_program_id" class="form-label">Session Program</label>
                        <select name="session_program_id" id="session_program_id" class="form-select erp-select2 @error('session_program_id') is-invalid @enderror" data-selected="{{ $selectedProgramId }}">
                            <option value="">-- Select Session Program --</option>
                            @foreach($sessionPrograms as $program)
                                @php
                                    $progLabel = $program->name
                                        ?? $program->title
                                        ?? ($program->program->name ?? null)
                                        ?? ('Session Program #' . $program->id);
                                @endphp
                                <option value="{{ $program->id }}" @selected((string) $selectedProgramId === (string) $program->id)>
                                    {{ $progLabel }}
                                </option>
                            @endforeach
                        </select>
                        @error('session_program_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="test_title" class="form-label">Test Title <span class="text-danger">*</span></label>
                        <input type="text" name="test_title" id="test_title" class="form-control @error('test_title') is-invalid @enderror"
                               value="{{ old('test_title', $testRecord->test_title ?? 'Admission Test') }}" required>
                        @error('test_title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="roll_no" class="form-label">Test Roll No.</label>
                        <input type="text" name="roll_no" id="roll_no" class="form-control @error('roll_no') is-invalid @enderror"
                               value="{{ old('roll_no', $testRecord->roll_no ?? '') }}">
                        @error('roll_no')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="obtained_marks" class="form-label">Obtained Marks <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="obtained_marks" id="obtained_marks"
                               class="form-control @error('obtained_marks') is-invalid @enderror"
                               value="{{ old('obtained_marks', $testRecord->obtained_marks ?? '') }}" required>
                        @error('obtained_marks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="total_marks" class="form-label">Total Marks <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0.01" name="total_marks" id="total_marks"
                               class="form-control @error('total_marks') is-invalid @enderror"
                               value="{{ old('total_marks', $testRecord->total_marks ?? 100) }}" required>
                        @error('total_marks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        <label for="test_date" class="form-label">Test Date</label>
                        <input type="date" name="test_date" id="test_date" class="form-control @error('test_date') is-invalid @enderror"
                               value="{{ old('test_date', isset($testRecord?->test_date) ? $testRecord->test_date->format('Y-m-d') : '') }}">
                        @error('test_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        @php $currentStatus = old('status', $testRecord->status ?? 'pending'); @endphp
                        <label for="status" class="form-label">Status</label>
                        <select name="status" id="status" class="form-select erp-select2 @error('status') is-invalid @enderror">
                            <option value="pending" @selected($currentStatus === 'pending')>Pending (Auto on save)</option>
                            <option value="passed" @selected($currentStatus === 'passed')>Passed</option>
                            <option value="failed" @selected($currentStatus === 'failed')>Failed</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-12">
                        <label for="result_card" class="form-label">Result Card Attachment (PDF)</label>
                        <input type="file" name="result_card" id="result_card"
                               class="form-control @error('result_card') is-invalid @enderror"
                               accept=".pdf">
                        <div class="form-text">PDF, up to 5 MB.</div>
                        @error('result_card')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror

                        @if(!empty($attachments) && $attachments->count())
                            <div class="mt-3">
                                <div class="form-label">Uploaded Result Card(s)</div>
                                <ul class="mb-0">
                                    @foreach($attachments as $file)
                                        <li>
                                            <a href="{{ $file->url ?? asset('storage/media/' . $file->file_name) }}" target="_blank" rel="noopener">
                                                {{ $file->name ?? $file->file_name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>

                    <div class="col-12">
                        <label for="remarks" class="form-label">Remarks</label>
                        <textarea name="remarks" id="remarks" rows="3" class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', $testRecord->remarks ?? '') }}</textarea>
                        @error('remarks')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="card-footer d-flex justify-content-end gap-2">
                <a href="{{ route('students.index') }}" class="btn btn-outline-secondary">Cancel</a>
                <button type="submit" class="btn btn-primary">
                    <i class="ti ti-device-floppy me-1" aria-hidden="true"></i> Save Test Marks
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const sessionSelect = document.getElementById('academic_session_id');
    const programSelect = document.getElementById('session_program_id');
    const endpoint = @json(route('students.test-marks.session-programs'));

    $('select.erp-select2').select2({
        width: '100%',
        selectionCssClass: 'form-select erp-select2-selection',
        dropdownCssClass: 'erp-select2-dropdown',
    });

    document.addEventListener('invalid', event => {
        if (event.target.matches('select.erp-select2')) {
            event.preventDefault();
            $(event.target).select2('open');
        }
    }, true);

    function loadSessionPrograms(sessionId, preselectedId = '') {
        programSelect.innerHTML = '<option value="">-- Select Session Program --</option>';
        $(programSelect).trigger('change.select2');

        if (!sessionId) {
            return;
        }

        programSelect.innerHTML = '<option value="">Loading programs...</option>';
        $(programSelect).trigger('change.select2');

        fetch(`${endpoint}?academic_session_id=${encodeURIComponent(sessionId)}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            }
        })
        .then(response => response.json())
        .then(data => {
            programSelect.innerHTML = '<option value="">-- Select Session Program --</option>';
            data.forEach(item => {
                const option = document.createElement('option');
                option.value = item.id;
                option.textContent = item.name;
                if (String(preselectedId) === String(item.id)) {
                    option.selected = true;
                }
                programSelect.appendChild(option);
            });
            $(programSelect).trigger('change.select2');
        })
        .catch(() => {
            programSelect.innerHTML = '<option value="">-- Failed to load programs --</option>';
            $(programSelect).trigger('change.select2');
        });
    }

    $(sessionSelect).on('change', function () {
        loadSessionPrograms(this.value, '');
    });

    const initialSessionId = sessionSelect.value;
    const initialProgramId = programSelect.getAttribute('data-selected') || '';
    if (initialSessionId && programSelect.options.length <= 1) {
        loadSessionPrograms(initialSessionId, initialProgramId);
    }
});
</script>
@endpush

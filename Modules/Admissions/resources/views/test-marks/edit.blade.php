@extends('layouts.app')
@section('title', 'Admission Test Marks')
@section('page-title', 'Admission Test Marks')
@section('content')
<div class="content">
    <x-page-header title="Admission Test Marks" subtitle="Manage the student's admission test results.">
        <x-slot:actions><a href="{{ route('students.index') }}" class="btn btn-outline-secondary"><i
                    class="ti ti-arrow-left me-1"></i> Back to Students</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <div class="card">
        <div class="card-header">
            <h5 class="mb-0">Student Information</h5>
        </div>
        <div class="card-body">
            <div class="row g-4 align-items-center">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-3">
                        @if($student->getFirstMediaUrl())<img src="{{ $student->getFirstMediaUrl() }}"
                            class="rounded-circle img-thumbnail" width="80" height="80" alt="Student Photo">@else<div
                            class="avatar avatar-xl rounded-circle bg-light text-secondary d-flex align-items-center justify-content-center">
                            <i class="ti ti-user fs-2"></i>
                        </div>@endif
                        <div>
                            <h5 class="mb-1">{{ trim($student->first_name.' '.$student->last_name) }}</h5>
                            <div class="text-muted small">Father: {{ $student->father_name ?: '—' }}</div>
                            <div class="mt-2">
                                <x-status-badge
                                    :active="$student->status === 'active' ? true : ($student->status === 'draft' ? null : false)"
                                    :label="ucfirst($student->status ?? 'Unknown')" />
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <div class="text-muted small"><i class="ti ti-id me-1"></i>College Roll Number</div>
                            <div class="fw-semibold">{{ $registration?->college_roll_number ?: '—' }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small"><i class="ti ti-address-book me-1"></i>CNIC</div>
                            <div class="fw-semibold">{{ $student->cnic ?: '—' }}</div>
                        </div>
                        <div class="col-sm-4">
                            <div class="text-muted small"><i class="ti ti-school me-1"></i>Program / Session</div>
                            <div class="fw-semibold">{{ $registration?->sessionProgram?->program?->title ?: '—' }}</div>
                            <div class="small text-muted">
                                {{ $registration?->sessionProgram?->academicSession?->name ?: '—' }}</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header">
                    <h5 class="mb-1">Test Result Details</h5><span class="small text-muted"
                        id="form-mode">{{ $testRecord ? 'Edit Test Result' : 'Add New Test Result' }}</span>
                </div>
                <form id="test-form"
                    action="{{ $testRecord ? route('students.test-marks.result.update', [$student, $testRecord]) : route('students.test-marks.store', $student) }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf <span id="method-container">@if($testRecord) @method('PUT') @endif</span>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-6"><label class="form-label" for="academic_session_id">Academic Session
                                    <span class="text-danger">*</span></label><select id="academic_session_id"
                                    name="academic_session_id"
                                    class="form-select erp-select2 @error('academic_session_id') is-invalid @enderror"
                                    required>
                                    <option value="">Select Session</option>@foreach($sessions as $session)<option
                                        value="{{ $session->id }}"
                                        @selected((string)$selectedSessionId===(string)$session->
                                        id)>{{ $session->name ?? $session->title }}</option>@endforeach
                                </select>@error('academic_session_id')<div class="invalid-feedback">{{ $message }}</div>
                                @enderror</div>
                            <div class="col-md-6"><label class="form-label" for="session_program_id">Session
                                    Program</label><select id="session_program_id" name="session_program_id"
                                    class="form-select erp-select2 @error('session_program_id') is-invalid @enderror">
                                    <option value="">Select Program</option>@foreach($sessionPrograms as $program)
                                    <option value="{{ $program->id }}"
                                        @selected((string)$selectedProgramId===(string)$program->
                                        id)>{{ $program->title }}</option>@endforeach
                                </select>@error('session_program_id')<div class="invalid-feedback">{{ $message }}</div>
                                @enderror</div>
                            <div class="col-md-6"><label class="form-label" for="test_title">Test Title <span
                                        class="text-danger">*</span></label><input id="test_title" name="test_title"
                                    class="form-control @error('test_title') is-invalid @enderror"
                                    value="{{ old('test_title', $testRecord->test_title ?? 'Admission Test') }}"
                                    required maxlength="150">@error('test_title')<div class="invalid-feedback">
                                    {{ $message }}</div>@enderror</div>
                            <div class="col-md-6"><label class="form-label" for="roll_no">Test Roll No.</label><input
                                    id="roll_no" name="roll_no"
                                    class="form-control @error('roll_no') is-invalid @enderror"
                                    value="{{ old('roll_no', $testRecord->roll_no ?? '') }}"
                                    maxlength="100">@error('roll_no')<div class="invalid-feedback">{{ $message }}</div>
                                @enderror</div>
                            <div class="col-md-6"><label class="form-label" for="test_date">Test Date</label><input
                                    type="date" id="test_date" name="test_date"
                                    class="form-control @error('test_date') is-invalid @enderror"
                                    value="{{ old('test_date', $testRecord?->test_date?->format('Y-m-d')) }}">@error('test_date')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                            <div class="col-md-6"><label class="form-label" for="status">Status</label><select
                                    id="status" name="status"
                                    class="form-select erp-select2 @error('status') is-invalid @enderror">@foreach(['pending'
                                    => 'Pending (Auto on Save)', 'passed' => 'Passed', 'failed' => 'Failed'] as $value
                                    => $label)<option value="{{ $value }}" @selected(old('status', $testRecord->status
                                        ?? 'pending') === $value)>{{ $label }}</option>
                                    @endforeach</select>@error('status')<div class="invalid-feedback">{{ $message }}
                                </div>@enderror</div>
                            @foreach(['obtained_marks' => 'Obtained Marks', 'total_marks' => 'Total Marks'] as $field =>
                            $label)<div class="col-md-6"><label class="form-label" for="{{ $field }}">{{ $label }} <span
                                        class="text-danger">*</span></label><input type="number" step="0.01"
                                    min="{{ $field === 'total_marks' ? '0.01' : '0' }}" id="{{ $field }}"
                                    name="{{ $field }}" class="form-control @error($field) is-invalid @enderror"
                                    value="{{ old($field, $testRecord->$field ?? ($field === 'total_marks' ? 100 : '')) }}"
                                    required>@error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>@endforeach
                            <div class="col-12"><label for="result_card" class="form-label">Result Card
                                    Attachment</label><input type="file" id="result_card" name="result_card"
                                    accept=".pdf,.jpg,.jpeg,.png,.webp"
                                    class="form-control @error('result_card') is-invalid @enderror">
                                <div class="form-text">PDF or image, up to 5 MB.</div>@error('result_card')<div
                                    class="invalid-feedback">{{ $message }}</div>@enderror<div id="result-attachments"
                                    class="mt-2"></div>
                            </div>
                            <div class="col-12"><label for="remarks" class="form-label">Remarks</label><textarea
                                    id="remarks" name="remarks" rows="3"
                                    class="form-control @error('remarks') is-invalid @enderror">{{ old('remarks', $testRecord->remarks ?? '') }}</textarea>@error('remarks')
                                <div class="invalid-feedback">{{ $message }}</div>@enderror
                            </div>
                        </div>
                    </div>
                    <div class="card-footer d-flex justify-content-end gap-2"><button type="submit" id="save-result"
                            class="btn btn-primary">{{ $testRecord ? 'Update Test Result' : 'Save Test Result' }}</button><a
                            href="{{ route('students.test-marks', $student) }}" class="btn btn-outline-secondary">Reset
                            / Cancel</a></div>
                </form>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">Test Results</h5><span class="meta-chip">{{ $results->count() }}
                        {{ Str::plural('Result', $results->count()) }}</span>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead>
                                <tr>
                                    <th scope="col">Test</th>
                                    <th scope="col">Marks</th>
                                    <th scope="col">Program</th>
                                    <th scope="col">Status</th>
                                    <th scope="col" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($results as $result)<tr @class(['table-active'=> $testRecord?->id ===
                                    $result->id]) data-result-id="{{ $result->id }}"><td><span
                                            class="fw-semibold">{{ $result->test_title }}</span>
                                        <div class="small text-muted">{{ $result->test_date?->format(setting('date_format', 'd-m-Y')) ?? '—' }}
                                        </div>
                                    </td>
                                    <td>{{ $result->obtained_marks }} / {{ $result->total_marks }}<div
                                            class="small text-muted">{{ $result->percentage }}%</div>
                                    </td>
                                    <td><span class="fw-semibold">{{ $result->program?->title ?: '—' }}</span>
                                        <div class="small text-muted">
                                            {{ $result->academicSession?->name ?: '—' }}
                                        </div>
                                    </td>
                                    <td>
                                        <x-status-badge
                                            :active="$result->status === 'passed' ? true : ($result->status === 'failed' ? false : null)"
                                            :label="ucfirst($result->status)" />
                                    </td>
                                    <td>
                                        <div class="action-group"><a
                                                href="{{ route('students.test-marks', ['student' => $student->id, 'edit' => $result->id]) }}"
                                                class="action-btn edit-result" title="Edit Test Result"
                                                aria-label="Edit {{ $result->test_title }}"
                                                data-id="{{ $result->id }}"><i class="ti ti-edit"></i></a>
                                            <form method="POST"
                                                action="{{ route('students.test-marks.result.destroy', [$student, $result]) }}"
                                                data-confirm-delete="Delete this test result?">@csrf
                                                @method('DELETE')<button type="submit" class="action-btn action-danger"
                                                    title="Delete Test Result"><i class="ti ti-trash"></i></button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                                @empty<tr>
                                    <td colspan="5" class="text-center text-muted py-5"><i
                                            class="ti ti-clipboard-off fs-2 d-block mb-2"></i>No test results recorded
                                        yet.</td>
                                </tr>@endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const results = @json($resultData);
    const session = document.getElementById('academic_session_id'),
        program = document.getElementById('session_program_id');
    const endpoint = @json(route('students.test-marks.session-programs'));
    $('select.erp-select2').select2({
        width: '100%',
        selectionCssClass: 'form-select erp-select2-selection',
        dropdownCssClass: 'erp-select2-dropdown'
    });
    document.addEventListener('invalid', e => {
        if (e.target.matches('select.erp-select2')) {
            e.preventDefault();
            $(e.target).select2('open');
        }
    }, true);
    let sequence = 0;
    async function loadPrograms(sessionId, selected = '') {
        const current = ++sequence;
        program.replaceChildren(new Option(sessionId ? 'Loading programs...' : 'Select Program', ''));
        $(program).trigger('change.select2');
        if (!sessionId) return;
        try {
            const response = await fetch(endpoint + '?academic_session_id=' + encodeURIComponent(
                sessionId), {
                headers: {
                    'Accept': 'application/json'
                }
            });
            if (!response.ok) throw new Error();
            const data = await response.json();
            if (current !== sequence) return;
            program.replaceChildren(new Option('Select Program', ''));
            data.forEach(item => program.add(new Option(item.name, item.id, false, String(item.id) ===
                String(selected))));
            $(program).trigger('change.select2');
        } catch (_) {
            if (current === sequence) {
                program.replaceChildren(new Option('Failed to load programs', ''));
                $(program).trigger('change.select2');
            }
        }
    }
    $(session).on('change', () => loadPrograms(session.value));

    function attachments(record) {
        const container = document.getElementById('result-attachments');
        container.replaceChildren();
        (record?.attachments || []).forEach(file => {
            const link = document.createElement('a');
            link.href = file.url;
            link.textContent = file.name;
            link.target = '_blank';
            link.rel = 'noopener';
            link.className = 'd-block small';
            container.appendChild(link);
        });
    }
    document.querySelectorAll('.edit-result').forEach(link => link.addEventListener('click', e => {
        e.preventDefault();
        const record = results[link.dataset.id];
        if (!record) return;
        document.getElementById('test-form').action = record.update_url;
        document.getElementById('method-container').innerHTML =
            '<input type="hidden" name="_method" value="PUT">';
        ['test_title', 'roll_no', 'test_date', 'obtained_marks', 'total_marks', 'remarks'].forEach(
            name => {
                document.getElementById(name).value = record[name] ?? '';
            });
        document.getElementById('result_card').value = '';
        $(session).val(record.academic_session_id).trigger('change.select2');
        $(document.getElementById('status')).val(record.status).trigger('change.select2');
        loadPrograms(record.academic_session_id, record.session_program_id);
        attachments(record);
        document.getElementById('form-mode').textContent = 'Edit Test Result';
        document.getElementById('save-result').textContent = 'Update Test Result';
        document.querySelectorAll('[data-result-id]').forEach(row => row.classList.toggle(
            'table-active', row.dataset.resultId === String(record.id)));
        history.replaceState(null, '', link.href);
    }));
    @if($testRecord) attachments(results[{
        {
            $testRecord - > id
        }
    }]);
    @endif
});
</script>
@endpush
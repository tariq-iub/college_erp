@extends('layouts.app')

@section('title', 'Register Student in Program')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Register Student & Allocate Fee Package</h4>
                <small class="text-muted">Enroll student into an offered session program, enter Registration/Roll No, and customize fee heads</small>
            </div>
            <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Back to Enrollments</a>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('enrollments.store') }}" method="POST">
            @csrf

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-white fw-semibold">1. Student & Program Registration</div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="student_id" class="form-label">Select Student <span class="text-danger">*</span></label>
                            <select id="student_id" name="student_id" class="form-select erp-select2" required>
                                <option value="">-- Choose Student --</option>
                                @foreach ($students as $student)
                                    @php($studentName = mb_strtoupper(trim($student->first_name . ' ' . $student->last_name)))
                                    <option value="{{ $student->id }}" data-name="{{ $studentName }}" data-cnic="{{ $student->cnic }}" data-photo="{{ $student->getFirstMediaUrl() }}" @selected(old('student_id') == $student->id)>
                                        {{ $studentName }} {{ $student->cnic }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="session_program_id" class="form-label">Session Program <span class="text-danger">*</span></label>
                            <select id="session_program_id" name="session_program_id" class="form-select erp-select2" required>
                                <option value="">-- Choose Offered Program --</option>
                                @foreach ($sessionPrograms as $sp)
                                    <option value="{{ $sp->id }}" data-program="{{ $sp->program?->title ?? 'Program' }}" data-session="{{ $sp->academicSession?->name }}" data-university="{{ $sp->university?->name }}" @selected(old('session_program_id') == $sp->id)>
                                        {{ $sp->program?->title }} — {{ $sp->academicSession?->name }} {{ $sp->university?->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label for="registration_no" class="form-label">Registration No <span class="text-danger">*</span></label>
                            <input type="text" id="registration_no" name="registration_no" value="{{ old('registration_no') }}" class="form-control" placeholder="e.g., 2026-IUB-1045" required>
                        </div>

                        <div class="col-md-3">
                            <label for="roll_no" class="form-label">Roll No <span class="text-danger">*</span></label>
                            <input type="text" id="roll_no" name="roll_no" value="{{ old('roll_no') }}" class="form-control" placeholder="e.g., BSCS-F26-012" required>
                        </div>

                        <div class="col-md-3">
                            <label for="enrollment_date" class="form-label">Enrollment Date <span class="text-danger">*</span></label>
                            <input type="date" id="enrollment_date" name="enrollment_date" value="{{ old('enrollment_date', now()->format('Y-m-d')) }}" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                            <select id="status" name="status" class="form-select erp-select2" required>
                                <option value="active" @selected(old('status', 'active') === 'active')>Active</option>
                                <option value="frozen" @selected(old('status') === 'frozen')>Frozen</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label for="remarks" class="form-label">Remarks</label>
                            <input type="text" id="remarks" name="remarks" value="{{ old('remarks') }}" class="form-control" placeholder="Optional admission or scholarship notes">
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm">
                <div class="card-header bg-white d-flex justify-content-between align-items-center">
                    <span class="fw-semibold">2. Program Fee Package (<span id="templateTitleLabel" class="text-primary">Select a session program above</span>)</span>
                    <input type="hidden" name="fee_template_id" id="fee_template_id" value="{{ old('fee_template_id') }}">
                </div>
                <div class="card-body p-0">
                    <div id="feeTemplateAlert" class="p-4 text-center text-muted">
                        Select a Session Program to load its attached Fee Template and Fee Heads.
                    </div>

                    <div class="table-responsive d-none" id="feeHeadsTableWrapper">
                        <table class="table table-bordered align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Fee Head</th>
                                <th style="width: 180px;">Standard Fee</th>
                                <th style="width: 180px;">Discount / Waiver</th>
                                <th style="width: 180px;">Net Payable</th>
                            </tr>
                            </thead>
                            <tbody id="feeHeadsTbody"></tbody>
                            <tfoot class="table-light fw-bold">
                            <tr>
                                <td class="text-end">Totals:</td>
                                <td id="totalGrossCell">0.00</td>
                                <td id="totalDiscountCell">0.00</td>
                                <td id="totalNetCell" class="text-primary">0.00</td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>
                <div class="card-footer bg-white d-flex gap-2">
                    <button type="submit" class="btn btn-primary">Save Enrollment & Fee Package</button>
                    <a href="{{ route('enrollments.index') }}" class="btn btn-light">Cancel</a>
                </div>
            </div>
        </form>
    </div>

    <script>
        async function loadProgramFeeTemplate(sessionProgramId) {
            const alertBox = document.getElementById('feeTemplateAlert');
            const wrapper = document.getElementById('feeHeadsTableWrapper');
            const tbody = document.getElementById('feeHeadsTbody');
            const titleLabel = document.getElementById('templateTitleLabel');
            const templateInput = document.getElementById('fee_template_id');

            if (!sessionProgramId) {
                alertBox.classList.remove('d-none');
                alertBox.textContent = 'Select a Session Program to load its attached Fee Template and Fee Heads.';
                wrapper.classList.add('d-none');
                tbody.innerHTML = '';
                titleLabel.textContent = 'Select a session program above';
                templateInput.value = '';
                return;
            }

            alertBox.classList.remove('d-none');
            alertBox.textContent = 'Loading fee template...';
            wrapper.classList.add('d-none');

            const url = "{{ route('enrollments.program-fee', ':id') }}".replace(':id', sessionProgramId);
            const response = await fetch(url);
            const data = await response.json();

            if (!data.has_template || !data.heads.length) {
                alertBox.textContent = data.message || 'No fee heads configured for this program.';
                titleLabel.textContent = 'No Template Attached';
                templateInput.value = '';
                return;
            }

            templateInput.value = data.template_id;
            titleLabel.textContent = data.template_title;
            alertBox.classList.add('d-none');
            wrapper.classList.remove('d-none');

            tbody.innerHTML = data.heads.map((head, idx) => `
        <tr>
            <td>
                <input type="hidden" name="items[${idx}][fee_head_id]" value="${head.fee_head_id}">
                <span class="fw-semibold">${head.title}</span>
                ${head.is_refundable ? '<span class="badge bg-info text-dark ms-1">Refundable</span>' : ''}
                ${head.is_optional ? '<span class="badge bg-secondary ms-1">Optional</span>' : ''}
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][amount]" value="${head.amount.toFixed(2)}" class="form-control form-control-sm fee-amount" oninput="recalculateFeeTotals()" required>
            </td>
            <td>
                <input type="number" step="0.01" min="0" name="items[${idx}][discount]" value="0.00" class="form-control form-control-sm fee-discount" oninput="recalculateFeeTotals()">
            </td>
            <td class="fw-semibold fee-net">${head.amount.toFixed(2)}</td>
        </tr>
    `).join('');

            recalculateFeeTotals();
        }

        function recalculateFeeTotals() {
            let gross = 0, discount = 0, net = 0;
            document.querySelectorAll('#feeHeadsTbody tr').forEach(row => {
                const amt = parseFloat(row.querySelector('.fee-amount').value) || 0;
                const disc = Math.min(amt, parseFloat(row.querySelector('.fee-discount').value) || 0);
                const rowNet = amt - disc;
                row.querySelector('.fee-net').textContent = rowNet.toFixed(2);
                gross += amt;
                discount += disc;
                net += rowNet;
            });
            document.getElementById('totalGrossCell').textContent = gross.toFixed(2);
            document.getElementById('totalDiscountCell').textContent = discount.toFixed(2);
            document.getElementById('totalNetCell').textContent = net.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', () => {
            const initialSp = document.getElementById('session_program_id').value;
            if (initialSp) loadProgramFeeTemplate(initialSp);
        });
    </script>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>
    document.addEventListener('DOMContentLoaded', () => {
        const options = {
            width: '100%',
            selectionCssClass: 'form-select erp-select2-selection',
            dropdownCssClass: 'erp-select2-dropdown',
        };

        function renderStudent(item) {
            if (!item.id) return item.text;
            const option = item.element;
            const row = $('<span>').addClass('d-flex align-items-center gap-2');
            const avatar = $('<span>').addClass('erp-select2-avatar');
            if (option.dataset.photo) {
                avatar.append($('<img>').attr({ src: option.dataset.photo, alt: '' }));
            } else {
                avatar.append($('<i>').addClass('ti ti-user').attr('aria-hidden', 'true'));
            }
            const details = $('<span>').addClass('d-flex flex-column');
            details.append($('<span>').addClass('fw-semibold').text(option.dataset.name));
            details.append($('<small>').addClass('text-muted').text(option.dataset.cnic || '—'));
            return row.append(avatar, details);
        }

        function renderProgram(item) {
            if (!item.id) return item.text;
            const data = item.element.dataset;
            return $('<span>').addClass('d-flex flex-column')
                .append($('<span>').addClass('fw-semibold').text(data.program))
                .append($('<small>').addClass('text-muted').text([data.session, data.university].filter(Boolean).join(' • ')));
        }

        $('#student_id').select2({ ...options, templateResult: renderStudent,
            templateSelection: item => item.id ? item.element.dataset.name : item.text });
        $('#session_program_id').select2({ ...options, templateResult: renderProgram,
            templateSelection: item => item.id ? item.element.dataset.program : item.text })
            .on('change', function () { loadProgramFeeTemplate(this.value); });
        $('#status').select2(options);

        document.addEventListener('invalid', event => {
            if (event.target.matches('select.erp-select2')) {
                event.preventDefault();
                $(event.target).select2('open');
            }
        }, true);
    });
</script>
@endpush

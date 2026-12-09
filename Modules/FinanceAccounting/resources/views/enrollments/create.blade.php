@extends('layouts.app')

@section('title', 'Assign Fee Package')
@section('page-title', 'Assign Fee Package')

@section('content')
<div class="content">
    <x-page-header title="Assign Fee Package" subtitle="Choose a registered student and review their program fees.">
        <x-slot:actions><a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Fee Packages</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <form method="POST" action="{{ route('enrollments.store') }}">
        @csrf
        <section class="card mb-4" aria-labelledby="registered-student-title">
            <div class="card-header d-flex flex-wrap align-items-center gap-3">
                <span class="bg-primary bg-opacity-10 text-primary rounded p-2 d-inline-flex" aria-hidden="true"><i class="ti ti-user-check fs-20"></i></span>
                <div><h2 id="registered-student-title" class="fs-17 mb-1">Registered Student</h2><p class="text-muted small mb-0">Choose a registration without an assigned fee package.</p></div>
            </div>
            <div class="card-body">
                <div class="row g-3 align-items-end">
                    <div class="col-lg-8">
                        <label for="enrollment_id" class="form-label">Student Registration <span class="text-danger">*</span></label>
                        <select id="enrollment_id" name="enrollment_id" class="form-select erp-select2" required>
                            <option value="">Select Student Registration</option>
                            @foreach($registrations as $registration)
                                @php
                                    $studentName = mb_strtoupper(trim(($registration->student?->first_name ?? '').' '.($registration->student?->last_name ?? ''))) ?: 'STUDENT';
                                    $rollNumber = $registration->college_roll_number ?: ($registration->roll_no ?: '—');
                                    $programName = $registration->sessionProgram?->program?->title ?: '—';
                                    $academicYear = $registration->sessionProgram?->academicSession?->name ?: '—';
                                @endphp
                                <option value="{{ $registration->id }}" data-session-program="{{ $registration->session_program_id }}" data-name="{{ $studentName }}" data-roll="{{ $rollNumber }}" data-program="{{ $programName }}" data-academic-year="{{ $academicYear }}" data-photo="{{ $registration->student?->getFirstMediaUrl() ?? '' }}" @selected(old('enrollment_id') == $registration->id)>{{ $studentName }} — {{ $rollNumber }} — {{ $programName }} — {{ $academicYear }}</option>
                            @endforeach
                        </select>
                        @error('enrollment_id')<div class="text-danger small mt-1">{{ $message }}</div>@enderror
                        <div class="form-text">Search by student name, roll number, program, or academic year.</div>
                    </div>
                    <div class="col-lg-4"><div class="bg-light rounded p-3 d-flex align-items-start gap-2 h-100"><i class="ti ti-info-circle text-primary fs-20" aria-hidden="true"></i><span class="small text-muted">The student's program determines the fee template shown below.</span></div></div>
                </div>
            </div>
        </section>

        <section class="card" aria-labelledby="fee-package-title">
            <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-3">
                <div class="d-flex align-items-center gap-3"><span class="bg-primary bg-opacity-10 text-primary rounded p-2 d-inline-flex" aria-hidden="true"><i class="ti ti-receipt fs-20"></i></span><div><h2 id="fee-package-title" class="fs-17 mb-1">Program Fee Package</h2><p class="text-muted small mb-0">Review fee heads and adjust amounts or discounts.</p></div></div>
                <span id="templateTitleLabel" class="meta-chip text-primary d-none"></span>
                <input type="hidden" name="fee_template_id" id="fee_template_id" value="{{ old('fee_template_id') }}">
            </div>
            <div class="card-body">
                <div class="bg-light rounded p-4 text-center" role="status"><i class="ti ti-file-invoice fs-1 text-primary" aria-hidden="true"></i><div id="feeTemplateAlert" class="text-muted mt-2">Select a student registration to load the fee template.</div></div>
                <div class="table-responsive d-none" id="feeHeadsTableWrapper">
                    <table class="table align-middle mb-0">
                        <thead><tr><th scope="col">Fee Head</th><th scope="col">Standard Fee</th><th scope="col">Discount / Waiver</th><th scope="col">Net Payable</th></tr></thead>
                        <tbody id="feeHeadsTbody"></tbody>
                        <tfoot class="table-light fw-semibold"><tr><th scope="row">Totals</th><td id="totalGrossCell">0.00</td><td id="totalDiscountCell">0.00</td><td id="totalNetCell" class="text-primary">0.00</td></tr></tfoot>
                    </table>
                </div>
            </div>
            <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-3">
                <span class="text-muted small"><i class="ti ti-info-circle me-1" aria-hidden="true"></i>Review the fees before saving.</span>
                <div class="d-flex flex-wrap gap-2"><a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Fee Package</button></div>
            </div>
        </section>
    </form>
</div>
@endsection

@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script><script>
$(function () {
 const select = $('#enrollment_id'), body = document.getElementById('feeHeadsTbody'), alertBox = document.getElementById('feeTemplateAlert'), wrapper = document.getElementById('feeHeadsTableWrapper'), title = document.getElementById('templateTitleLabel'), template = document.getElementById('fee_template_id');
 const previous = @json(old('items', [])); let requestVersion = 0;
 function totals() { let gross = 0, discount = 0; body.querySelectorAll('tr').forEach(row => { const amount = Number(row.querySelector('.amount').value) || 0, reduction = Math.min(amount, Number(row.querySelector('.discount').value) || 0); row.querySelector('.net').textContent = (amount - reduction).toFixed(2); gross += amount; discount += reduction; }); document.getElementById('totalGrossCell').textContent = gross.toFixed(2); document.getElementById('totalDiscountCell').textContent = discount.toFixed(2); document.getElementById('totalNetCell').textContent = (gross-discount).toFixed(2); }
 async function load(restore) {
  const current = ++requestVersion, option = select[0].selectedOptions[0], id = option?.dataset.sessionProgram;
  body.replaceChildren(); template.value = ''; title.textContent = ''; title.classList.add('d-none'); wrapper.classList.add('d-none'); alertBox.parentElement.classList.remove('d-none');
  if (!id) { alertBox.textContent = 'Select a student registration to load the fee template.'; return; }
  alertBox.textContent = 'Loading fee template...';
  try { const response = await fetch(@json(route('enrollments.program-fee', ':id')).replace(':id', encodeURIComponent(id))); if (!response.ok) throw new Error(); const data = await response.json(); if (current !== requestVersion) return;
   if (!data.has_template || !data.heads.length) { alertBox.textContent = data.message || 'No fee heads configured for this program.'; return; }
   template.value = data.template_id; title.textContent = data.template_title; title.classList.remove('d-none'); alertBox.parentElement.classList.add('d-none'); wrapper.classList.remove('d-none');
   data.heads.forEach((head, i) => { const old = restore ? previous.find(item => String(item.fee_head_id) === String(head.fee_head_id)) : null; const row = document.createElement('tr'); const label = document.createElement('td'); label.textContent = head.title; const hidden = document.createElement('input'); hidden.type = 'hidden'; hidden.name = `items[${i}][fee_head_id]`; hidden.value = head.fee_head_id; label.append(hidden); row.append(label);
    for (const [key, val] of [['amount', old?.amount ?? head.amount], ['discount', old?.discount ?? 0]]) { const cell = document.createElement('td'), input = document.createElement('input'); input.type = 'number'; input.step = '0.01'; input.min = '0'; input.name = `items[${i}][${key}]`; input.value = val; input.className = `form-control ${key}`; input.required = key === 'amount'; input.setAttribute('aria-label', `${head.title} ${key}`); input.addEventListener('input', totals); cell.append(input); row.append(cell); } const net = document.createElement('td'); net.className = 'net'; row.append(net); body.append(row); }); totals();
  } catch { if (current === requestVersion) alertBox.textContent = 'Unable to load the fee template. Please try again.'; }
 }
 function registrationOption(item) {
  if (!item.id) return item.text;
  const data = item.element.dataset;
  const thumbnail = $('<span>').addClass('d-inline-flex flex-shrink-0 align-items-center justify-content-center rounded bg-light text-secondary overflow-hidden').css({width:'48px',height:'48px'});
  const fallback = () => thumbnail.empty().append($('<i>').addClass('ti ti-user fs-20').attr('aria-hidden', 'true'));
  if (data.photo) {
   const image = $('<img>').attr({src:data.photo, alt:''}).css({width:'100%',height:'100%',objectFit:'cover'}).on('error', fallback);
   thumbnail.append(image);
  } else fallback();
  const details = $('<span>').addClass('d-flex flex-column');
  details.append($('<span>').addClass('text-uppercase fw-bold').text(data.name));
  details.append($('<small>').addClass('text-muted').text('Roll Number: ' + data.roll));
  details.append($('<small>').addClass('text-muted').text('Program: ' + data.program));
  details.append($('<small>').addClass('text-muted').text('Academic Year: ' + data.academicYear));
  return $('<span>').addClass('d-flex align-items-center gap-3').append(thumbnail, details);
 }
 select.select2({width:'100%',selectionCssClass:'form-select erp-select2-selection',dropdownCssClass:'erp-select2-dropdown',templateResult:registrationOption,templateSelection:item => item.id ? `${item.element.dataset.name} — ${item.element.dataset.roll}` : item.text}).on('change', () => load(false)); if (select.val()) load(true);
 document.addEventListener('invalid', e => { if(e.target.matches('select.erp-select2')) { e.preventDefault(); $(e.target).select2('open'); } }, true);
});
</script>@endpush

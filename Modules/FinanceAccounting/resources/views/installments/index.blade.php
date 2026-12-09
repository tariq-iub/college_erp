@extends('layouts.app')

@section('title', 'Configure Fee Installments')
@section('page-title', 'Fee Installments')

@section('content')
@php
    $student = $package->enrollment?->student;
    $studentName = trim(($student?->first_name ?? '').' '.($student?->last_name ?? '')) ?: 'Student';
    $existingRows = $package->installments->map(fn ($inst) => [
        'title' => $inst->title,
        'due_date' => $inst->due_date?->format('Y-m-d'),
        'amount' => preg_match('/^\d+\.0+$/', (string) $inst->amount) ? (string) (int) $inst->amount : (string) $inst->amount,
        'status' => $inst->status,
    ])->all();
    $defaultAmounts = $initialAmounts ?: [$wholeTotal ?? $package->net_amount];
    $defaultRows = collect($defaultAmounts)->map(fn ($amount, $index) => [
        'title' => 'Installment #'.($index + 1),
        'due_date' => now()->addDays(10)->addMonthsNoOverflow($index * 2)->format('Y-m-d'),
        'amount' => $amount, 'status' => 'pending',
    ])->all();
    $rows = old('installments', $existingRows ?: $defaultRows);
@endphp
<div class="content">
    <x-page-header title="Configure Fee Installments" :subtitle="$studentName.' · '.($package->enrollment?->college_roll_number ?: '—')">
        <x-slot:actions><a href="{{ route('enrollments.show', $package->program_enrollment_id) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Ledger</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if(!$canEdit)<div class="alert alert-warning" role="alert">This schedule cannot be overwritten because payments have already been collected.</div>@endif
    @if($wholeTotal === null || $wholeTotal < 1)<div class="alert alert-warning" role="alert">The package total must be a positive whole number before an installment plan can be saved. Current total: {{ number_format((float) $package->net_amount, 2) }}.</div>@endif

    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-xl-3"><div class="card h-100 mb-0"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-2"><span class="text-muted">Total Package Amount</span><i class="ti ti-wallet fs-20 text-primary" aria-hidden="true"></i></div><div class="fs-20 fw-bold">{{ $wholeTotal !== null ? number_format($wholeTotal) : number_format((float) $package->net_amount, 2) }}</div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100 mb-0"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-2"><span class="text-muted">Installments Count</span><i class="ti ti-list-numbers fs-20 text-primary" aria-hidden="true"></i></div><div id="installment-count" class="fs-20 fw-bold">{{ count($rows) }}</div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100 mb-0"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-2"><span class="text-muted">Allocated Total</span><i class="ti ti-calculator fs-20 text-primary" aria-hidden="true"></i></div><div id="allocated-total" class="fs-20 fw-bold">—</div></div></div></div>
        <div class="col-sm-6 col-xl-3"><div class="card h-100 mb-0"><div class="card-body"><div class="d-flex justify-content-between align-items-center mb-2"><span class="text-muted">Balance Status</span><i class="ti ti-scale fs-20 text-primary" aria-hidden="true"></i></div><span id="balance-status" class="badge bg-secondary" role="status" aria-live="polite">Checking</span></div></div></div>
    </div>

    <section class="card mb-4" aria-labelledby="generator-title">
        <div class="card-header"><h2 id="generator-title" class="fs-17 mb-1">Generate Installments</h2><p class="text-muted small mb-0">Split the total into whole amounts; any remainder is added to the final installment.</p></div>
        <div class="card-body"><div class="row g-3 align-items-end">
            <div class="col-sm-6 col-xl-3"><label for="splitCount" class="form-label">Number of Installments</label><input type="number" id="splitCount" min="1" max="12" step="1" value="{{ min(12, max(1, count($rows))) }}" class="form-control" @disabled(!$canEdit)></div>
            <div class="col-sm-6 col-xl-3"><label for="intervalMonths" class="form-label">Interval in Months</label><input type="number" id="intervalMonths" min="1" max="12" step="1" value="2" class="form-control" @disabled(!$canEdit)></div>
            <div class="col-sm-6 col-xl-3"><label for="firstDueDate" class="form-label">Start Date</label><input type="date" id="firstDueDate" value="{{ now()->addDays(10)->format('Y-m-d') }}" class="form-control" @disabled(!$canEdit)></div>
            <div class="col-sm-6 col-xl-3"><button type="button" id="generate-installments" class="btn btn-outline-primary w-100" @disabled(!$canEdit || $wholeTotal === null || $wholeTotal < 1)><i class="ti ti-refresh me-2" aria-hidden="true"></i>Generate / Recalculate</button></div>
        </div><div id="generator-error" class="text-danger small mt-2 d-none" role="alert"></div></div>
    </section>

    <form action="{{ route('installments.store', $package) }}" method="POST" id="installment-form">@csrf
        <section class="card" aria-labelledby="installment-schedule-title">
            <div class="card-header"><h2 id="installment-schedule-title" class="fs-17 mb-1">Installment Schedule</h2><p class="text-muted small mb-0">Review the dates and whole amounts before saving.</p></div>
            <div class="card-body p-0"><div class="table-responsive"><table class="table erp-directory-table align-middle mb-0">
                <thead><tr><th scope="col">#</th><th scope="col">Installment Title</th><th scope="col">Due Date</th><th scope="col">Amount</th><th scope="col">Status</th></tr></thead>
                <tbody id="installmentsTbody">@foreach($rows as $idx => $row)<tr>
                    <td>{{ $loop->iteration }}</td>
                    <td><label class="visually-hidden" for="title-{{ $idx }}">Installment {{ $loop->iteration }} Title</label><input id="title-{{ $idx }}" type="text" name="installments[{{ $idx }}][title]" value="{{ $row['title'] ?? '' }}" class="form-control" maxlength="255" required @readonly(!$canEdit)></td>
                    <td><label class="visually-hidden" for="due-{{ $idx }}">Installment {{ $loop->iteration }} Due Date</label><input id="due-{{ $idx }}" type="date" name="installments[{{ $idx }}][due_date]" value="{{ $row['due_date'] ?? '' }}" class="form-control" required @readonly(!$canEdit)></td>
                    <td><label class="visually-hidden" for="amount-{{ $idx }}">Installment {{ $loop->iteration }} Amount</label><input id="amount-{{ $idx }}" type="number" min="1" step="1" name="installments[{{ $idx }}][amount]" value="{{ $row['amount'] ?? '' }}" class="form-control inst-amount" required @readonly(!$canEdit)></td>
                    <td><x-status-badge :active="($row['status'] ?? 'pending') === 'paid' ? true : null" :label="\Illuminate\Support\Str::headline($row['status'] ?? ($package->installments[$loop->index]->status ?? 'pending'))" /></td>
                </tr>@endforeach</tbody>
            </table></div></div>
            <div class="card-footer d-flex flex-wrap align-items-center justify-content-between gap-3"><span class="text-muted small"><i class="ti ti-info-circle me-1" aria-hidden="true"></i>The allocated total must match the package amount.</span><div class="d-flex flex-wrap gap-2"><a href="{{ route('enrollments.show', $package->program_enrollment_id) }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" id="save-installments" class="btn btn-primary" disabled><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Installment Plan</button></div></div>
        </section>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const total = @json($wholeTotal), canEdit = @json($canEdit);
    const body = document.getElementById('installmentsTbody'), form = document.getElementById('installment-form');
    const countLabel = document.getElementById('installment-count'), allocated = document.getElementById('allocated-total'), status = document.getElementById('balance-status'), save = document.getElementById('save-installments'), error = document.getElementById('generator-error');
    const format = value => new Intl.NumberFormat().format(value);
    function refresh() {
        const inputs = [...body.querySelectorAll('.inst-amount')];
        const valid = inputs.length > 0 && inputs.every(input => input.value !== '' && Number.isSafeInteger(Number(input.value)) && Number(input.value) > 0);
        const sum = inputs.reduce((value, input) => value + (Number.isSafeInteger(Number(input.value)) && input.value !== '' ? Number(input.value) : 0), 0);
        const balanced = valid && Number.isSafeInteger(sum) && Number.isSafeInteger(total) && total > 0 && sum === total;
        countLabel.textContent = inputs.length; allocated.textContent = format(sum);
        status.className = `badge ${balanced ? 'bg-success' : 'bg-danger'}`;
        if (total === null || total < 1) status.textContent = 'Whole Total Required';
        else if (!valid || !Number.isSafeInteger(sum)) status.textContent = 'Enter Positive Whole Amounts';
        else if (balanced) status.textContent = 'Balanced';
        else { const difference = sum - total; status.textContent = `Difference: ${difference > 0 ? '+' : '−'}${format(Math.abs(difference))}`; }
        save.disabled = !canEdit || !balanced;
        return balanced;
    }
    body.addEventListener('input', event => { if (event.target.matches('.inst-amount')) refresh(); });
    form.addEventListener('submit', event => { if (!canEdit || !refresh()) event.preventDefault(); });
    document.getElementById('generate-installments').addEventListener('click', () => {
        const count = Number(document.getElementById('splitCount').value), interval = Number(document.getElementById('intervalMonths').value), date = document.getElementById('firstDueDate').value;
        if (!Number.isInteger(count) || count < 1 || count > 12 || !Number.isInteger(interval) || interval < 1 || interval > 12 || !date || !Number.isSafeInteger(total) || total < count) {
            error.textContent = 'Enter a valid start date and numbers from 1 to 12. The installment count cannot exceed the package total.'; error.classList.remove('d-none'); return;
        }
        error.classList.add('d-none');
        const [year, month, day] = date.split('-').map(Number), base = Math.floor(total / count), remainder = total % count;
        body.replaceChildren();
        for (let i = 0; i < count; i++) {
            const targetMonth = (month - 1) + i * interval, lastDay = new Date(year, targetMonth + 1, 0).getDate(), due = new Date(year, targetMonth, Math.min(day, lastDay));
            const iso = `${due.getFullYear()}-${String(due.getMonth() + 1).padStart(2, '0')}-${String(due.getDate()).padStart(2, '0')}`;
            const row = document.createElement('tr');
            const number = document.createElement('td'); number.textContent = i + 1; row.append(number);
            for (const [field, type, value, label] of [['title', 'text', `Installment #${i + 1}`, 'Title'], ['due_date', 'date', iso, 'Due Date'], ['amount', 'number', String(base + (i === count - 1 ? remainder : 0)), 'Amount']]) {
                const cell = document.createElement('td'), input = document.createElement('input'); input.type = type; input.name = `installments[${i}][${field}]`; input.value = value; input.required = true; input.className = 'form-control'; input.setAttribute('aria-label', `Installment ${i + 1} ${label}`);
                if (field === 'amount') { input.min = '1'; input.step = '1'; input.classList.add('inst-amount'); } if (field === 'title') input.maxLength = 255;
                cell.append(input); row.append(cell);
            }
            const state = document.createElement('td'), badge = document.createElement('span'); badge.className = 'status-badge meta-chip'; badge.textContent = 'Pending'; state.append(badge); row.append(state); body.append(row);
        }
        refresh();
    });
    refresh();
})();
</script>
@endpush

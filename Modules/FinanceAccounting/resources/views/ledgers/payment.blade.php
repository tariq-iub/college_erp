@extends('layouts.app')
@section('title', 'Record Payment')
@section('page-title', 'Student Ledger')

@section('content')
<div class="content">
    <x-page-header title="Record Payment" :subtitle="'Challan '.$challan->challan_no.' · '.($student?->name ?? 'Student')">
        <x-slot:actions><a href="{{ route('finance.ledgers.show', $registration) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Ledger</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ route('finance.ledgers.challans.pay', [$registration, $challan]) }}" class="card" id="payment" data-amount="{{ $challan->ledger_amount }}" data-due="{{ $challan->due_date->toDateString() }}" data-rules="{{ $rules->map->only(['days_late', 'amount'])->toJson() }}">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Deposit Details</h2></div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label" for="deposited_on">Deposit Date <span class="text-danger">*</span></label>
                    <input type="date" id="deposited_on" name="deposited_on" min="{{ $challan->issue_date->toDateString() }}" max="{{ today()->toDateString() }}" value="{{ old('deposited_on', today()->toDateString()) }}" class="form-control @error('deposited_on') is-invalid @enderror" required>
                    @error('deposited_on')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="bank_id">Bank</label>
                    <select id="bank_id" name="bank_id" class="form-select @error('bank_id') is-invalid @enderror">
                        <option value="">Cash or Not Recorded</option>
                        @foreach ($banks as $bank)<option value="{{ $bank->id }}" @selected((int) old('bank_id', $banks->firstWhere('is_collection_account', true)?->id) === $bank->id)>{{ $bank->bank_name }} — {{ $bank->account_number }}</option>@endforeach
                    </select>
                    @error('bank_id')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-md-4">
                    <label class="form-label" for="deposit_slip_no">Deposit Slip Number</label>
                    <input id="deposit_slip_no" name="deposit_slip_no" maxlength="100" value="{{ old('deposit_slip_no') }}" class="form-control @error('deposit_slip_no') is-invalid @enderror">
                    @error('deposit_slip_no')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="col-12" id="waiver" hidden>
                    <div class="form-check mb-2"><input type="checkbox" class="form-check-input" id="waive_fine" name="waive_fine" value="1" @checked(old('waive_fine'))><label class="form-check-label" for="waive_fine">Waive the Late Fine</label></div>
                    <label class="form-label" for="fine_waiver_reason">Waiver Reason</label>
                    <input id="fine_waiver_reason" name="fine_waiver_reason" maxlength="255" value="{{ old('fine_waiver_reason') }}" class="form-control @error('fine_waiver_reason') is-invalid @enderror">
                    @error('fine_waiver_reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
            </div>
        </div>
        <ul class="list-group list-group-flush border-top">
            <li class="list-group-item d-flex justify-content-between"><span>Challan Amount, Due {{ format_date($challan->due_date) }}</span><span>{{ format_currency($challan->ledger_amount) }}</span></li>
            <li class="list-group-item d-flex justify-content-between"><span>Late Fine</span><span id="fine">0</span></li>
            <li class="list-group-item d-flex justify-content-between fw-bold"><span>Total Received</span><span id="total"></span></li>
        </ul>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-cash me-2" aria-hidden="true"></i>Mark as Paid</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const form = document.getElementById('payment');
    const rules = JSON.parse(form.dataset.rules);
    const waive = document.getElementById('waive_fine');
    const reason = document.getElementById('fine_waiver_reason');
    const refresh = () => {
        const days = Math.round((Date.parse(document.getElementById('deposited_on').value) - Date.parse(form.dataset.due)) / 86400000);
        const due = rules.filter(rule => rule.days_late <= days).at(-1)?.amount ?? 0;
        document.getElementById('waiver').hidden = due === 0;
        waive.disabled = due === 0;
        reason.disabled = due === 0 || !waive.checked;
        reason.required = !reason.disabled;
        const fine = due > 0 && waive.checked ? 0 : due;
        document.getElementById('fine').textContent = fine.toLocaleString('en-US');
        document.getElementById('total').textContent = (Number(form.dataset.amount) + fine).toLocaleString('en-US');
    };
    form.addEventListener('input', refresh);
    refresh();
})();
</script>
@endpush

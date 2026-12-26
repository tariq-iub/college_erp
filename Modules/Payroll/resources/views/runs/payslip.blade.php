@extends('layouts.app')
@section('title', 'Edit Payslip')
@section('page-title', 'Payroll')

@section('content')
@php($rows = array_values(old('items', $payslip->items)))
<div class="content">
    <x-page-header :title="$payslip->name" :subtitle="collect([$payslip->code, $payslip->designation, $run->title()])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('payroll.runs.show', $run) }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Payroll</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ route('payroll.runs.payslips.update', [$run, $payslip]) }}" class="card">
        @csrf @method('PUT')
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><div><h2 class="fs-17 mb-1">Payslip</h2><p class="small text-muted mb-0">Changes here affect this month only.</p></div><button type="button" id="add-item" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Item</button></div>
        <div class="card-body">
            <div class="row g-3 mb-4">
                <div class="col-md-4"><label class="form-label" for="basic">Basic Salary <span class="text-danger">*</span></label><input type="number" id="basic" name="basic" min="0" value="{{ old('basic', $payslip->basic) }}" class="form-control @error('basic') is-invalid @enderror" required></div>
                <div class="col-md-4"><label class="form-label" for="unpaid_days">Unpaid Days <span class="text-danger">*</span></label><input type="number" id="unpaid_days" name="unpaid_days" min="0" max="{{ $run->month->daysInMonth }}" step="0.5" value="{{ old('unpaid_days', $payslip->unpaid_days) }}" class="form-control @error('unpaid_days') is-invalid @enderror" required><div class="form-text">Basic salary and allowances are reduced for these days, out of {{ $run->month->daysInMonth }}.</div></div>
                <div class="col-md-4"><label class="form-label" for="remarks">Remarks</label><input id="remarks" name="remarks" maxlength="255" value="{{ old('remarks', $payslip->remarks) }}" class="form-control"></div>
            </div>
            <datalist id="components">@foreach ($components as $name)<option value="{{ $name }}">@endforeach</datalist>
            <div id="items">
            @foreach ([...$rows, []] as $index => $item)
                @if ($loop->last)</div><template id="item-row">@php($index = '__')@endif
                <div class="row g-3 mb-2">
                    <div class="col-md-5"><input name="items[{{ $index }}][name]" list="components" maxlength="100" value="{{ $item['name'] ?? '' }}" class="form-control" placeholder="Name" aria-label="Name"></div>
                    <div class="col-md-3"><select name="items[{{ $index }}][kind]" class="form-select" aria-label="Type">@foreach (\Modules\Payroll\Models\SalaryComponent::KINDS as $kind => $label)<option value="{{ $kind }}" @selected(($item['kind'] ?? '') === $kind)>{{ $label }}</option>@endforeach</select></div>
                    <div class="col-md-4"><input type="number" name="items[{{ $index }}][amount]" min="0" value="{{ $item['amount'] ?? '' }}" class="form-control" placeholder="Amount" aria-label="Amount"></div>
                </div>
                @if ($loop->last)</template>@endif
            @endforeach
            <p class="small text-muted mb-0">Set an amount to 0 to remove an item.</p>
        </div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Payslip</button></div>
    </form>
</div>
@endsection

@push('scripts')
<script>
(() => {
    let next = {{ count($rows) }};
    document.getElementById('add-item').addEventListener('click', () => {
        const row = document.getElementById('item-row').content.cloneNode(true);
        row.querySelectorAll('[name]').forEach(field => { field.name = field.name.replace('__', next); });
        next++;
        document.getElementById('items').append(row);
    });
})();
</script>
@endpush

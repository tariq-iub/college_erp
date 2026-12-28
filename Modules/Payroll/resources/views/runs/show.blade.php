@extends('layouts.app')
@section('title', 'Payroll for '.$run->title())
@section('page-title', 'Payroll')

@section('content')
@php
    $draft = $run->approved_at === null;
    $manage = auth()->user()->canAccessRoute('payroll.approval.store');
    $unpaid = $run->payslips->filter(fn ($slip) => $slip->payment_id === null && $slip->net > 0);
    $live = $run->payments->whereNull('reversed_at');
    $ready = collect($missing)->where('has_salary', true);
@endphp
<div class="content">
    <x-page-header :title="'Payroll for '.$run->title()" :subtitle="$draft ? 'Draft. Check each payslip before approval.' : 'Approved on '.format_date($run->approved_at).'. Payslips are locked.'">
        <x-slot:actions>
            <a href="{{ route('payroll.runs.register', $run) }}" class="btn btn-outline-primary"><i class="ti ti-download me-2" aria-hidden="true"></i>Download Register</a>
            <a href="{{ route('payroll.runs.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Payroll</a>
        </x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Summary</h2><x-status-badge :active="! $draft && $unpaid->isEmpty() ? true : null" :label="$draft ? 'Draft' : ($unpaid->isEmpty() ? 'Paid' : 'Approved')" /></div>
        <div class="card-body"><div class="row g-3">
            @foreach (['Gross' => $run->payslips->sum('gross'), 'Deductions' => $run->payslips->sum('deductions'), 'Net' => $run->payslips->sum('net'), 'Net Still to Pay' => $unpaid->sum('net')] as $label => $amount)<div class="col-md-3"><small class="text-muted d-block">{{ $label }}</small><span class="fs-17 fw-bold">{{ format_currency($amount) }}</span></div>@endforeach
        </div></div>
        @if ($draft)
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                @if ($run->payments->isEmpty())<form method="POST" action="{{ route('payroll.runs.destroy', $run) }}" data-confirm-delete="Delete this draft and all its payslips? This cannot be undone." data-confirm-title="Delete Payroll?" data-confirm-button="Delete Payroll">@csrf @method('DELETE')<button type="submit" class="btn btn-outline-danger">Delete Payroll</button></form>@endif
                @if ($ready->isNotEmpty())<form method="POST" action="{{ route('payroll.runs.missing', $run) }}">@csrf<button type="submit" class="btn btn-outline-primary">Add {{ $ready->count() }} Missing {{ Str::plural('Payslip', $ready->count()) }}</button></form>@endif
                @if ($manage)<form method="POST" action="{{ route('payroll.approval.store', $run) }}">@csrf<button type="submit" class="btn btn-primary"><i class="ti ti-lock me-2" aria-hidden="true"></i>Approve Payroll</button></form>@endif
            </div>
        @endif
    </section>

    @php($without = collect($missing)->where('has_salary', false)->pluck('name'))
    @if ($without->isNotEmpty())<div class="alert alert-info">No salary is set for {{ $without->take(5)->join(', ') }}{{ $without->count() > 5 ? ' and '.($without->count() - 5).' more' : '' }}, so {{ $without->count() === 1 ? 'this employee is' : 'they are' }} not in this payroll.</div>@endif

    @php($late = $run->payslips->filter(fn ($slip) => $slip->unpaid_days < ($leave[$slip->employee_id] ?? 0)))
    @if ($late->isNotEmpty())<div class="alert alert-info">Unpaid leave was approved after these payslips were prepared: {{ $late->map(fn ($slip) => $slip->name.' ('.$leave[$slip->employee_id].')')->join(', ') }}. {{ $draft ? 'Edit the payslips to include it.' : 'Adjust it in the next payroll.' }}</div>@endif

    <x-directory-table title="Payslips" :records="$run->payslips" record-label="employee" class="mb-4">
        <thead><tr>@if ($manage && ! $draft && $unpaid->isNotEmpty())<th scope="col"><input type="checkbox" class="form-check-input" id="select-all" checked aria-label="Select All Unpaid Payslips"></th>@endif<th scope="col">Employee</th><th scope="col">Days Marked Present</th><th scope="col">Unpaid Days</th><th scope="col">Gross</th><th scope="col">Deductions</th><th scope="col">Net</th><th scope="col">Payment</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($run->payslips as $slip)
            <tr>
                @if ($manage && ! $draft && $unpaid->isNotEmpty())<td>@if ($unpaid->contains($slip))<input type="checkbox" form="payment-form" name="payslips[]" value="{{ $slip->id }}" class="form-check-input payslip-check" checked aria-label="Pay {{ $slip->name }}">@endif</td>@endif
                <td><span class="fw-bold">{{ $slip->name }}</span><span class="d-block small text-muted">{{ collect([$slip->code, $slip->designation])->filter()->join(' · ') }}</span></td>
                <td>{{ $present[$slip->employee_id] ?? '—' }}</td><td>{{ $slip->unpaid_days ?: '—' }}</td><td>{{ number_format($slip->gross) }}</td><td>{{ number_format($slip->deductions) }}</td><td class="fw-bold">{{ number_format($slip->net) }}</td>
                <td>{{ $slip->payment ? format_date($slip->payment->paid_on) : '—' }}</td>
                <td class="text-end"><div class="action-group">
                    @if ($draft)
                        <a href="{{ route('payroll.runs.payslips.edit', [$run, $slip]) }}" class="action-btn" title="Edit Payslip" aria-label="Edit Payslip"><i class="ti ti-edit" aria-hidden="true"></i></a>
                        <form method="POST" action="{{ route('payroll.runs.payslips.destroy', [$run, $slip]) }}" data-confirm-delete="Leave {{ $slip->name }} out of this payroll?">@csrf @method('DELETE')<button type="submit" class="action-btn action-danger" title="Remove Payslip" aria-label="Remove Payslip"><i class="ti ti-trash" aria-hidden="true"></i></button></form>
                    @else
                        <a href="{{ route('payroll.runs.payslips.print', [$run, $slip]) }}" target="_blank" class="action-btn" title="Print Payslip" aria-label="Print Payslip"><i class="ti ti-printer" aria-hidden="true"></i></a>
                    @endif
                </div></td>
            </tr>
        @empty
            <x-directory-empty columns="8" title="No Payslips" icon="ti-receipt-off" />
        @endforelse
        </tbody>
    </x-directory-table>

    @if ($manage && ! $draft && $unpaid->isNotEmpty())
        <form method="POST" action="{{ route('payroll.approval.pay', $run) }}" id="payment-form" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-1">Record Salary Payment</h2><p class="small text-muted mb-0">Records that the selected payslips were paid together. It does not send money from the bank.</p></div>
            <div class="card-body"><div class="row g-3">@include('payroll::payment-fields', ['id' => 'salary'])</div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Record Payment</button></div>
        </form>
    @endif
    @if ($manage && ! $draft && $held > 0)
        <form method="POST" action="{{ route('payroll.approval.deductions', $run) }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-1">Record Payment of Deductions</h2><p class="small text-muted mb-0">{{ format_currency($held) }} is held from salaries, such as tax or provident fund. Record it here when it is paid over.</p></div>
            <div class="card-body"><div class="row g-3"><div class="col-md-4"><label class="form-label" for="amount">Amount <span class="text-danger">*</span></label><input type="number" id="amount" name="amount" min="1" max="{{ $held }}" value="{{ $held }}" class="form-control" required></div>@include('payroll::payment-fields', ['id' => 'deductions'])</div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary">Record Payment</button></div>
        </form>
    @endif

    @if ($run->payments->isNotEmpty())
        <x-directory-table title="Payments" :records="$run->payments" record-label="payment" class="mb-4">
            <thead><tr><th scope="col">Date</th><th scope="col">For</th><th scope="col">Paid From</th><th scope="col">Amount</th><th scope="col">Status</th>@if ($manage)<th scope="col" class="text-end">Reverse</th>@endif</tr></thead>
            <tbody>@foreach ($run->payments as $payment)
                <tr>
                    <td>{{ format_date($payment->paid_on) }}</td><td>{{ $payment->is_deductions ? 'Deductions' : 'Salaries' }}</td><td>{{ $payment->bank_id ? $bankNames[$payment->bank_id] ?? 'Bank' : 'Cash' }}<span class="d-block small text-muted">{{ $payment->reference }}</span></td><td class="fw-bold">{{ format_currency($payment->amount) }}</td>
                    <td><x-status-badge :active="! $payment->reversed_at" :label="$payment->reversed_at ? 'Reversed' : 'Recorded'" />@if ($payment->reversed_at)<span class="d-block small text-muted">{{ $payment->reversal_reason }}</span>@endif</td>
                    @if ($manage)<td class="text-end">@unless ($payment->reversed_at)<form method="POST" action="{{ route('payroll.approval.reverse', [$run, $payment]) }}" class="d-inline-flex gap-2" data-confirm-delete="Reverse this payment in the ledger?" data-confirm-title="Reverse Payment?" data-confirm-button="Reverse Payment">@csrf @method('DELETE')<input name="reason" maxlength="255" class="form-control" placeholder="Reason" aria-label="Reason for Reversal" required><button type="submit" class="btn btn-outline-danger">Reverse</button></form>@endunless</td>@endif
                </tr>
            @endforeach</tbody>
        </x-directory-table>
    @endif

    @if ($manage && ! $draft && $live->isEmpty())
        <form method="POST" action="{{ route('payroll.approval.destroy', $run) }}" class="card" data-confirm-delete="The ledger entry will be reversed and employees will no longer see these payslips." data-confirm-title="Return to Draft?" data-confirm-button="Return to Draft">
            @csrf @method('DELETE')
            <div class="card-header"><h2 class="fs-17 mb-0">Return to Draft</h2></div>
            <div class="card-body"><label class="form-label" for="reason">Reason <span class="text-danger">*</span></label><input id="reason" name="reason" maxlength="255" class="form-control" required></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-outline-danger">Return to Draft</button></div>
        </form>
    @endif
</div>
@endsection

@push('scripts')
<script>document.getElementById('select-all')?.addEventListener('change', event => document.querySelectorAll('.payslip-check').forEach(box => { box.checked = event.target.checked; }));</script>
@endpush

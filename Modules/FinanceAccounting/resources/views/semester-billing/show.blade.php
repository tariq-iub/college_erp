@extends('layouts.app')
@section('title', 'Bill Semester')
@section('page-title', 'Semester Billing')

@section('content')
<div class="content">
    <x-page-header :title="$offering->program.' — Semester '.$semester" :subtitle="collect([$offering->session, $offering->university])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('finance.semester-billing.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Billing</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')

    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <section class="card h-100 mb-0">
                <div class="card-header"><h2 class="fs-17 mb-0">Semester Fee per Student</h2></div>
                <ul class="list-group list-group-flush">
                    @forelse ($plan as $fee)
                        <li class="list-group-item d-flex justify-content-between gap-3"><span>{{ $fee->title }}</span><span>{{ format_currency($fee->amount) }}</span></li>
                    @empty
                        <li class="list-group-item text-muted">No fees are set for this semester. @if (auth()->user()->canAccessRoute('finance.semester-fees.edit'))<a href="{{ route('finance.semester-fees.edit', $offering->id) }}">Set Semester Fees</a>@endif</li>
                    @endforelse
                    <li class="list-group-item d-flex justify-content-between gap-3 fw-bold"><span>Total</span><span>{{ format_currency($plan->sum('amount')) }}</span></li>
                </ul>
            </section>
        </div>
        <div class="col-lg-7">
            <form method="POST" id="billing" action="{{ route('finance.semester-billing.store', [$offering->id, $semester]) }}" class="card h-100 mb-0">
                @csrf
                <input type="hidden" name="fingerprint" value="{{ $fingerprint }}">
                <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Bill Selected Students</h2><span class="meta-chip" id="selected-count" aria-live="polite">0 Selected</span></div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label" for="action">Action</label>
                            <select id="action" name="action" class="form-select">
                                @foreach (['bill' => 'Charge Fees and Generate Challans', 'charge' => 'Charge Fees Only', 'challan' => 'Generate Challans for Billed Students'] as $value => $label)<option value="{{ $value }}" @selected(old('action') === $value)>{{ $label }}</option>@endforeach
                            </select>
                        </div>
                        <div class="col-md-6" data-actions="bill charge"><label class="form-label" for="entry_date">Charge Date</label><input type="date" id="entry_date" name="entry_date" value="{{ old('entry_date', today()->toDateString()) }}" class="form-control" required></div>
                        <div class="col-md-6" data-actions="bill challan"><label class="form-label" for="due_date">Challan Due Date</label><input type="date" id="due_date" name="due_date" min="{{ today()->toDateString() }}" value="{{ old('due_date', today()->addDays(10)->toDateString()) }}" class="form-control" required></div>
                        <div class="col-12" data-actions="bill challan">
                            <div class="form-check"><input type="hidden" name="with_arrears" value="0"><input type="checkbox" class="form-check-input" id="with_arrears" name="with_arrears" value="1" @checked(old('with_arrears', '1') === '1')><label class="form-check-label" for="with_arrears">Include Previous Balance in the Challan</label></div>
                            <div class="form-text">Amounts already on another unpaid challan are not repeated.</div>
                        </div>
                    </div>
                </div>
                <div class="card-footer text-end"><button type="submit" class="btn btn-primary" id="apply" disabled>Apply to Selected</button></div>
            </form>
        </div>
    </div>

    <x-directory-table title="Students" description="Selecting all skips students who may already be charged by hand for this semester." :records="$rows" record-label="student">
        <thead><tr><th scope="col"><input type="checkbox" class="form-check-input" id="select-all" aria-label="Select All Students"></th><th scope="col">Student</th><th scope="col">Section</th><th scope="col">Semester Bill</th><th scope="col">Challan</th><th scope="col" class="text-end">Balance</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($rows as $row)
            <tr>
                <td><input type="checkbox" class="form-check-input" form="billing" name="students[{{ $row->id }}]" value="{{ $row->semester_id }}" data-state="{{ $row->bill ? ($row->bill->needsChallan() ? 'billed' : 'done') : 'new' }}" @if (! $row->bill && $row->charged > 0) data-manual @endif aria-label="Select {{ $row->name }}"></td>
                <td><span class="fw-bold">{{ $row->name }}</span><span class="d-block small text-muted">{{ $row->roll ?: '—' }}</span></td>
                <td>{{ $row->section ?? '—' }}</td>
                <td>
                    @if ($row->bill)<x-status-badge :active="true" label="Billed" /><span class="d-block small text-muted mt-1">{{ format_currency($row->bill->amount) }}</span>
                    @else<x-status-badge label="Not Billed" />@if ($row->charged > 0)<span class="d-block small text-danger mt-1">{{ format_currency($row->charged) }} charged by hand; check before billing</span>@endif @endif
                </td>
                <td>@if ($row->bill?->challan){{ $row->bill->challan->challan_no }}<span class="d-block mt-1">@include('financeaccounting::challans.partials.status', ['status' => $row->bill->challan->status])</span>@else—@endif</td>
                <td class="text-end">{{ format_currency($row->balance) }}@if ($row->arrears)<span class="d-block small text-danger">{{ format_currency($row->arrears) }} overdue</span>@endif</td>
                <td class="text-end">
                    <div class="action-group">
                        @if (auth()->user()->canAccessRoute('finance.ledgers.show'))<a href="{{ route('finance.ledgers.show', $row->id) }}" class="action-btn" title="View Ledger" aria-label="View Ledger"><i class="ti ti-eye" aria-hidden="true"></i></a>@endif
                        @if ($row->bill?->challan && auth()->user()->canAccessRoute('challans.print'))<a href="{{ route('challans.print', $row->bill->challan) }}" target="_blank" rel="noopener" class="action-btn" title="Print Challan" aria-label="Print Challan"><i class="ti ti-printer" aria-hidden="true"></i></a>@endif
                        @if ($row->bill && $row->bill->challan?->status !== 'paid')<a href="{{ route('finance.semester-billing.reversal', $row->bill) }}" class="action-btn action-danger" title="Reverse Bill" aria-label="Reverse Bill"><i class="ti ti-arrow-back-up" aria-hidden="true"></i></a>@endif
                    </div>
                </td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Active Students in This Semester" icon="ti-users-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

@push('scripts')
<script>
(() => {
    const action = document.getElementById('action');
    const all = document.getElementById('select-all');
    const boxes = [...document.querySelectorAll('[data-state]')];
    const usable = () => boxes.filter(box => !box.disabled);
    const refresh = () => {
        const selected = usable().filter(box => box.checked).length;
        document.getElementById('selected-count').textContent = `${selected} Selected`;
        document.getElementById('apply').disabled = selected === 0;
        all.checked = selected > 0 && selected === usable().length;
        all.indeterminate = selected > 0 && selected < usable().length;
    };
    const change = () => {
        document.querySelectorAll('[data-actions]').forEach(field => {
            field.hidden = !field.dataset.actions.split(' ').includes(action.value);
            field.querySelectorAll('input').forEach(input => { input.disabled = field.hidden; });
        });
        boxes.forEach(box => {
            box.disabled = box.dataset.state !== (action.value === 'challan' ? 'billed' : 'new');
            if (box.disabled) box.checked = false;
        });
        refresh();
    };
    all.addEventListener('change', () => { usable().forEach(box => { box.checked = all.checked && !('manual' in box.dataset); }); refresh(); });
    boxes.forEach(box => box.addEventListener('change', refresh));
    action.addEventListener('change', change);
    change();
})();
</script>
@endpush

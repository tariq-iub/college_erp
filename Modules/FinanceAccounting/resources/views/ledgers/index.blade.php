@extends('layouts.app')
@section('title', 'Student Ledgers')
@section('page-title', 'Student Ledgers')
@section('content')
<div class="content">
    <x-page-header title="Student Ledgers" subtitle="Review student receivables and recorded journal activity." />
    @include('partials.alerts')
    <div class="card filter-card mb-4">
        <div class="card-header">
            <h2 class="fs-17 mb-1">Filters</h2>
            <p class="text-secondary small mb-0">Narrow the ledger list by student, program, session, or balance.</p>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('finance.ledgers.index') }}" class="row g-3 align-items-end">
                <div class="col-md-6 col-xl-3"><label for="search" class="form-label">Search</label><input id="search" name="search" type="text" class="form-control" value="{{ request('search') }}" placeholder="Student Name, CNIC, or College Roll Number"></div>
                <div class="col-md-6 col-xl-3"><label for="program_id" class="form-label">Program</label><select id="program_id" name="program_id" class="form-select erp-select2"><option value="">All Programs</option>@foreach($programs as $program)<option value="{{ $program->id }}" @selected((string) request('program_id') === (string) $program->id)>{{ $program->title }}</option>@endforeach</select></div>
                <div class="col-md-6 col-xl-3"><label for="session_id" class="form-label">Academic Session</label><select id="session_id" name="session_id" class="form-select erp-select2"><option value="">All Sessions</option>@foreach($sessions as $session)<option value="{{ $session->id }}" @selected((string) request('session_id') === (string) $session->id)>{{ $session->name }}</option>@endforeach</select></div>
                <div class="col-md-6 col-xl-3"><label for="balance_status" class="form-label">Balance Status</label><select id="balance_status" name="balance_status" class="form-select erp-select2"><option value="">All Balances</option><option value="pending" @selected(request('balance_status') === 'pending')>Pending</option><option value="cleared" @selected(request('balance_status') === 'cleared')>Cleared</option></select></div>
                <div class="col-12 col-xl-4 ms-xl-auto d-flex flex-wrap justify-content-xl-end gap-2 filter-actions"><a href="{{ route('finance.ledgers.index') }}" class="btn btn-outline-secondary">Clear Filters</a><button type="submit" class="btn btn-primary"><i class="ti ti-filter me-2" aria-hidden="true"></i>Apply Filters</button></div>
            </form>
        </div>
    </div>
    <x-directory-table title="Student Ledger Directory" description="Balances include journal entries posted to Student Ledgers. Existing fee packages and payments are not automatically imported." description-class="text-info small" :records="$registrations" record-label="registration" count-position="header-right">
        <thead><tr><th scope="col">Student</th><th scope="col">Roll No. / Registration</th><th scope="col">Program</th><th scope="col" class="text-end">Total Billed</th><th scope="col" class="text-end">Total Paid / Discount</th><th scope="col">Net Balance</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@forelse($registrations as $registration)
            @php($debit = (int) ($registration->ledgerAccount?->total_debit ?? 0))
            @php($credit = (int) ($registration->ledgerAccount?->total_credit ?? 0))
            @php($balance = $debit - $credit)
            <tr><td><div class="d-flex align-items-center gap-2">@if($registration->student?->getFirstMediaUrl())<img src="{{ $registration->student->getFirstMediaUrl() }}" alt="" class="rounded" style="width:40px;height:40px;object-fit:cover;">@else<span class="bg-light rounded d-inline-flex align-items-center justify-content-center text-secondary" style="width:40px;height:40px;"><i class="ti ti-user" aria-hidden="true"></i></span>@endif<div><div class="text-uppercase fw-bold">{{ trim(($registration->student?->first_name ?? '').' '.($registration->student?->last_name ?? '')) ?: '—' }}</div><div class="small text-muted">{{ $registration->student?->cnic ?: '—' }}</div></div></div></td>
            <td><div class="fw-bold">{{ $registration->college_roll_number ?: '—' }}</div>@if($registration->registration_no)<div class="small text-muted">Reg: {{ $registration->registration_no }}</div>@endif @if($registration->roll_no)<div class="small text-muted">Uni Roll: {{ $registration->roll_no }}</div>@endif</td><td><div class="fw-bold">{{ $registration->sessionProgram?->program?->title ?: '—' }}</div><div class="text-muted">{{ $registration->sessionProgram?->academicSession?->name ?: '—' }}</div></td><td class="text-end">{{ format_currency($debit) }}</td><td class="text-end">{{ format_currency($credit) }}</td><td><x-status-badge :active="$balance === 0 ? true : false" :label="$balance === 0 ? 'Cleared' : ($balance < 0 ? 'Credit: '.format_currency(abs($balance)) : 'Pending: '.format_currency($balance))" /></td><td><div class="action-group"><a class="action-btn" href="{{ route('finance.ledgers.show', $registration) }}" title="View Ledger" aria-label="View Ledger"><i class="ti ti-file-text" aria-hidden="true"></i></a></div></td></tr>
        @empty<x-directory-empty columns="7" title="No Registrations Found" icon="ti-users-off" />@endforelse</tbody>
    </x-directory-table>
</div>
@endsection

@push('css')
<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">
@endpush
@push('js')
<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script>
<script>document.addEventListener('DOMContentLoaded', () => $('select.erp-select2').select2({width: '100%', selectionCssClass: 'form-select erp-select2-selection', dropdownCssClass: 'erp-select2-dropdown'}));</script>
@endpush

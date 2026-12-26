@extends('layouts.app')
@section('title', 'Reverse Semester Bill')
@section('page-title', 'Semester Billing')

@section('content')
<div class="content">
    <x-page-header title="Reverse Semester Bill" :subtitle="$student?->name" />
    @include('partials.alerts')
    <form method="POST" action="{{ route('finance.semester-billing.reverse', $bill) }}" class="card">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Semester {{ $bill->semester_number }} Bill of {{ format_currency($bill->amount) }}</h2></div>
        <div class="card-body">
            <p>The full amount will be credited back to the student's ledger.@if ($bill->challan?->status === 'unpaid') Challan {{ $bill->challan->challan_no }} will be cancelled.@endif The original charges stay on the statement, and the semester can then be billed again.</p>
            <label class="form-label" for="reason">Reason <span class="text-danger">*</span></label>
            <textarea id="reason" name="reason" rows="2" maxlength="255" class="form-control @error('reason') is-invalid @enderror" required>{{ old('reason') }}</textarea>
            @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
        <div class="card-footer d-flex justify-content-between"><a href="{{ route('finance.semester-billing.show', [$bill->registration->session_program_id, $bill->semester_number]) }}" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-danger">Reverse Bill</button></div>
    </form>
</div>
@endsection

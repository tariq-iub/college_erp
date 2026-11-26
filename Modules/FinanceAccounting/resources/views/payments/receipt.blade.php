{{-- Modules/FinanceAccounting/resources/views/payments/receipt.blade.php --}}
@extends('layouts.app')

@section('title', 'Receipt ' . $payment->receipt_no)

@section('content')
    <div class="container py-4">
        <div class="d-flex justify-content-between align-items-center mb-3 d-print-none">
            <a href="{{ route('enrollments.show', $payment->program_enrollment_id) }}" class="btn btn-outline-secondary">Back to Student Ledger</a>
            <button onclick="window.print()" class="btn btn-primary">Print Receipt</button>
        </div>

        <div class="card shadow-sm">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between border-bottom pb-3 mb-3">
                    <div>
                        <h4 class="mb-0">OFFICIAL FEE RECEIPT</h4>
                        <small class="text-muted">Receipt No: <strong>{{ $payment->receipt_no }}</strong></small>
                    </div>
                    <div class="text-end">
                        <div>Date: <strong>{{ $payment->payment_date->format('d M, Y') }}</strong></div>
                        <div>Challan: <strong>{{ $payment->challan?->challan_no }}</strong></div>
                    </div>
                </div>

                <div class="row mb-4">
                    <div class="col-6">
                        <div><strong>Student:</strong> {{ $payment->enrollment?->student?->first_name.' '.$payment->enrollment?->student?->last_name }}</div>
                        <div><strong>Registration No:</strong> {{ $payment->enrollment?->registration_no }}</div>
                        <div><strong>Roll No:</strong> {{ $payment->enrollment?->roll_no }}</div>
                    </div>
                    <div class="col-6 text-end">
                        <div><strong>Program:</strong> {{ $payment->enrollment?->sessionProgram?->program?->title }}</div>
                        <div><strong>Session:</strong> {{ $payment->enrollment?->sessionProgram?->academicSession?->name }}</div>
                        <div><strong>Method:</strong> {{ strtoupper($payment->payment_method) }} {{ $payment->reference_no ? '(' . $payment->reference_no . ')' : '' }}</div>
                    </div>
                </div>

                <table class="table table-bordered">
                    <thead class="table-light">
                    <tr><th>Description</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td>Payment received against Challan #{{ $payment->challan?->challan_no }}</td>
                        <td class="text-end fw-bold">{{ number_format($payment->amount, 2) }}</td>
                    </tr>
                    </tbody>
                </table>

                <div class="d-flex justify-content-between mt-4 pt-3 border-top small text-muted">
                    <span>Received By: {{ $payment->receiver?->name ?? 'System' }}</span>
                    <span>Authorized Signature & Stamp</span>
                </div>
            </div>
        </div>
    </div>
@endsection
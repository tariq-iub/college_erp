@extends('layouts.app')

@section('title', 'Fee Payments')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Fee Payments & Receipts</h4>
                <small class="text-muted">Track collected student fees and print official receipts</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Challans</a>
                <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Collect Payment</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <form method="GET" action="{{ route('payments.index') }}" class="row g-2">
                    <div class="col-md-5">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search Receipt No, Challan No, Roll No, or Student...">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Search</button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Receipt No</th>
                        <th>Challan No</th>
                        <th>Student / Roll No</th>
                        <th>Date</th>
                        <th>Method</th>
                        <th class="text-end">Amount Paid</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td class="fw-semibold">{{ $payment->receipt_no }}</td>
                            <td>{{ $payment->challan?->challan_no }}</td>
                            <td>
                                <div>{{ $payment->enrollment?->student?->name }}</div>
                                <small class="text-muted">{{ $payment->enrollment?->roll_no }}</small>
                            </td>
                            <td>{{ $payment->payment_date->format('d M, Y') }}</td>
                            <td class="text-capitalize">{{ $payment->payment_method }}</td>
                            <td class="text-end fw-semibold text-success">{{ number_format($payment->amount, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('payments.receipt', $payment) }}" target="_blank" class="btn btn-sm btn-outline-primary">Receipt</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-4 text-muted">No payments recorded yet.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($payments->hasPages())
                <div class="card-footer bg-white">{{ $payments->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
@endsection
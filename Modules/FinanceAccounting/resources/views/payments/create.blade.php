{{-- Modules/FinanceAccounting/resources/views/payments/create.blade.php --}}
@extends('layouts.app')

@section('title', 'Record Fee Payment')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Collect Fee Payment</h4>
                <small class="text-muted">Post payment against an unpaid or partially paid challan</small>
            </div>
            <a href="{{ route('payments.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-body">
                <form action="{{ route('payments.store') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label">Select Unpaid Challan <span class="text-danger">*</span></label>
                            <select name="fee_challan_id" class="form-select" required>
                                <option value="">-- Choose Challan --</option>
                                @foreach ($unpaidChallans as $ch)
                                    <option value="{{ $ch->id }}" @selected(old('fee_challan_id', $selectedChallan?->id) == $ch->id)>
                                        {{ $ch->challan_no }} — {{ $ch->enrollment?->student?->name }} ({{ $ch->enrollment?->roll_no }}) | Balance: {{ number_format($ch->balance, 2) }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Payment Date <span class="text-danger">*</span></label>
                            <input type="date" name="payment_date" value="{{ old('payment_date', now()->format('Y-m-d')) }}" class="form-control" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label">Amount Paid <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" min="1" name="amount" value="{{ old('amount', $selectedChallan?->balance) }}" class="form-control" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Payment Method <span class="text-danger">*</span></label>
                            <select name="payment_method" class="form-select" required>
                                <option value="bank" @selected(old('payment_method') === 'bank')>Bank Deposit</option>
                                <option value="cash" @selected(old('payment_method') === 'cash')>Cash</option>
                                <option value="online" @selected(old('payment_method') === 'online')>Online Transfer</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Bank Name</label>
                            <input type="text" name="bank_name" value="{{ old('bank_name') }}" class="form-control" placeholder="e.g., HBL / Bank Alfalah">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label">Transaction / Deposit Slip No</label>
                            <input type="text" name="reference_no" value="{{ old('reference_no') }}" class="form-control">
                        </div>

                        <div class="col-12">
                            <label class="form-label">Remarks</label>
                            <input type="text" name="remarks" value="{{ old('remarks') }}" class="form-control">
                        </div>
                    </div>

                    <div class="mt-4">
                        <button type="submit" class="btn btn-success">Confirm Payment & Issue Receipt</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
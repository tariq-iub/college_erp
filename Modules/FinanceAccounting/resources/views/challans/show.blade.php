{{-- Modules/FinanceAccounting/resources/views/challans/show.blade.php --}}
@extends('layouts.app')

@section('title', 'Challan ' . $challan->challan_no)

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Challan #{{ $challan->challan_no }}</h4>
                <small class="text-muted">{{ $challan->enrollment?->student?->name }} ({{ $challan->enrollment?->roll_no }})</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('challans.print', $challan) }}" target="_blank" class="btn btn-outline-primary">Print 3-Copy Voucher</a>
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-3"><small class="text-muted d-block">Issue Date</small><strong>{{ $challan->issue_date->format(setting('date_format', 'd-m-Y')) }}</strong></div>
                    <div class="col-md-3"><small class="text-muted d-block">Due Date</small><strong>{{ $challan->due_date->format(setting('date_format', 'd-m-Y')) }}</strong></div>
                    <div class="col-md-3"><small class="text-muted d-block">Total Amount</small><strong>{{ format_currency($challan->total_amount) }}</strong></div>
                    <div class="col-md-3"><small class="text-muted d-block">Remaining Balance</small><strong class="text-danger">{{ format_currency($challan->balance) }}</strong></div>
                </div>

                @if ($challan->deposited_on)
                    <div class="row mb-3">
                        <div class="col-md-3"><small class="text-muted d-block">Deposit Date</small><strong>{{ format_date($challan->deposited_on) }}</strong></div>
                        <div class="col-md-3"><small class="text-muted d-block">Bank</small><strong>{{ $challan->bank?->bank_name ?? '—' }}</strong></div>
                        <div class="col-md-3"><small class="text-muted d-block">Deposit Slip Number</small><strong>{{ $challan->deposit_slip_no ?: '—' }}</strong></div>
                        @if ($challan->fine_waiver_reason)<div class="col-md-3"><small class="text-muted d-block">Late Fine Waived</small><strong>{{ $challan->fine_waiver_reason }}</strong></div>@endif
                    </div>
                @endif

                <table class="table table-bordered">
                    <thead class="table-light">
                    <tr><th>Description</th><th class="text-end">Amount</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($challan->items as $item)
                        <tr><td>{{ $item->description }}</td><td class="text-end">{{ format_currency($item->amount) }}</td></tr>
                    @endforeach
                    @if ($challan->fine_amount > 0)
                        <tr><td>Late / Additional Fine</td><td class="text-end">{{ format_currency($challan->fine_amount) }}</td></tr>
                    @endif
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

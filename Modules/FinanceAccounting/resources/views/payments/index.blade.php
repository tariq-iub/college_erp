@extends('layouts.app')

@section('title', 'Fee Payments')

@section('content')
    <div class="container-fluid py-4">
        <x-page-header title="Fee Payments &amp; Receipts" subtitle="Track collected student fees and print official receipts." :show-deleted="true">
            <x-slot:actions><div class="d-flex flex-wrap gap-2">
                <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Challans</a>
                <a href="{{ route('payments.create') }}" class="btn btn-primary">+ Collect Payment</a>
            </div></x-slot:actions>
        </x-page-header>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <x-directory-table title="Payment Directory" :records="$payments" record-label="payment">
            <x-slot:tools>
                <form method="GET" action="{{ route('payments.index') }}" class="row g-2">
                    @if(request()->boolean('show_deleted'))<input type="hidden" name="show_deleted" value="1">@endif
                    <div class="col-md-5">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search Receipt No, Challan No, Roll No, or Student...">
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary"><i class="ti ti-search me-1" aria-hidden="true"></i>Search</button>
                        @if (request()->filled('search'))<a href="{{ route('payments.index', request()->boolean('show_deleted') ? ['show_deleted' => 1] : []) }}" class="btn btn-sm btn-link">Clear Search</a>@endif
                    </div>
                </form>
            </x-slot:tools>
                    <thead class="table-light">
                    <tr>
                        <th scope="col">Receipt No</th><th scope="col">Challan No</th><th scope="col">Student / Roll No</th><th scope="col">Date</th><th scope="col">Method</th><th scope="col" class="text-end">Amount Paid</th><th scope="col" class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($payments as $payment)
                        <tr @class(['table-light' => $payment->trashed()])>
                            <td class="fw-semibold">{{ $payment->receipt_no }} @if($payment->trashed())<x-status-badge label="Deleted" />@endif</td>
                            <td>{{ $payment->challan?->challan_no }}</td>
                            <td>
                                <div>{{ trim(($payment->enrollment?->student?->first_name ?? '') . ' ' . ($payment->enrollment?->student?->last_name ?? '')) ?: '—' }}</div>
                                <small class="text-muted">{{ $payment->enrollment?->roll_no }}</small>
                            </td>
                            <td>{{ $payment->payment_date->format('d M, Y') }}</td>
                            <td class="text-capitalize">{{ $payment->payment_method }}</td>
                            <td class="text-end fw-semibold text-success">{{ number_format($payment->amount, 2) }}</td>
                            <td class="text-end">
                                @unless($payment->trashed())<div class="action-group"><a href="{{ route('payments.receipt', $payment) }}" target="_blank" rel="noopener" class="action-btn" title="View Receipt" aria-label="View Receipt"><i class="ti ti-receipt" aria-hidden="true"></i></a></div>@endunless
                            </td>
                        </tr>
                    @empty
                        <x-directory-empty columns="7" title="No Payments Found" icon="ti-receipt">Adjust the search to see more payments.</x-directory-empty>
                    @endforelse
                    </tbody>
        </x-directory-table>
    </div>
@endsection

@extends('layouts.app')

@section('title', 'Student Fee Ledger — ' . $enrollment->student?->name)

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">{{ $enrollment->student?->name }}</h4>
                <small class="text-muted">
                    Reg No: <strong>{{ $enrollment->registration_no }}</strong> |
                    Roll No: <strong>{{ $enrollment->roll_no }}</strong> |
                    {{ $enrollment->sessionProgram?->program?->title }} ({{ $enrollment->sessionProgram?->academicSession?->name }})
                </small>
            </div>
            <div class="d-flex gap-2">
                @if ($enrollment->feePackage)
                    <a href="{{ route('installments.index', $enrollment->feePackage) }}" class="btn btn-outline-primary">
                        Manage Installments
                    </a>
                    <a href="{{ route('challans.create', ['enrollment_id' => $enrollment->id]) }}" class="btn btn-primary">
                        Generate Challan
                    </a>
                @endif
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Back</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger alert-dismissible fade show">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
        @endif

        {{-- Summary Cards --}}
        @php $pkg = $enrollment->feePackage; @endphp
        <div class="row g-3 mb-4">
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Gross Fee</small>
                        <h5 class="mb-0">{{ number_format($pkg?->gross_amount ?? 0, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Discount / Waiver</small>
                        <h5 class="mb-0 text-info">{{ number_format($pkg?->discount_amount ?? 0, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Total Paid</small>
                        <h5 class="mb-0 text-success">{{ number_format($pkg?->paid_amount ?? 0, 2) }}</h5>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <small class="text-muted">Remaining Balance</small>
                        <h5 class="mb-0 text-danger">{{ number_format($pkg?->balance ?? 0, 2) }}</h5>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-4">
            {{-- Fee Package Heads --}}
            <div class="col-lg-5">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white fw-semibold">Assigned Fee Package Heads</div>
                    <div class="card-body p-0">
                        <table class="table table-sm mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Fee Head</th>
                                <th class="text-end">Fee</th>
                                <th class="text-end">Disc.</th>
                                <th class="text-end">Net</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach ($pkg?->items ?? [] as $item)
                                <tr>
                                    <td>{{ $item->feeHead?->title }}</td>
                                    <td class="text-end">{{ number_format($item->amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($item->discount, 2) }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($item->net_amount, 2) }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Installments Schedule --}}
            <div class="col-lg-7">
                <div class="card shadow-sm mb-4">
                    <div class="card-header bg-white d-flex justify-content-between align-items-center">
                        <span class="fw-semibold">Installment Schedule</span>
                        @if ($pkg)
                            <a href="{{ route('installments.index', $pkg) }}" class="btn btn-sm btn-outline-primary">Configure Plan</a>
                        @endif
                    </div>
                    <div class="card-body p-0">
                        <table class="table table-sm align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Due Date</th>
                                <th class="text-end">Amount</th>
                                <th class="text-end">Paid</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($pkg?->installments ?? [] as $inst)
                                <tr>
                                    <td>{{ $inst->installment_no }}</td>
                                    <td>{{ $inst->title }}</td>
                                    <td>{{ $inst->due_date->format('d M, Y') }}</td>
                                    <td class="text-end">{{ number_format($inst->amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($inst->paid_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $inst->status === 'paid' ? 'success' : ($inst->status === 'partial' ? 'warning' : 'secondary') }}">
                                            {{ ucfirst(str_replace('_', ' ', $inst->status)) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-3 text-muted">
                                        No installments created yet. Click <strong>Configure Plan</strong> to split fees.
                                    </td>
                                </tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            {{-- Challans & Payments --}}
            <div class="col-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Generated Challans</div>
                    <div class="card-body p-0">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                            <tr>
                                <th>Challan No</th>
                                <th>Issue Date</th>
                                <th>Due Date</th>
                                <th class="text-end">Total</th>
                                <th class="text-end">Paid</th>
                                <th>Status</th>
                                <th class="text-end">Actions</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($enrollment->challans as $challan)
                                <tr>
                                    <td class="fw-semibold">{{ $challan->challan_no }}</td>
                                    <td>{{ $challan->issue_date->format('d M, Y') }}</td>
                                    <td>{{ $challan->due_date->format('d M, Y') }}</td>
                                    <td class="text-end">{{ number_format($challan->total_amount, 2) }}</td>
                                    <td class="text-end">{{ number_format($challan->paid_amount, 2) }}</td>
                                    <td>
                                        <span class="badge bg-{{ $challan->status === 'paid' ? 'success' : ($challan->status === 'partial' ? 'warning' : 'danger') }}">
                                            {{ ucfirst($challan->status) }}
                                        </span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('challans.print', $challan) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Print</a>
                                        @if ($challan->status !== 'paid')
                                            <a href="{{ route('payments.create', ['challan_id' => $challan->id]) }}" class="btn btn-sm btn-success">Collect Fee</a>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="7" class="text-center py-3 text-muted">No challans generated yet.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
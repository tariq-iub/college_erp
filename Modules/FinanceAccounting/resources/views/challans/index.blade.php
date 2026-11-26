@extends('layouts.app')

@section('title', 'Fee Challans')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Fee Challans</h4>
                <small class="text-muted">View, print, and collect student fee vouchers</small>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Enrollments</a>
                <a href="{{ route('challans.create') }}" class="btn btn-primary">+ Generate Challan</a>
            </div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card shadow-sm">
            <div class="card-header bg-white py-3">
                <form method="GET" action="{{ route('challans.index') }}" class="row g-2">
                    <div class="col-md-4">
                        <input type="text" name="search" value="{{ request('search') }}" class="form-control form-control-sm" placeholder="Search Challan No, Roll No, or Student...">
                    </div>
                    <div class="col-md-3">
                        <select name="status" class="form-select form-select-sm">
                            <option value="">All Statuses</option>
                            <option value="unpaid" @selected(request('status') === 'unpaid')>Unpaid</option>
                            <option value="partial" @selected(request('status') === 'partial')>Partial</option>
                            <option value="paid" @selected(request('status') === 'paid')>Paid</option>
                        </select>
                    </div>
                    <div class="col-auto">
                        <button type="submit" class="btn btn-sm btn-outline-secondary">Filter</button>
                    </div>
                </form>
            </div>
            <div class="card-body p-0">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                    <tr>
                        <th>Challan No</th>
                        <th>Student / Roll No</th>
                        <th>Program</th>
                        <th>Due Date</th>
                        <th class="text-end">Total</th>
                        <th class="text-end">Balance</th>
                        <th>Status</th>
                        <th class="text-end">Actions</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse ($challans as $challan)
                        <tr>
                            <td class="fw-semibold">{{ $challan->challan_no }}</td>
                            <td>
                                <div>{{ $challan->enrollment?->student?->name }}</div>
                                <small class="text-muted">{{ $challan->enrollment?->roll_no }}</small>
                            </td>
                            <td>{{ $challan->enrollment?->sessionProgram?->program?->title }}</td>
                            <td>{{ $challan->due_date->format('d M, Y') }}</td>
                            <td class="text-end">{{ number_format($challan->total_amount, 2) }}</td>
                            <td class="text-end fw-semibold text-danger">{{ number_format($challan->balance, 2) }}</td>
                            <td>
                                <span class="badge bg-{{ $challan->status === 'paid' ? 'success' : ($challan->status === 'partial' ? 'warning' : 'danger') }}">
                                    {{ ucfirst($challan->status) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('challans.show', $challan) }}" class="btn btn-sm btn-outline-info">View</a>
                                <a href="{{ route('challans.print', $challan) }}" target="_blank" class="btn btn-sm btn-outline-secondary">Print</a>
                                @if ($challan->status !== 'paid')
                                    <a href="{{ route('payments.create', ['challan_id' => $challan->id]) }}" class="btn btn-sm btn-success">Pay</a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="text-center py-4 text-muted">No challans found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            @if ($challans->hasPages())
                <div class="card-footer bg-white">{{ $challans->withQueryString()->links() }}</div>
            @endif
        </div>
    </div>
@endsection
@extends('layouts.app')

@section('title', 'Generate Fee Challan')

@section('content')
    <div class="container-fluid py-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <div>
                <h4 class="mb-0">Generate Fee Challan</h4>
                <small class="text-muted">Select student enrollment and pending installments to issue a bank voucher</small>
            </div>
            <a href="{{ route('challans.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <div class="card shadow-sm mb-4">
            <div class="card-body">
                <form method="GET" action="{{ route('challans.create') }}" class="row g-2 align-items-end">
                    <div class="col-md-8">
                        <label class="form-label">Select Enrolled Student</label>
                        <select name="enrollment_id" class="form-select" onchange="this.form.submit()">
                            <option value="">-- Choose Student Enrollment --</option>
                            @foreach ($enrollments as $enr)
                                <option value="{{ $enr->id }}" @selected($selectedEnrollment?->id == $enr->id)>
                                    {{ $enr->roll_no }} — {{ $enr->student?->name }} ({{ $enr->sessionProgram?->program?->title }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>
            </div>
        </div>

        @if ($selectedEnrollment)
            <form action="{{ route('challans.store') }}" method="POST">
                @csrf
                <input type="hidden" name="program_enrollment_id" value="{{ $selectedEnrollment->id }}">

                <div class="card shadow-sm">
                    <div class="card-header bg-white fw-semibold">Select Installments & Voucher Dates</div>
                    <div class="card-body">
                        <div class="row g-3 mb-4">
                            <div class="col-md-4">
                                <label class="form-label">Issue Date <span class="text-danger">*</span></label>
                                <input type="date" name="issue_date" value="{{ now()->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Due Date <span class="text-danger">*</span></label>
                                <input type="date" name="due_date" value="{{ now()->addDays(15)->format('Y-m-d') }}" class="form-control" required>
                            </div>
                            <div class="col-md-4">
                                <label class="form-label">Late / Additional Fine</label>
                                <input type="number" step="0.01" min="0" name="fine_amount" value="0.00" class="form-control">
                            </div>
                        </div>

                        <table class="table table-bordered align-middle">
                            <thead class="table-light">
                            <tr>
                                <th style="width: 50px;">Select</th>
                                <th>Installment</th>
                                <th>Due Date</th>
                                <th class="text-end">Balance Due</th>
                                <th>Status</th>
                            </tr>
                            </thead>
                            <tbody>
                            @forelse ($selectedEnrollment->feePackage?->installments ?? [] as $inst)
                                <tr>
                                    <td class="text-center">
                                        @if (in_array($inst->status, ['pending', 'partial']))
                                            <input type="checkbox" name="installment_ids[]" value="{{ $inst->id }}" class="form-check-input" checked>
                                        @else
                                            —
                                        @endif
                                    </td>
                                    <td>{{ $inst->title }}</td>
                                    <td>{{ $inst->due_date->format('d M, Y') }}</td>
                                    <td class="text-end fw-semibold">{{ number_format($inst->balance, 2) }}</td>
                                    <td><span class="badge bg-secondary">{{ ucfirst(str_replace('_', ' ', $inst->status)) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-muted">No installments found. Configure installments first.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer bg-white">
                        <button type="submit" class="btn btn-primary">Generate Challan</button>
                    </div>
                </div>
            </form>
        @endif
    </div>
@endsection
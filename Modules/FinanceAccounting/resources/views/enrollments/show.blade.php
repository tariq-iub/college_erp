@extends('layouts.app')

@php
    $student = $enrollment->student;
    $studentName = trim(($student?->first_name ?? '') . ' ' . ($student?->last_name ?? '')) ?: 'Student';
    $pkg = $enrollment->feePackage;
    $offering = $enrollment->sessionProgram;
@endphp

@section('title', 'Student Fee Ledger — ' . $studentName)
@section('page-title', 'Student Fee Ledger')

@section('content')
<div class="content">
    <x-page-header title="Student Fee Ledger" :subtitle="$studentName">
        <x-slot:actions>
            <div class="d-flex flex-wrap gap-2">
                @if ($pkg)
                    <a href="{{ route('installments.index', $pkg) }}" class="btn btn-outline-primary"><i class="ti ti-calendar-event me-1" aria-hidden="true"></i>Manage Installments</a>
                    <a href="{{ route('challans.create', ['enrollment_id' => $enrollment->id]) }}" class="btn btn-primary"><i class="ti ti-file-plus me-1" aria-hidden="true"></i>Generate Challan</a>
                @endif
                <a href="{{ route('enrollments.index') }}" class="btn btn-outline-secondary">Back to Enrollments</a>
            </div>
        </x-slot:actions>
    </x-page-header>

    @include('partials.alerts')

    <section class="card" aria-labelledby="enrollment-details-title">
        <div class="card-header d-flex flex-wrap align-items-center justify-content-between gap-2">
            <h2 id="enrollment-details-title" class="fs-17 mb-0">Enrollment Details</h2>
            <x-status-badge :active="$enrollment->status === 'active' ? true : null" :label="\Illuminate\Support\Str::headline($enrollment->status)" />
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Student</div><div class="fw-semibold text-gray-9">{{ $studentName }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Registration No</div><div class="fw-semibold text-gray-9">{{ $enrollment->registration_no }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Roll No</div><div class="fw-semibold text-gray-9">{{ $enrollment->roll_no }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Enrollment Date</div><div class="fw-semibold text-gray-9">{{ $enrollment->enrollment_date?->format('d M Y') ?? '—' }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Program</div><div class="fw-semibold text-gray-9">{{ $offering?->program?->title ?? '—' }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Academic Session</div><div class="fw-semibold text-gray-9">{{ $offering?->academicSession?->name ?? '—' }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">University</div><div class="fw-semibold text-gray-9">{{ $offering?->university?->name ?? '—' }}</div></div>
                <div class="col-sm-6 col-xl-3"><div class="text-secondary small">Fee Template</div><div class="fw-semibold text-gray-9">{{ $pkg?->feeTemplate?->title ?? '—' }}</div></div>
                @if ($enrollment->remarks)<div class="col-12"><div class="text-secondary small">Remarks</div><div>{{ $enrollment->remarks }}</div></div>@endif
            </div>
        </div>
    </section>

    @if ($pkg)
        <div class="row g-3 mb-4">
            @foreach ([['Gross Fee', $pkg->gross_amount, 'ti-receipt', 'text-primary'], ['Discount / Waiver', $pkg->discount_amount, 'ti-discount-2', 'text-info'], ['Net Fee', $pkg->net_amount, 'ti-calculator', 'text-primary'], ['Total Paid', $pkg->paid_amount, 'ti-circle-check', 'text-success'], ['Remaining Balance', $pkg->balance, 'ti-wallet', 'text-danger']] as [$label, $amount, $icon, $color])
                <div class="col-sm-6 col-xl">
                    <div class="card h-100 mb-0">
                        <div class="card-body">
                            <div class="d-flex align-items-center justify-content-between gap-2 mb-2"><span class="text-secondary small">{{ $label }}</span><i class="ti {{ $icon }} fs-20 {{ $color }}" aria-hidden="true"></i></div>
                            <div class="fs-20 fw-bold text-gray-9">{{ number_format($amount, 2) }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="alert alert-info" role="status">No fee package has been assigned to this enrollment.</div>
    @endif

    <div class="row g-4">
        <div class="col-xl-5">
            <x-directory-table title="Assigned Fee Package Heads" description="The fees and waivers assigned to this student.">
                <thead><tr><th scope="col">Fee Head</th><th scope="col" class="text-end">Fee</th><th scope="col" class="text-end">Discount</th><th scope="col" class="text-end">Net</th></tr></thead>
                <tbody>
                    @forelse ($pkg?->items ?? [] as $item)
                        <tr><td class="fw-semibold text-gray-9">{{ $item->feeHead?->title ?? '—' }}</td><td class="text-end">{{ number_format($item->amount, 2) }}</td><td class="text-end">{{ number_format($item->discount, 2) }}</td><td class="text-end fw-semibold">{{ number_format($item->net_amount, 2) }}</td></tr>
                    @empty
                        <x-directory-empty columns="4" title="No Fee Heads Found" icon="ti-receipt">No fee heads have been assigned to this enrollment.</x-directory-empty>
                    @endforelse
                </tbody>
            </x-directory-table>
        </div>
        <div class="col-xl-7">
            <x-directory-table title="Installment Schedule" description="Track upcoming and paid installments.">
                <x-slot:tools>
                    @if ($pkg)
                        <a href="{{ route('installments.index', $pkg) }}" class="btn btn-outline-primary btn-sm">Configure Plan</a>
                    @endif
                </x-slot:tools>
                <thead><tr><th scope="col">No</th><th scope="col">Title</th><th scope="col">Due Date</th><th scope="col" class="text-end">Amount</th><th scope="col" class="text-end">Paid</th><th scope="col">Status</th></tr></thead>
                <tbody>
                    @forelse ($pkg?->installments ?? [] as $inst)
                        <tr>
                            <td>{{ $inst->installment_no }}</td><td class="fw-semibold text-gray-9">{{ $inst->title }}</td><td class="text-nowrap">{{ $inst->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="text-end">{{ number_format($inst->amount, 2) }}</td><td class="text-end">{{ number_format($inst->paid_amount, 2) }}</td>
                            <td><x-status-badge :active="$inst->status === 'paid' ? true : null" :label="\Illuminate\Support\Str::headline($inst->status)" /></td>
                        </tr>
                    @empty
                        <x-directory-empty columns="6" title="No Installments Found" icon="ti-calendar-off">{{ $pkg ? 'Configure a plan to schedule installments.' : 'An assigned fee package is required to schedule installments.' }}</x-directory-empty>
                    @endforelse
                </tbody>
            </x-directory-table>
        </div>
        <div class="col-12">
            <x-directory-table title="Generated Challans" description="Review challans and collect outstanding fees.">
                <thead><tr><th scope="col">Challan No</th><th scope="col">Issue Date</th><th scope="col">Due Date</th><th scope="col" class="text-end">Total</th><th scope="col" class="text-end">Paid</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
                <tbody>
                    @forelse ($enrollment->challans as $challan)
                        <tr>
                            <td class="fw-semibold text-gray-9">{{ $challan->challan_no }}</td><td class="text-nowrap">{{ $challan->issue_date?->format('d M Y') ?? '—' }}</td><td class="text-nowrap">{{ $challan->due_date?->format('d M Y') ?? '—' }}</td>
                            <td class="text-end">{{ number_format($challan->total_amount, 2) }}</td><td class="text-end">{{ number_format($challan->paid_amount, 2) }}</td>
                            <td><x-status-badge :active="$challan->status === 'paid' ? true : null" :label="\Illuminate\Support\Str::headline($challan->status)" /></td>
                            <td class="text-end"><div class="action-group">
                                <a href="{{ route('challans.print', $challan) }}" target="_blank" rel="noopener" class="action-btn" title="Print Challan" aria-label="Print Challan {{ $challan->challan_no }}"><i class="ti ti-printer" aria-hidden="true"></i></a>
                                @if ($challan->status !== 'paid')<a href="{{ route('payments.create', ['challan_id' => $challan->id]) }}" class="action-btn action-success" title="Collect Fee" aria-label="Collect Fee for {{ $challan->challan_no }}"><i class="ti ti-cash" aria-hidden="true"></i></a>@endif
                            </div></td>
                        </tr>
                    @empty
                        <x-directory-empty columns="7" title="No Challans Found" icon="ti-file-off">No challans have been generated for this enrollment.</x-directory-empty>
                    @endforelse
                </tbody>
            </x-directory-table>
        </div>
    </div>
</div>
@endsection

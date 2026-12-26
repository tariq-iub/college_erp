@extends('layouts.app')
@section('title', 'Leave Request')
@section('page-title', 'Leave Requests')

@section('content')
<div class="content">
    <x-page-header :title="$leave->employee->name" :subtitle="collect([$leave->employee->employee_code, $leave->employee->designation?->title, $leave->employee->department])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('leave.requests.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Leave Requests</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <section class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center gap-2"><h2 class="fs-17 mb-0">Leave Request</h2><x-status-badge :active="$leave->badge()" :label="$leave::STATUSES[$leave->status]" /></div>
        <div class="card-body"><div class="row g-3">
            @foreach (['Leave Type' => $leave->type->name.(($leave->is_paid ?? $leave->type->is_paid) ? ' (Paid)' : ' (Unpaid)'), 'Dates' => format_date($leave->starts_on).' to '.format_date($leave->ends_on), 'Days' => $leave->days, 'Reason' => $leave->reason, 'Office Note' => $leave->decision_note] as $label => $value)<div class="col-md-4"><small class="text-muted d-block">{{ $label }}</small><span class="fw-bold">{{ $value ?? '—' }}</span></div>@endforeach
        </div></div>
        @if (in_array($leave->status, ['pending', 'approved'], true))
            <div class="card-footer d-flex flex-wrap justify-content-end gap-2">
                <form method="POST" action="{{ route('leave.requests.refuse', $leave) }}" class="d-flex gap-2">@csrf<input name="note" maxlength="255" class="form-control" placeholder="Reason" aria-label="Reason" required><button type="submit" class="btn btn-outline-danger text-nowrap">{{ $leave->status === 'pending' ? 'Reject' : 'Cancel Leave' }}</button></form>
                @if ($leave->status === 'pending')<form method="POST" action="{{ route('leave.requests.approve', $leave) }}">@csrf<button type="submit" class="btn btn-primary">Approve Leave</button></form>@endif
            </div>
        @endif
    </section>
    <section class="card"><div class="card-header"><h2 class="fs-17 mb-0">Leave in {{ $leave->starts_on->year }}</h2></div><div class="card-body">@include('facultyhr::leave.balances')</div></section>
</div>
@endsection

@extends('layouts.app')
@section('title', 'My Leave')
@section('page-title', 'My Leave')

@section('content')
<div class="content">
    <x-page-header title="My Leave" subtitle="Request leave and see what is left this year." />
    @include('partials.alerts')
    @if ($employee)
        <section class="card mb-4"><div class="card-header"><h2 class="fs-17 mb-0">Leave in {{ today()->year }}</h2></div><div class="card-body">@include('facultyhr::leave.balances')</div></section>
        <form method="POST" action="{{ route('leave.my.store') }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-0">Request Leave</h2></div>
            <div class="card-body"><div class="row g-3">@include('facultyhr::leave.fields')</div></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Send Request</button></div>
        </form>
    @else
        <div class="alert alert-info">Your login is not linked to an employee record. Ask the HR office to link it.</div>
    @endif
    <x-directory-table title="My Requests" :records="$requests" record-label="request">
        <thead><tr><th scope="col">Leave Type</th><th scope="col">Dates</th><th scope="col">Days</th><th scope="col">Status</th><th scope="col">Office Note</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($requests as $leave)
            <tr><td class="fw-bold">{{ $leave->type->name }}</td><td>{{ format_date($leave->starts_on) }} to {{ format_date($leave->ends_on) }}</td><td>{{ $leave->days }}</td><td><x-status-badge :active="$leave->badge()" :label="$leave::STATUSES[$leave->status]" /></td><td>{{ $leave->decision_note ?? '—' }}</td>
                <td class="text-end">@if ($leave->status === 'pending')<form method="POST" action="{{ route('leave.my.destroy', $leave) }}" data-confirm-delete="Cancel this leave request?" data-confirm-button="Cancel Request">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Cancel Request</button></form>@endif</td></tr>
        @empty
            <x-directory-empty columns="6" title="No Leave Requests Yet" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

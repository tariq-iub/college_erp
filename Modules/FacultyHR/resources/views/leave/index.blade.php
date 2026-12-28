@extends('layouts.app')
@section('title', 'Leave Requests')
@section('page-title', 'Leave Requests')

@section('content')
<div class="content">
    <x-page-header title="Leave Requests" subtitle="Approve staff leave. Approved unpaid leave is taken off the salary when payroll is prepared." />
    @include('partials.alerts')
    <x-directory-table title="Leave Directory" :records="$requests" record-label="request" class="mb-4">
        <x-slot:tools><x-directory-search :action="route('leave.requests.index')" placeholder="Name or code"><label for="status" class="visually-hidden">Status</label><select id="status" name="status" class="form-select w-auto"><option value="">All Statuses</option>@foreach (\Modules\FacultyHR\Models\LeaveRequest::STATUSES as $value => $label)<option value="{{ $value }}" @selected(($filters['status'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Employee</th><th scope="col">Leave Type</th><th scope="col">Dates</th><th scope="col">Days</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($requests as $leave)
            <tr>
                <td><span class="fw-bold">{{ $leave->employee->name }}</span><span class="d-block small text-muted">{{ $leave->employee->employee_code }}</span></td><td>{{ $leave->type->name }}</td>
                <td class="text-nowrap">{{ format_date($leave->starts_on) }}@if (! $leave->starts_on->equalTo($leave->ends_on))<span class="d-block small text-muted">to {{ format_date($leave->ends_on) }}</span>@endif</td><td>{{ $leave->days }}</td>
                <td><x-status-badge :active="$leave->badge()" :label="$leave::STATUSES[$leave->status]" /></td>
                <td class="text-end text-nowrap">{{ format_date($leave->created_at) }}<span class="d-block small text-muted">{{ format_time($leave->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('leave.requests.show', $leave) }}" class="action-btn" title="Open Request" aria-label="Open Request"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Leave Requests Found" icon="ti-calendar-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    <form method="POST" action="{{ route('leave.requests.store') }}" class="card mb-4">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-1">Add Leave for an Employee</h2><p class="small text-muted mb-0">For staff who do not send requests themselves.</p></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="employee_id">Employee <span class="text-danger">*</span></label><select id="employee_id" name="employee_id" class="form-select @error('employee_id') is-invalid @enderror" required><option value="">Select Employee</option>@foreach ($employees as $employee)<option value="{{ $employee->id }}" @selected((int) old('employee_id') === $employee->id)>{{ $employee->name }} — {{ $employee->employee_code }}</option>@endforeach</select></div>
            @include('facultyhr::leave.fields')
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Leave Request</button></div>
    </form>
    @if ($errors->type->any())<div class="alert alert-danger">{{ $errors->type->first() }}</div>@endif
    <x-directory-table title="Leave Types" description="Leave the days empty when there is no yearly limit." :records="$types" record-label="type">
        <thead><tr><th scope="col">Name</th><th scope="col">Days per Year</th><th scope="col">Paid</th><th scope="col">Active</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ([...$types, null] as $type)
            @php($form = 'type-'.($type?->id ?? 'new'))
            <tr>
                <td><input form="{{ $form }}" name="name" maxlength="100" value="{{ $type?->name }}" class="form-control" placeholder="New Leave Type" aria-label="Name" required></td>
                <td><input form="{{ $form }}" type="number" name="days_per_year" min="1" max="366" value="{{ $type?->days_per_year }}" class="form-control" placeholder="No Limit" aria-label="Days per Year"></td>
                <td><input form="{{ $form }}" type="checkbox" name="is_paid" value="1" class="form-check-input" @checked($type?->is_paid ?? true) aria-label="Paid"></td>
                <td><input form="{{ $form }}" type="checkbox" name="is_active" value="1" class="form-check-input" @checked($type?->is_active ?? true) aria-label="Active"></td>
                <td class="text-end"><form method="POST" id="{{ $form }}" action="{{ $type ? route('leave.requests.types.update', $type) : route('leave.requests.types.store') }}">@csrf @if ($type) @method('PUT') @endif<button type="submit" class="btn btn-sm btn-outline-primary">{{ $type ? 'Save' : 'Add' }}</button></form></td>
            </tr>
        @endforeach
        </tbody>
    </x-directory-table>
</div>
@endsection

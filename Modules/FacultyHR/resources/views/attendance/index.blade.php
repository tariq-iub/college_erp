@extends('layouts.app')
@section('title', 'Employee Attendance')
@section('page-title', 'Employee Attendance')
@section('content')
<div class="content">
    <x-page-header title="Employee Attendance" :subtitle="$date->format('F Y')">
        <x-slot:actions><div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-secondary" href="{{ route('attendance.devices.index') }}">Manage Devices</a>
            <form method="POST" action="{{ route('attendance.sync') }}">@csrf<button class="btn btn-primary" type="submit">Sync ZKTeco (TCP/IP)</button></form>
            <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#import-attendance">Import USB Log</button>
        </div></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <div class="card"><div class="card-header"><h2 class="fs-17 mb-0">Attendance Filters</h2></div><div class="card-body">
        <form method="GET" class="row g-3 align-items-end">
            <div class="col-md-2"><label class="form-label" for="month">Month</label><select class="form-select erp-select2" id="month" name="month">@for($i=1;$i<=12;$i++)<option value="{{ $i }}" @selected($date->month === $i)>{{ \Carbon\CarbonImmutable::create(2000,$i,1)->format('F') }}</option>@endfor</select></div>
            <div class="col-md-2"><label class="form-label" for="year">Year</label><select class="form-select erp-select2" id="year" name="year">@for($year=1900;$year<=2100;$year++)<option value="{{ $year }}" @selected($date->year === $year)>{{ $year }}</option>@endfor</select></div>
            <div class="col-md-3"><label class="form-label" for="employee_id">Employee</label><select class="form-select erp-select2" id="employee_id" name="employee_id"><option value="">All Employees</option>@foreach($employeeOptions as $employee)<option value="{{ $employee->id }}" @selected(request('employee_id') == $employee->id)>{{ $employee->name }} ({{ $employee->employee_code }})</option>@endforeach</select></div>
            <div class="col-md-3"><label class="form-label" for="department">Department</label><select class="form-select erp-select2" id="department" name="department"><option value="">All Departments</option>@foreach($departments as $department)<option value="{{ $department }}" @selected(request('department') === $department)>{{ $department }}</option>@endforeach</select></div>
            <div class="col-md-2 d-flex gap-2"><button class="btn btn-primary" type="submit">Filter</button><a class="btn btn-outline-secondary" href="{{ route('attendance.index') }}">Reset</a></div>
        </form>
    </div></div>
    <x-directory-table title="Attendance Sheet" :records="$employees" record-label="employee">
        <thead><tr><th scope="col" class="attendance-sticky-column">Employee</th>@for($day=1;$day<=$date->daysInMonth;$day++)<th scope="col" class="text-center text-nowrap">{{ $date->day($day)->format('d') }}<br><small class="text-secondary">{{ $date->day($day)->format('D') }}</small></th>@endfor</tr></thead>
        <tbody>@forelse($employees as $employee)<tr><th scope="row" class="attendance-sticky-column text-nowrap">{{ $employee->name }}<br><small class="text-secondary">{{ $employee->employee_code }}</small></th>
            @for($day=1;$day<=$date->daysInMonth;$day++) @php($item = ($records->get($employee->id) ?? collect())->first(fn($record) => $record->date->format('Y-m-d') === $date->day($day)->format('Y-m-d')))
                <td class="text-nowrap text-center">@if($item && ($item->check_in || $item->check_out))<small>In: {{ $item->check_in?->format(setting('time_format', 'H:i')) ?? '--' }}<br>Out: {{ $item->check_out?->format(setting('time_format', 'H:i')) ?? '--' }}</small>@else<span class="badge bg-light text-danger">A</span>@endif</td>
            @endfor</tr>@empty<x-directory-empty :columns="$date->daysInMonth + 1" title="No Employees Found" icon="ti-users-off" />@endforelse</tbody>
    </x-directory-table>
</div>
<div class="modal fade" id="import-attendance" tabindex="-1" aria-labelledby="import-attendance-title" aria-hidden="true"><div class="modal-dialog"><div class="modal-content"><form method="POST" action="{{ route('attendance.import') }}" enctype="multipart/form-data">@csrf<div class="modal-header"><h2 class="modal-title" id="import-attendance-title">Import USB Log</h2><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div><div class="modal-body"><label for="import-device" class="form-label">USB Device</label><select id="import-device" name="device_id" class="form-select erp-select2" required><option value="">Select Device</option>@foreach($devices as $device)<option value="{{ $device->id }}">{{ $device->name }}</option>@endforeach</select><label for="import-log" class="form-label mt-3">Log File</label><input id="import-log" class="form-control" type="file" name="log" accept=".dat,.txt,.csv" required><div class="form-text">DAT, TXT or CSV up to 5 MB. Each line must contain a user ID and timestamp.</div></div><div class="modal-footer"><button type="submit" class="btn btn-primary">Import Log</button></div></form></div></div></div>
@endsection
@push('css')<link rel="stylesheet" href="{{ asset('assets/plugins/select2/css/select2.min.css') }}">@endpush
@push('scripts')<script src="{{ asset('assets/plugins/select2/js/select2.min.js') }}"></script><script>$(function() {$('select.erp-select2').not('#import-device').select2({width:'100%',selectionCssClass:'form-select erp-select2-selection',dropdownCssClass:'erp-select2-dropdown'}); $('#import-device').select2({width:'100%',dropdownParent:$('#import-attendance'),selectionCssClass:'form-select erp-select2-selection',dropdownCssClass:'erp-select2-dropdown'}); document.addEventListener('invalid', event => {if(event.target.matches('select.erp-select2')){event.preventDefault();$(event.target).select2('open');}}, true);});</script>@endpush

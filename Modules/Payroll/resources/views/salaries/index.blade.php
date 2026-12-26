@extends('layouts.app')
@section('title', 'Employee Salaries')
@section('page-title', 'Employee Salaries')

@section('content')
<div class="content">
    <x-page-header title="Employee Salaries" subtitle="Monthly salary, allowances, and deductions used to prepare payroll." />
    @include('partials.alerts')
    <x-directory-table title="Salary Directory" :records="$employees" record-label="employee" class="mb-4">
        <x-slot:tools><x-directory-search :action="route('payroll.salaries.index')" placeholder="Name or code" /></x-slot:tools>
        <thead><tr><th scope="col">Employee</th><th scope="col">Basic Salary</th><th scope="col">Allowances</th><th scope="col">Deductions</th><th scope="col">Effective From</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($employees as $employee)
            @php($salary = $salaries[$employee->id] ?? null)
            <tr>
                <td><span class="fw-bold">{{ $employee->name }}</span><span class="d-block small text-muted">{{ collect([$employee->code, $employee->designation])->filter()->join(' · ') }}</span></td>
                @if ($salary)
                    @php($sum = fn ($kind) => $components->where('kind', $kind)->where('is_active', true)->sum(fn ($component) => $salary->items[$component->id] ?? 0))
                    <td>{{ format_currency($salary->basic) }}</td><td>{{ format_currency($sum('allowance')) }}</td><td>{{ format_currency($sum('deduction')) }}</td><td>{{ format_date($salary->effective_from) }}</td>
                @else
                    <td colspan="4" class="text-muted">Not Set</td>
                @endif
                <td class="text-end"><div class="action-group"><a href="{{ route('payroll.salaries.edit', $employee->id) }}" class="action-btn" title="Set Salary" aria-label="Set Salary of {{ $employee->name }}"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="6" title="No Employees Found" icon="ti-users-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    <x-directory-table title="Salary Components" description="Allowances and deductions that can be part of a salary." :records="$components" record-label="component">
        <thead><tr><th scope="col">Name</th><th scope="col">Type</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>@foreach ($components as $row)
            <tr><td class="fw-bold">{{ $row->name }}</td><td>{{ $row::KINDS[$row->kind] }}</td><td><x-status-badge :active="$row->is_active" /></td><td class="text-end"><form method="POST" action="{{ route('payroll.salaries.components.toggle', $row) }}">@csrf @method('PATCH')<button type="submit" class="btn btn-sm btn-outline-secondary">{{ $row->is_active ? 'Deactivate' : 'Activate' }}</button></form></td></tr>
        @endforeach</tbody>
    </x-directory-table>
    <form method="POST" action="{{ route('payroll.salaries.components.store') }}" class="card mt-4">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Add Salary Component</h2></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-8"><label class="form-label" for="name">Name <span class="text-danger">*</span></label><input id="name" name="name" maxlength="100" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" required></div>
            <div class="col-md-4"><label class="form-label" for="kind">Type <span class="text-danger">*</span></label><select id="kind" name="kind" class="form-select">@foreach (\Modules\Payroll\Models\SalaryComponent::KINDS as $kind => $label)<option value="{{ $kind }}" @selected(old('kind') === $kind)>{{ $label }}</option>@endforeach</select></div>
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-outline-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Component</button></div>
    </form>
</div>
@endsection

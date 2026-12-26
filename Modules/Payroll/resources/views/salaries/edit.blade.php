@extends('layouts.app')
@section('title', 'Set Salary')
@section('page-title', 'Employee Salaries')

@section('content')
@php($latest = $history->first())
<div class="content">
    <x-page-header :title="'Salary of '.$employee->name" :subtitle="collect([$employee->code, $employee->designation, $employee->department])->filter()->join(' · ')">
        <x-slot:actions><a href="{{ route('payroll.salaries.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Employee Salaries</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ route('payroll.salaries.update', $employee->id) }}" class="card mb-4">
        @csrf @method('PUT')
        <div class="card-header"><h2 class="fs-17 mb-1">Monthly Salary</h2><p class="small text-muted mb-0">For a raise, enter the date it starts. Payroll for a month uses the latest salary that started by the end of that month.</p></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-md-6"><label class="form-label" for="effective_from">Effective From <span class="text-danger">*</span></label><input type="date" id="effective_from" name="effective_from" @if ($locked) min="{{ $locked->toDateString() }}" @endif value="{{ old('effective_from', $locked?->toDateString() ?? $employee->joining_date ?? today()->startOfMonth()->toDateString()) }}" class="form-control @error('effective_from') is-invalid @enderror" required></div>
            <div class="col-md-6"><label class="form-label" for="basic">Basic Salary <span class="text-danger">*</span></label><input type="number" id="basic" name="basic" min="0" value="{{ old('basic', $latest?->basic ?? $employee->basic_salary) }}" class="form-control @error('basic') is-invalid @enderror" required></div>
            @foreach (\Modules\Payroll\Models\SalaryComponent::KINDS as $kind => $label)
                <div class="col-12"><h3 class="fs-15 mb-0">{{ Str::plural($label) }}</h3></div>
                @foreach (($components[$kind] ?? collect())->where('is_active', true) as $component)<div class="col-md-4"><label class="form-label" for="item-{{ $component->id }}">{{ $component->name }}</label><input type="number" id="item-{{ $component->id }}" name="items[{{ $component->id }}]" min="0" value="{{ old("items.{$component->id}", $latest?->items[$component->id] ?? '') }}" class="form-control"></div>@endforeach
            @endforeach
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-device-floppy me-2" aria-hidden="true"></i>Save Salary</button></div>
    </form>
    @if ($history->isNotEmpty())
        @php($names = $components->flatten(1)->pluck('name', 'id'))
        <x-directory-table title="Salary History" :records="$history" record-label="change">
            <thead><tr><th scope="col">Effective From</th><th scope="col">Basic Salary</th><th scope="col">Allowances and Deductions</th></tr></thead>
            <tbody>@foreach ($history as $salary)<tr><td>{{ format_date($salary->effective_from) }}</td><td class="fw-bold">{{ format_currency($salary->basic) }}</td><td>{{ collect($salary->items)->map(fn ($amount, $id) => ($names[$id] ?? 'Item').' '.number_format($amount))->join(', ') ?: '—' }}</td></tr>@endforeach</tbody>
        </x-directory-table>
    @endif
</div>
@endsection

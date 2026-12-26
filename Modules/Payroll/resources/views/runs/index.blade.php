@extends('layouts.app')
@section('title', 'Payroll')
@section('page-title', 'Payroll')

@section('content')
<div class="content">
    <x-page-header title="Payroll" subtitle="Prepare each month's salaries, approve them, then record the payments." />
    @include('partials.alerts')
    <form method="POST" action="{{ route('payroll.runs.store') }}" class="card mb-4">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-0">Prepare Payroll</h2></div>
        <div class="card-body"><label class="form-label" for="month">Month <span class="text-danger">*</span></label><input type="month" id="month" name="month" max="{{ today()->format('Y-m') }}" value="{{ old('month', today()->format('Y-m')) }}" class="form-control @error('month') is-invalid @enderror" required><div class="form-text">A payslip is made for every employee who has a salary set under Employee Salaries.</div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Prepare Payroll</button></div>
    </form>
    <x-directory-table title="Payroll Directory" :records="$runs" record-label="payroll">
        <thead><tr><th scope="col">Month</th><th scope="col">Employees</th><th scope="col">Gross</th><th scope="col">Net</th><th scope="col">Status</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($runs as $run)
            @php($paid = $run->approved_at && $run->unpaid_count === 0)
            <tr>
                <td class="fw-bold">{{ $run->title() }}</td><td>{{ $run->payslips_count }}</td><td>{{ format_currency($run->payslips_sum_gross) }}</td><td>{{ format_currency($run->payslips_sum_net) }}</td>
                <td><x-status-badge :active="$paid ? true : null" :label="! $run->approved_at ? 'Draft' : ($paid ? 'Paid' : $run->unpaid_count.' Unpaid')" /></td>
                <td class="text-end text-nowrap">{{ format_date($run->created_at) }}<span class="d-block small text-muted">{{ format_time($run->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('payroll.runs.show', $run) }}" class="action-btn" title="Open Payroll" aria-label="Open Payroll"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Payroll Yet" icon="ti-cash-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

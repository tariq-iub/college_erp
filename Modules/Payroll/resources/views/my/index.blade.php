@extends('layouts.app')
@section('title', 'My Payslips')
@section('page-title', 'My Payslips')

@section('content')
<div class="content">
    <x-page-header title="My Payslips" subtitle="Your approved monthly payslips." />
    @include('partials.alerts')
    @unless ($linked)<div class="alert alert-info">Your login is not linked to an employee record. Ask the HR office to link it.</div>@endunless
    <x-directory-table title="Payslips" :records="$payslips" record-label="payslip">
        <thead><tr><th scope="col">Month</th><th scope="col">Gross</th><th scope="col">Deductions</th><th scope="col">Net</th><th scope="col">Paid On</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($payslips as $payslip)
            <tr><td class="fw-bold">{{ $payslip->run->title() }}</td><td>{{ format_currency($payslip->gross) }}</td><td>{{ format_currency($payslip->deductions) }}</td><td class="fw-bold">{{ format_currency($payslip->net) }}</td><td>{{ $payslip->payment ? format_date($payslip->payment->paid_on) : 'Not Paid Yet' }}</td><td class="text-end"><div class="action-group"><a href="{{ route('payroll.my.pdf', $payslip) }}" class="action-btn" title="Download Payslip" aria-label="Download Payslip"><i class="ti ti-download" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <x-directory-empty columns="6" title="No Payslips Yet" icon="ti-receipt-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

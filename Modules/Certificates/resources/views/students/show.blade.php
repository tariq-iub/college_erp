@extends('layouts.app')
@section('title', 'Student Clearance')
@section('page-title', 'Clearance and ID Cards')

@section('content')
<div class="content">
    <x-page-header :title="$person->student?->name ?? 'Student'" subtitle="Clearance from each department before the student leaves.">
        <x-slot:actions><a href="{{ route('certificates.students.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Student Directory</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @include('certificates::person')
    <x-directory-table title="Clearance" :records="$clearance" record-label="department" class="mb-4">
        <thead><tr><th scope="col">Department</th><th scope="col">Status</th><th scope="col">Details</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
            <tr><td class="fw-bold">Accounts</td><td>@php($paid = ! $fee || $fee->balance <= 0 || $fee->overridden)<x-status-badge :active="$paid" :label="$paid ? 'Cleared' : 'Not Cleared'" /></td><td>{{ $fee && $fee->balance > 0 ? format_currency($fee->balance).' unpaid'.($fee->overridden ? ', allowed by a fee override' : '') : 'Nothing unpaid' }}</td><td class="text-end text-muted small">Checked Automatically</td></tr>
            @foreach ($clearance as $department)
                <tr>
                    <td class="fw-bold">{{ $department->name }}</td><td><x-status-badge :active="$department->cleared" :label="$department->cleared ? 'Cleared' : 'Not Cleared'" /></td>
                    @if ($department->automatic)
                        <td>{{ $department->books ? $department->books.' '.Str::plural('book', $department->books).' not returned' : 'No books to return' }}</td><td class="text-end text-muted small">Checked Automatically</td>
                    @elseif ($department->check)
                        <td>{{ format_date($department->check->created_at) }} by {{ $department->check->clearedBy?->name ?? 'a former user' }}<span class="d-block small text-muted">{{ $department->check->remarks }}</span></td>
                        <td class="text-end"><form method="POST" action="{{ route('certificates.students.undo', [$person->registration->id, $department->id]) }}" data-confirm-delete="Withdraw the clearance from {{ $department->name }}?" data-confirm-button="Withdraw">@csrf @method('DELETE')<button type="submit" class="btn btn-sm btn-outline-danger">Withdraw</button></form></td>
                    @else
                        <td><input form="clear-{{ $department->id }}" name="remarks" maxlength="255" class="form-control" placeholder="Remarks" aria-label="Remarks for {{ $department->name }}"></td>
                        <td class="text-end"><form method="POST" id="clear-{{ $department->id }}" action="{{ route('certificates.students.clear', [$person->registration->id, $department->id]) }}">@csrf @method('PUT')<button type="submit" class="btn btn-sm btn-outline-primary">Mark Cleared</button></form></td>
                    @endif
                </tr>
            @endforeach
        </tbody>
    </x-directory-table>
    <x-directory-table title="Certificates" :records="$certificates" record-label="certificate">
        <thead><tr><th scope="col">Certificate</th><th scope="col">Number</th><th scope="col">Status</th><th scope="col">Issued On</th></tr></thead>
        <tbody>@forelse ($certificates as $certificate)<tr><td class="fw-bold">{{ $certificate->title ?? $certificate->type->name }}</td><td>{{ $certificate->number ?? '—' }}</td><td><x-status-badge :active="$certificate->badge()" :label="$certificate::STATUSES[$certificate->status]" /></td><td>{{ $certificate->issued_on ? format_date($certificate->issued_on) : '—' }}</td></tr>@empty<x-directory-empty columns="4" title="No Certificates Yet" icon="ti-certificate-off" />@endforelse</tbody>
    </x-directory-table>
</div>
@endsection

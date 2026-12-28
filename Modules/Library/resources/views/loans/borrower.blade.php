@extends('layouts.app')
@section('title', 'Borrower')
@section('page-title', 'Issue and Return')

@section('content')
<div class="content">
    <x-page-header :title="$person->name" :subtitle="$person->detail">
        <x-slot:actions><a href="{{ route('library.loans.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Issue and Return</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    @if ($person->can_borrow)
        <form method="POST" action="{{ route('library.loans.store', [$person->type, $person->id]) }}" class="card mb-4">
            @csrf
            <div class="card-header"><h2 class="fs-17 mb-1">Issue Book</h2><p class="small text-muted mb-0">{{ $open->count() }} of {{ $rule->max_books }} books out. The loan is for {{ $rule->loan_days }} {{ Str::plural('day', $rule->loan_days) }}.</p></div>
            <div class="card-body"><label class="form-label" for="accession_no">Accession Number <span class="text-danger">*</span></label><input id="accession_no" name="accession_no" maxlength="50" value="{{ old('accession_no') }}" class="form-control @error('accession_no') is-invalid @enderror" autofocus required></div>
            <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Issue Book</button></div>
        </form>
    @else
        <div class="alert alert-info">This person cannot borrow books now, but can return them.</div>
    @endif
    <x-directory-table title="Books Out" :records="$open" record-label="book" class="mb-4">
        <thead><tr><th scope="col">Book</th><th scope="col">Issued On</th><th scope="col">Due On</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($open as $loan)
            <tr><td><span class="fw-bold">{{ $loan->copy->book->title }}</span><span class="d-block small text-muted">{{ $loan->copy->accession_no }}</span></td><td>{{ format_date($loan->issued_on) }}</td><td>{{ format_date($loan->due_on) }}</td><td><x-status-badge :active="$loan->badge()" :label="$loan->label()" /></td>
                <td class="text-end"><a href="{{ route('library.loans.show', $loan) }}" class="btn btn-sm btn-outline-primary">Return or Renew</a></td></tr>
        @empty
            <x-directory-empty columns="5" title="No Books Out" icon="ti-circle-check" />
        @endforelse
        </tbody>
    </x-directory-table>
    <x-directory-table title="Earlier Loans" :records="$history" record-label="loan">
        <thead><tr><th scope="col">Book</th><th scope="col">Issued On</th><th scope="col">Closed On</th><th scope="col">Status</th><th scope="col">Charge</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($history as $loan)
            <tr><td><span class="fw-bold">{{ $loan->copy->book->title }}</span><span class="d-block small text-muted">{{ $loan->copy->accession_no }}</span></td><td>{{ format_date($loan->issued_on) }}</td><td>{{ format_date($loan->closed_on) }}</td><td><x-status-badge :active="$loan->badge()" :label="$loan->label()" /></td><td>{{ $loan->charge ? format_currency($loan->charge).($loan->charge_reversed_at ? ' (Reversed)' : '') : '—' }}</td>
                <td class="text-end"><div class="action-group"><a href="{{ route('library.loans.show', $loan) }}" class="action-btn" title="Open Loan" aria-label="Open Loan"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <x-directory-empty columns="6" title="No Earlier Loans" icon="ti-book-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

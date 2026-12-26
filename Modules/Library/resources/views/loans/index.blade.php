@extends('layouts.app')
@section('title', 'Issue and Return')
@section('page-title', 'Issue and Return')

@section('content')
<div class="content">
    <x-page-header title="Issue and Return" subtitle="Find the student or employee to issue a book. Open a loan below to take a book back." />
    @include('partials.alerts')
    <section class="card mb-4">
        <div class="card-header"><h2 class="fs-17 mb-0">Find Borrower</h2></div>
        <div class="card-body">
            <form method="GET" class="d-flex gap-2"><label for="person" class="visually-hidden">Name, roll number, or employee code</label><input id="person" name="person" maxlength="255" value="{{ $filters['person'] ?? '' }}" class="form-control" placeholder="Name, CNIC, roll number, or employee code" required><button type="submit" class="btn btn-primary text-nowrap"><i class="ti ti-search me-2" aria-hidden="true"></i>Find</button></form>
            @if ($found !== null)<ul class="list-group mt-3">@forelse ($found as $person)<li class="list-group-item d-flex justify-content-between align-items-center gap-2"><div><span class="fw-bold">{{ $person->name }}</span><span class="d-block small text-muted">{{ \Modules\Library\Models\Loan::BORROWERS[$person->type] }} · {{ $person->detail }}</span></div><a href="{{ route('library.loans.borrower', [$person->type, $person->id]) }}" class="btn btn-sm btn-outline-primary">Open</a></li>@empty<li class="list-group-item text-muted">Nobody matches.</li>@endforelse</ul>@endif
        </div>
    </section>
    <x-directory-table title="Loan Directory" :records="$loans" record-label="loan">
        <x-slot:tools><x-directory-search :action="route('library.loans.index')" placeholder="Title or accession number"><label for="show" class="visually-hidden">Loans</label><select id="show" name="show" class="form-select w-auto">@foreach (['' => 'Books Out', 'overdue' => 'Overdue Only', 'all' => 'All Loans'] as $value => $label)<option value="{{ $value }}" @selected(($filters['show'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></x-directory-search></x-slot:tools>
        <thead><tr><th scope="col">Book</th><th scope="col">Borrower</th><th scope="col">Issued On</th><th scope="col">Due On</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($loans as $loan)
            @php($person = $borrowers["{$loan->borrower_type}-{$loan->borrower_id}"] ?? null)
            <tr><td><span class="fw-bold">{{ $loan->copy->book->title }}</span><span class="d-block small text-muted">{{ $loan->copy->accession_no }}</span></td><td><a href="{{ route('library.loans.borrower', [$loan->borrower_type, $loan->borrower_id]) }}">{{ $person?->name ?? 'Former '.$loan::BORROWERS[$loan->borrower_type] }}</a><span class="d-block small text-muted">{{ $person?->detail }}</span></td><td>{{ format_date($loan->issued_on) }}</td><td>{{ format_date($loan->due_on) }}</td><td><x-status-badge :active="$loan->badge()" :label="$loan->label()" /></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('library.loans.show', $loan) }}" class="action-btn" title="Open Loan" aria-label="Open Loan"><i class="ti ti-eye" aria-hidden="true"></i></a></div></td></tr>
        @empty
            <x-directory-empty columns="6" title="No Loans Found" icon="ti-book-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

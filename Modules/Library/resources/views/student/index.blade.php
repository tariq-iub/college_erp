@extends('layouts.app')
@section('title', 'Library')
@section('page-title', 'Library')

@section('content')
<div class="content">
    <x-page-header title="Library" subtitle="Your books, and a search of the catalog." />
    <x-directory-table title="My Books" :records="$loans" record-label="book" class="mb-4">
        <thead><tr><th scope="col">Book</th><th scope="col">Issued On</th><th scope="col">Due On</th><th scope="col">Status</th><th scope="col">Charge</th></tr></thead>
        <tbody>
        @forelse ($loans as $loan)
            <tr><td><span class="fw-bold">{{ $loan->copy->book->title }}</span><span class="d-block small text-muted">{{ $loan->copy->accession_no }}</span></td><td>{{ format_date($loan->issued_on) }}</td><td>{{ format_date($loan->due_on) }}</td><td><x-status-badge :active="$loan->badge()" :label="$loan->label()" /></td><td>{{ $loan->closed_on ? ($loan->charge && ! $loan->charge_reversed_at ? format_currency($loan->charge) : '—') : ($loan->fineToday() ? format_currency($loan->fineToday()).' so far' : '—') }}</td></tr>
        @empty
            <x-directory-empty columns="5" title="No Books Yet" icon="ti-book-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    <x-directory-table title="Book Catalog" :records="$books" record-label="book">
        <x-slot:tools><x-directory-search :action="route('student.library.index')" placeholder="Title, author, or category" /></x-slot:tools>
        <thead><tr><th scope="col">Book</th><th scope="col">Category</th><th scope="col">Shelf</th><th scope="col">Available</th></tr></thead>
        <tbody>
        @forelse ($books as $book)
            <tr><td><span class="fw-bold">{{ $book->title }}</span><span class="d-block small text-muted">{{ collect([$book->author, $book->edition])->filter()->join(' · ') }}</span></td><td>{{ $book->category ?? '—' }}</td><td>{{ $book->shelf ?? '—' }}</td><td><x-status-badge :active="$book->available > 0" :label="$book->available > 0 ? $book->available.' Available' : 'Not Available'" /></td></tr>
        @empty
            <x-directory-empty columns="4" title="No Books Found" icon="ti-book-off" />
        @endforelse
        </tbody>
    </x-directory-table>
</div>
@endsection

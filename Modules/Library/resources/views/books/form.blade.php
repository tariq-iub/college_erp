@extends('layouts.app')
@php($title = $book->exists ? 'Edit Book' : 'Add Book')
@section('title', $title)
@section('page-title', 'Book Catalog')

@section('content')
<div class="content">
    <x-page-header :title="$title" :subtitle="$book->title ?? 'Add the book first, then its copies.'">
        <x-slot:actions><a href="{{ route('library.books.index') }}" class="btn btn-outline-secondary"><i class="ti ti-arrow-left me-2" aria-hidden="true"></i>Back to Book Catalog</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <form method="POST" action="{{ $book->exists ? route('library.books.update', $book) : route('library.books.store') }}" class="card mb-4">
        @csrf @if ($book->exists) @method('PUT') @endif
        <div class="card-header"><h2 class="fs-17 mb-0">Book</h2></div>
        <div class="card-body"><div class="row g-3">
            @foreach (['title' => ['Title', 255], 'author' => ['Author', 255], 'isbn' => ['ISBN', 20], 'category' => ['Category', 100], 'publisher' => ['Publisher', 255], 'edition' => ['Edition', 50], 'shelf' => ['Shelf', 50]] as $name => [$label, $limit])
                <div class="col-md-{{ $limit > 100 ? 6 : 3 }}"><label class="form-label" for="{{ $name }}">{{ $label }} @if ($name === 'title')<span class="text-danger">*</span>@endif</label><input id="{{ $name }}" name="{{ $name }}" maxlength="{{ $limit }}" value="{{ old($name, $book->$name) }}" class="form-control @error($name) is-invalid @enderror" @required($name === 'title')></div>
            @endforeach
        </div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Save Book</button></div>
    </form>
    @if ($book->exists)
        @if ($errors->copy->any())<div class="alert alert-danger">{{ $errors->copy->first() }}</div>@endif
        <form method="POST" action="{{ route('library.books.copies.store', $book) }}" id="add-copy">@csrf</form>
        <x-directory-table title="Copies" description="The accession number is the number on the book's label." :records="$book->copies" record-label="copy">
            <thead><tr><th scope="col">Accession Number</th><th scope="col">Price</th><th scope="col">Status</th><th scope="col" class="text-end">Actions</th></tr></thead>
            <tbody>
            @foreach ($book->copies as $copy)
                <tr><td class="fw-bold">{{ $copy->accession_no }}</td><td>{{ $copy->price === null ? '—' : format_currency($copy->price) }}</td><td><x-status-badge :active="$copy->badge()" :label="$copy::STATUSES[$copy->status]" /></td>
                    <td class="text-end">@if ($copy->status !== 'issued')<form method="POST" action="{{ route('library.books.copies.toggle', $copy) }}">@csrf @method('PATCH')<button type="submit" class="btn btn-sm btn-outline-primary">{{ ['available' => 'Withdraw', 'lost' => 'Mark Found', 'withdrawn' => 'Put Back'][$copy->status] }}</button></form>@endif</td></tr>
            @endforeach
            <tr><td><input form="add-copy" name="accession_no" maxlength="50" value="{{ old('accession_no') }}" class="form-control" placeholder="New Accession Number" aria-label="Accession Number" required></td><td><input form="add-copy" type="number" name="price" min="0" step="1" value="{{ old('price') }}" class="form-control" placeholder="Price" aria-label="Price"></td><td></td><td class="text-end"><button type="submit" form="add-copy" class="btn btn-sm btn-primary"><i class="ti ti-plus me-1" aria-hidden="true"></i>Add Copy</button></td></tr>
            </tbody>
        </x-directory-table>
    @endif
</div>
@endsection

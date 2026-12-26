@extends('layouts.app')
@section('title', 'Book Catalog')
@section('page-title', 'Book Catalog')

@section('content')
<div class="content">
    <x-page-header title="Book Catalog" subtitle="Books and the copies the library holds.">
        <x-slot:actions><a href="{{ route('library.books.create') }}" class="btn btn-primary"><i class="ti ti-plus me-2" aria-hidden="true"></i>Add Book</a></x-slot:actions>
    </x-page-header>
    @include('partials.alerts')
    <x-directory-table title="Book Directory" :records="$books" record-label="book" class="mb-4">
        <x-slot:tools><x-directory-search :action="route('library.books.index')" placeholder="Title, author, ISBN, or accession number" /></x-slot:tools>
        <thead><tr><th scope="col">Book</th><th scope="col">ISBN</th><th scope="col">Category</th><th scope="col">Shelf</th><th scope="col">Available</th><th scope="col" class="text-end">Created</th><th scope="col" class="text-end">Actions</th></tr></thead>
        <tbody>
        @forelse ($books as $book)
            <tr>
                <td><span class="fw-bold">{{ $book->title }}</span><span class="d-block small text-muted">{{ collect([$book->author, $book->edition])->filter()->join(' · ') }}</span></td><td>{{ $book->isbn ?? '—' }}</td><td>{{ $book->category ?? '—' }}</td><td>{{ $book->shelf ?? '—' }}</td><td>{{ $book->available }} of {{ $book->total }}</td>
                <td class="text-end text-nowrap">{{ format_date($book->created_at) }}<span class="d-block small text-muted">{{ format_time($book->created_at) }}</span></td>
                <td class="text-end"><div class="action-group"><a href="{{ route('library.books.edit', $book) }}" class="action-btn" title="Edit Book and Copies" aria-label="Edit Book and Copies"><i class="ti ti-edit" aria-hidden="true"></i></a></div></td>
            </tr>
        @empty
            <x-directory-empty columns="7" title="No Books Found" icon="ti-book-off" />
        @endforelse
        </tbody>
    </x-directory-table>
    <form method="POST" action="{{ route('library.books.import') }}" enctype="multipart/form-data" class="card">
        @csrf
        <div class="card-header"><h2 class="fs-17 mb-1">Import Books</h2><p class="small text-muted mb-0">One row for each copy. Rows with the same ISBN, or the same title, author, and edition, become copies of one book.</p></div>
        <div class="card-body"><label class="form-label" for="file">CSV File</label><input type="file" id="file" name="file" accept=".csv" class="form-control @error('file') is-invalid @enderror" required><div class="form-text">CSV UTF-8, up to 2 MB and 5,000 rows. <a href="{{ route('library.books.template') }}">Download the Empty File</a></div></div>
        <div class="card-footer text-end"><button type="submit" class="btn btn-primary">Import Books</button></div>
    </form>
</div>
@endsection

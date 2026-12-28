<?php

namespace Modules\Library\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Csv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Modules\Library\Models\Book;
use Modules\Library\Models\BookCopy;
use Modules\Library\Services\CatalogImport;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BookController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;

        return view('library::books.index', ['books' => Book::search($search)->withStock()->orderBy('title')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString()]);
    }

    public function form(?int $book = null): View
    {
        return view('library::books.form', ['book' => $book ? Book::with('copies')->findOrFail($book) : new Book]);
    }

    public function save(Request $request, ?int $book = null): RedirectResponse
    {
        $book = $book ? Book::findOrFail($book) : new Book;
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'], 'author' => ['nullable', 'string', 'max:255'], 'isbn' => ['nullable', 'string', 'max:20'], 'category' => ['nullable', 'string', 'max:100'],
            'publisher' => ['nullable', 'string', 'max:255'], 'edition' => ['nullable', 'string', 'max:50'], 'shelf' => ['nullable', 'string', 'max:50'],
        ]);
        $new = ! $book->exists;
        $book->fill($data)->save();

        return redirect()->route('library.books.edit', $book)->with('success', $new ? 'Book added. Now add its copies.' : 'Book saved successfully.');
    }

    public function storeCopy(Request $request, int $book): RedirectResponse
    {
        $data = $request->validateWithBag('copy', ['accession_no' => ['required', 'string', 'max:50', 'unique:library_copies'], 'price' => ['nullable', 'integer', 'min:0', 'max:9999999999']]);
        Book::findOrFail($book)->copies()->create(['accession_no' => trim($data['accession_no']), 'price' => $data['price'] ?? null, 'status' => 'available']);

        return back()->with('success', 'Copy added.');
    }

    /** Take a copy out of the library, or put a withdrawn or found copy back. */
    public function toggleCopy(int $copy): RedirectResponse
    {
        $status = DB::transaction(function () use ($copy) {
            $copy = BookCopy::whereKey($copy)->lockForUpdate()->firstOrFail();
            if ($copy->status === 'issued') return null;
            $copy->update(['status' => $copy->status === 'available' ? 'withdrawn' : 'available']);

            return $copy->status;
        });

        return $status ? back()->with('success', $status === 'available' ? 'Copy is available again.' : 'Copy withdrawn.') : back()->with('error', 'An issued copy cannot be changed. Return it first.');
    }

    public function import(Request $request, CatalogImport $import): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'max:2048', 'mimes:csv,txt']]);
        set_time_limit(300);
        $count = $import->import($request->file('file'));

        return redirect()->route('library.books.index')->with('success', $count.' '.Str::plural('copy', $count).' imported.');
    }

    public function template(): StreamedResponse
    {
        return Csv::download('library-books.csv', [array_values(CatalogImport::HEADINGS)]);
    }
}

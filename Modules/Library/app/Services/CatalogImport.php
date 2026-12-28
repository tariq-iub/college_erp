<?php

namespace Modules\Library\Services;

use App\Support\Csv;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Modules\Library\Models\Book;
use Modules\Library\Models\BookCopy;

/** Adds many copies from a spreadsheet. Either every row is added or none is. */
class CatalogImport
{
    public const HEADINGS = ['accession_no' => 'Accession No', 'title' => 'Title', 'author' => 'Author', 'isbn' => 'ISBN', 'category' => 'Category', 'publisher' => 'Publisher', 'edition' => 'Edition', 'shelf' => 'Shelf', 'price' => 'Price'];

    private const LIMITS = ['accession_no' => 50, 'title' => 255, 'author' => 255, 'isbn' => 20, 'category' => 100, 'publisher' => 255, 'edition' => 50, 'shelf' => 50, 'price' => 10];

    public function import(UploadedFile $file): int
    {
        $rows = Csv::read($file) ?? $this->fail(['Save the file as CSV UTF-8, with at most 5,000 rows.']);
        $columns = array_flip(array_map(fn ($heading) => mb_strtolower(trim((string) $heading)), array_shift($rows) ?? []));
        $missing = array_filter(['accession_no', 'title'], fn ($field) => ! isset($columns[mb_strtolower(self::HEADINGS[$field])]));
        if ($missing) $this->fail(['The first row must have the headings Accession No and Title.']);

        $taken = BookCopy::pluck('accession_no')->mapWithKeys(fn ($number) => [mb_strtolower($number) => true])->all();
        $errors = $copies = [];
        foreach ($rows as $index => $row) {
            $line = $index + 2;
            $data = [];
            foreach (self::HEADINGS as $field => $heading) $data[$field] = trim((string) ($row[$columns[mb_strtolower($heading)] ?? -1] ?? '')) ?: null;
            if (! array_filter($data, fn ($value) => $value !== null)) continue;
            $key = mb_strtolower((string) $data['accession_no']);
            if ($data['accession_no'] === null || $data['title'] === null) $errors[] = "Row {$line}: the accession number and title are required.";
            elseif (isset($taken[$key])) $errors[] = "Row {$line}: accession number {$data['accession_no']} is already used.";
            elseif ($data['price'] !== null && ! ctype_digit($data['price'])) $errors[] = "Row {$line}: the price must be a whole number.";
            foreach (self::LIMITS as $field => $limit) if (mb_strlen((string) $data[$field]) > $limit) $errors[] = "Row {$line}: ".self::HEADINGS[$field]." is longer than {$limit} characters.";
            $taken[$key] = true;
            $copies[] = $data;
        }
        if ($errors) $this->fail([...array_slice($errors, 0, 10), ...(count($errors) > 10 ? [(count($errors) - 10).' more problems.'] : [])]);
        if (! $copies) $this->fail(['The file has no books.']);

        DB::transaction(function () use ($copies) {
            $key = fn ($book) => $book['isbn'] ? 'isbn:'.mb_strtolower($book['isbn']) : mb_strtolower($book['title'].'|'.$book['author'].'|'.$book['edition']);
            $books = Book::get()->mapWithKeys(fn (Book $book) => [$key($book) => $book->id])->all();
            foreach ($copies as $copy) {
                $books[$key($copy)] ??= Book::create(array_diff_key($copy, ['accession_no' => 1, 'price' => 1]))->id;
                BookCopy::create(['book_id' => $books[$key($copy)], 'accession_no' => $copy['accession_no'], 'price' => $copy['price'], 'status' => 'available']);
            }
        });

        return count($copies);
    }

    private function fail(array $messages): never
    {
        throw ValidationException::withMessages(['file' => $messages]);
    }
}

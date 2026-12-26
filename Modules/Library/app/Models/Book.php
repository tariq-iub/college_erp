<?php

namespace Modules\Library\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Book extends Model
{
    protected $table = 'library_books';

    protected $fillable = ['title', 'author', 'isbn', 'category', 'publisher', 'edition', 'shelf'];

    public function copies(): HasMany
    {
        return $this->hasMany(BookCopy::class);
    }

    public function scopeSearch(Builder $query, ?string $search): void
    {
        if (($search = trim((string) $search)) === '') return;
        $like = '%'.addcslashes($search, '%_\\').'%';
        $query->where(fn ($query) => $query->where('title', 'like', $like)->orWhere('author', 'like', $like)->orWhere('isbn', 'like', $like)->orWhere('category', 'like', $like)->orWhereHas('copies', fn ($query) => $query->where('accession_no', $search)));
    }

    /** Copies the library holds, and how many of them are on the shelf. */
    public function scopeWithStock(Builder $query): void
    {
        $query->withCount(['copies as total' => fn ($query) => $query->whereIn('status', ['available', 'issued']), 'copies as available' => fn ($query) => $query->where('status', 'available')]);
    }
}

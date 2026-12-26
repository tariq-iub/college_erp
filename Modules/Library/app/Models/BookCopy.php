<?php

namespace Modules\Library\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookCopy extends Model
{
    public const STATUSES = ['available' => 'Available', 'issued' => 'Issued', 'lost' => 'Lost', 'withdrawn' => 'Withdrawn'];

    protected $table = 'library_copies';

    protected $fillable = ['book_id', 'accession_no', 'price', 'status'];

    protected function casts(): array
    {
        return ['price' => 'integer'];
    }

    public function book(): BelongsTo
    {
        return $this->belongsTo(Book::class);
    }

    public function badge(): ?bool
    {
        return match ($this->status) { 'available' => true, 'issued' => null, default => false };
    }
}

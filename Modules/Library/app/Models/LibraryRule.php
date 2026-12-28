<?php

namespace Modules\Library\Models;

use Illuminate\Database\Eloquent\Model;

class LibraryRule extends Model
{
    protected $fillable = ['borrower_type', 'loan_days', 'max_books', 'max_renewals', 'fine_per_day'];

    protected function casts(): array
    {
        return ['loan_days' => 'integer', 'max_books' => 'integer', 'max_renewals' => 'integer', 'fine_per_day' => 'integer'];
    }
}

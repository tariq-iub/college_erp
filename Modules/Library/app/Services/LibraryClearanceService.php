<?php

namespace Modules\Library\Services;

use Modules\Library\Contracts\LibraryClearance;
use Modules\Library\Models\BookCopy;
use Modules\Library\Models\Loan;

class LibraryClearanceService implements LibraryClearance
{
    public function isInUse(): bool
    {
        return BookCopy::exists();
    }

    public function booksOut(array $registrationIds): array
    {
        return Loan::open()->where('borrower_type', 'student')->whereIn('borrower_id', $registrationIds)->groupBy('borrower_id')->selectRaw('borrower_id, COUNT(*) AS total')->pluck('total', 'borrower_id')->map(fn ($total) => (int) $total)->all();
    }
}

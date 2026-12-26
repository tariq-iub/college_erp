<?php

namespace Modules\Library\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Modules\Admissions\Contracts\StudentDirectory;
use Modules\FinanceAccounting\Contracts\RegistrationRoster;
use Modules\Library\Models\Book;
use Modules\Library\Models\Loan;

/** A student's own books, and a search of the catalog. */
class StudentLibraryController extends Controller
{
    public function index(Request $request, StudentDirectory $students, RegistrationRoster $registrations): View
    {
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? null;
        $student = $students->idForUser($request->user()->id);
        $own = $student ? $registrations->forStudent($student)->keys() : collect();

        return view('library::student.index', [
            'loans' => Loan::with('copy.book')->where('borrower_type', 'student')->whereIn('borrower_id', $own)->orderByRaw('CASE WHEN closed_on IS NULL THEN 0 ELSE 1 END')->latest('issued_on')->latest('id')->limit(50)->get(),
            'books' => Book::search($search)->withStock()->orderBy('title')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString(),
        ]);
    }
}

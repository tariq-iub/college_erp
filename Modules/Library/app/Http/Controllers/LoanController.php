<?php

namespace Modules\Library\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\Library\Models\LibraryRule;
use Modules\Library\Models\Loan;
use Modules\Library\Services\LoanService;

/** The issue desk. */
class LoanController extends Controller
{
    public function __construct(private LoanService $loans) {}

    public function index(Request $request): View
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'show' => ['nullable', 'in:overdue,all'], 'person' => ['nullable', 'string', 'max:255']]);
        $search = '%'.addcslashes(trim($filters['search'] ?? ''), '%_\\').'%';
        $loans = Loan::with('copy.book')->when(($filters['show'] ?? null) !== 'all', fn ($query) => $query->open())->when(($filters['show'] ?? null) === 'overdue', fn ($query) => $query->whereDate('due_on', '<', today()))
            ->when($search !== '%%', fn ($query) => $query->whereHas('copy', fn ($query) => $query->where('accession_no', 'like', $search)->orWhereHas('book', fn ($query) => $query->where('title', 'like', $search))))
            ->orderByRaw('CASE WHEN closed_on IS NULL THEN 0 ELSE 1 END')->orderBy('due_on')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();

        return view('library::loans.index', ['loans' => $loans, 'borrowers' => $this->loans->borrowers($loans->getCollection()), 'filters' => $filters, 'found' => isset($filters['person']) ? $this->loans->find($filters['person']) : null]);
    }

    public function borrower(string $type, int $borrower): View
    {
        $loans = Loan::with('copy.book')->where(['borrower_type' => $type, 'borrower_id' => $borrower]);
        $person = $this->loans->borrower($type, $borrower) ?? ((clone $loans)->exists() ? (object) ['type' => $type, 'id' => $borrower, 'name' => 'Former '.Loan::BORROWERS[$type], 'detail' => '', 'can_borrow' => false] : abort(404));

        return view('library::loans.borrower', ['person' => $person, 'open' => (clone $loans)->open()->orderBy('due_on')->get(), 'history' => (clone $loans)->whereNotNull('closed_on')->latest('closed_on')->latest('id')->paginate((int) setting('rows_per_page', 15)), 'rule' => LibraryRule::where('borrower_type', $type)->firstOrFail()]);
    }

    public function store(Request $request, string $type, int $borrower): RedirectResponse
    {
        $loan = $this->loans->issue($request->validate(['accession_no' => ['required', 'string', 'max:50']])['accession_no'], $type, $borrower, $request->user()->id);

        return back()->with('success', 'Book issued. It is due on '.format_date($loan->due_on).'.');
    }

    public function show(int $loan): View
    {
        $loan = Loan::with('copy.book')->findOrFail($loan);

        return view('library::loans.show', ['loan' => $loan, 'person' => $this->loans->borrower($loan->borrower_type, $loan->borrower_id)]);
    }

    public function renew(int $loan): RedirectResponse
    {
        return back()->with('success', 'Book renewed. It is now due on '.format_date($this->loans->renew($loan)->due_on).'.');
    }

    public function close(Request $request, int $loan): RedirectResponse
    {
        $data = $request->validate(['outcome' => ['required', Rule::in(['returned', 'lost'])], 'charge' => ['nullable', 'integer', 'min:0', 'max:9999999999'], 'note' => ['nullable', 'string', 'max:200']]);
        $charge = (int) ($data['charge'] ?? 0);
        $closed = $data['outcome'] === 'lost' ? $this->loans->lose($loan, $charge, $data['note'] ?? null, $request->user()->id) : $this->loans->giveBack($loan, $charge, $data['note'] ?? null, $request->user()->id);

        return redirect()->route('library.loans.borrower', [$closed->borrower_type, $closed->borrower_id])->with('success', ($data['outcome'] === 'lost' ? 'Book marked as lost.' : 'Book returned.').($charge ? ' '.format_currency($charge).' was added to the student ledger.' : ''));
    }

    public function reverse(Request $request, int $loan): RedirectResponse
    {
        $this->loans->reverseCharge($loan, $request->validate(['reason' => ['required', 'string', 'max:100']])['reason'], $request->user()->id);

        return back()->with('success', 'Charge reversed.');
    }
}

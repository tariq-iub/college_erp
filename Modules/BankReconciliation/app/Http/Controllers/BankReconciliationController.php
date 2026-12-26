<?php

namespace Modules\BankReconciliation\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Support\Csv;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Modules\BankReconciliation\Models\BankStatement;
use Modules\BankReconciliation\Services\ReconciliationService;
use Modules\FinanceAccounting\Contracts\BankTransactions;
use Symfony\Component\HttpFoundation\StreamedResponse;

class BankReconciliationController extends Controller
{
    public function __construct(private ReconciliationService $reconciliation, private BankTransactions $transactions) {}

    public function index(): View
    {
        return view('bankreconciliation::index', [
            'statements' => BankStatement::withCount(['lines', 'lines as open_count' => fn ($query) => $query->whereDoesntHave('matches')->whereNull('note')])->latest('ends_on')->latest('id')->paginate((int) setting('rows_per_page', 15)),
            'banks' => $this->transactions->banks(true), 'bankNames' => $this->transactions->banks(), 'unassigned' => $this->transactions->depositsWithoutBank(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'bank_id' => ['required', 'integer', Rule::in(array_keys($this->transactions->banks(true)))], 'starts_on' => ['required', 'date_format:Y-m-d'], 'ends_on' => ['required', 'date_format:Y-m-d', 'after_or_equal:starts_on', 'before_or_equal:today'],
            'opening_balance' => ['required', 'numeric', 'decimal:0,2', 'between:-99999999999,99999999999'], 'closing_balance' => ['required', 'numeric', 'decimal:0,2', 'between:-99999999999,99999999999'],
        ]);
        $statement = $this->reconciliation->create(['bank_id' => (int) $data['bank_id'], 'opening_balance' => (float) $data['opening_balance'], 'closing_balance' => (float) $data['closing_balance']] + $data, $request->user()->id);

        return redirect()->route('bank-reconciliation.show', $statement)->with('success', 'Statement added. Import or enter its lines next.');
    }

    public function show(int $statement): View
    {
        $statement = BankStatement::with('lines.matches')->findOrFail($statement);

        return view('bankreconciliation::show', [
            'statement' => $statement, 'bank' => $this->transactions->banks()[$statement->bank_id] ?? 'Bank', 'difference' => $this->reconciliation->difference($statement),
            'outstanding' => $this->reconciliation->outstanding($statement), 'available' => $statement->closed_at ? collect() : $this->reconciliation->available($statement),
            'matched' => $this->transactions->forBank($statement->bank_id, $statement->lines->flatMap->matches->pluck('transaction_key')->all()),
        ]);
    }

    public function destroy(int $statement): RedirectResponse
    {
        $this->reconciliation->delete($statement);

        return redirect()->route('bank-reconciliation.index')->with('success', 'Statement deleted successfully.');
    }

    public function sample(): StreamedResponse
    {
        return Csv::download('bank-statement-format.csv', [['Date', 'Description', 'Reference', 'Debit', 'Credit'], ['31-12-2026', 'Cheque paid', '001234', '5000', ''], ['31-12-2026', 'Fee deposit', 'SLIP-77', '', '25000']]);
    }

    public function import(Request $request, int $statement): RedirectResponse
    {
        $count = $this->reconciliation->import($statement, $request->validate(['file' => ['required', 'file', 'extensions:csv', 'mimes:csv,txt', 'max:2048']])['file']);

        return back()->with('success', $count.' '.Str::plural('line', $count).' imported.');
    }

    public function addLine(Request $request, int $statement): RedirectResponse
    {
        $data = $request->validate(['date' => ['required', 'date_format:Y-m-d'], 'description' => ['required', 'string', 'max:255'], 'reference' => ['nullable', 'string', 'max:100'], 'direction' => ['required', 'in:in,out'], 'amount' => ['required', 'numeric', 'decimal:0,2', 'gt:0', 'max:99999999999']]);
        $this->reconciliation->addLine($statement, ['date' => $data['date'], 'description' => $data['description'], 'reference' => $data['reference'] ?? null, 'amount' => $data['direction'] === 'in' ? (float) $data['amount'] : -(float) $data['amount']]);

        return back()->with('success', 'Line added successfully.');
    }

    public function removeLine(int $statement, int $line): RedirectResponse
    {
        $this->reconciliation->removeLines($statement, $line);

        return back()->with('success', 'Line removed.');
    }

    public function clear(int $statement): RedirectResponse
    {
        $count = $this->reconciliation->removeLines($statement);

        return back()->with('success', $count.' '.Str::plural('line', $count).' removed.');
    }

    public function autoMatch(int $statement): RedirectResponse
    {
        $count = $this->reconciliation->autoMatch($statement);

        return $count ? back()->with('success', $count.' '.Str::plural('line', $count).' matched.') : back()->with('error', 'No other line fits exactly one transaction. Match the rest by hand.');
    }

    public function match(Request $request, int $statement, int $line): RedirectResponse
    {
        $this->reconciliation->match($statement, $line, $request->validate(['keys' => ['required', 'array', 'max:200'], 'keys.*' => ['string', 'max:40']], ['keys.required' => 'Select at least one transaction.'])['keys']);

        return back()->with('success', 'Line matched.');
    }

    public function unmatch(Request $request, int $statement, int $line): RedirectResponse
    {
        $this->reconciliation->unmatch($statement, $line, $request->user()->id);

        return back()->with('success', 'Match removed.');
    }

    public function post(Request $request, int $statement, int $line): RedirectResponse
    {
        $this->reconciliation->post($statement, $line, $request->user()->id);

        return back()->with('success', 'Posted to the ledger and matched.');
    }

    public function note(Request $request, int $statement, int $line): RedirectResponse
    {
        $this->reconciliation->note($statement, $line, $request->validate(['note' => ['nullable', 'string', 'max:255']])['note'] ?? null);

        return back()->with('success', 'Note saved.');
    }

    public function close(Request $request, int $statement): RedirectResponse
    {
        $this->reconciliation->close($statement, $request->user()->id);

        return back()->with('success', 'Statement reconciled and closed.');
    }

    public function reopen(Request $request, int $statement): RedirectResponse
    {
        $this->reconciliation->reopen($statement, $request->validate(['reason' => ['required', 'string', 'max:255']])['reason']);

        return back()->with('success', 'Statement reopened.');
    }
}

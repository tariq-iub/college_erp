<?php
namespace Modules\FinanceAccounting\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\FinanceAccounting\Http\Requests\SaveBankRequest;
use Modules\FinanceAccounting\Models\Bank;

class BankController extends Controller
{
    public function index(Request $request) {
        $search = $request->query('search'); $search = is_string($search) ? trim($search) : '';
        $banks = Bank::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('bank_name', 'like', "%{$search}%")->orWhere('branch_code', 'like', "%{$search}%")->orWhere('account_title', 'like', "%{$search}%")->orWhere('account_number', 'like', "%{$search}%")->orWhere('address', 'like', "%{$search}%")))
            ->orderBy('bank_name')->orderBy('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        return view('financeaccounting::banks.index', compact('banks'));
    }
    public function create() { return view('financeaccounting::banks.form', ['bank' => new Bank]); }
    public function store(SaveBankRequest $request) { Bank::create($request->validated()); return redirect()->route('finance.banks.index')->with('success', 'Bank created successfully.'); }
    public function show(Bank $bank) { return view('financeaccounting::banks.show', compact('bank')); }
    public function edit(Bank $bank) { return view('financeaccounting::banks.form', compact('bank')); }
    public function update(SaveBankRequest $request, Bank $bank) { $bank->update($request->validated()); return redirect()->route('finance.banks.index')->with('success', 'Bank updated successfully.'); }
    public function destroy(Bank $bank) { $bank->delete(); return redirect()->route('finance.banks.index')->with('success', 'Bank deleted successfully.'); }
    public function restore(int $id) { Bank::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Bank restored successfully.'); }
    public function status(Request $request, Bank $bank) {
        $data = $request->validate(['is_active' => ['required', 'boolean']]);
        $bank->update($data);
        return response()->json(['is_active' => $bank->is_active, 'message' => 'Bank status updated successfully.']);
    }
}

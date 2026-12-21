<?php

namespace Modules\DataLibrary\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DataLibrary\Http\Requests\SaveExpenseHeadRequest;
use Modules\DataLibrary\Models\ExpenseHead;

class ExpenseHeadController extends Controller
{
    public function index(Request $request)
    {
        $filters = $request->validate(['search' => ['nullable', 'string', 'max:255'], 'category' => ['nullable', 'string', 'max:255'], 'status' => ['nullable', 'in:active,inactive']]);
        $search = trim($filters['search'] ?? '');
        $items = ExpenseHead::query()->when($request->boolean('show_deleted'), fn ($q) => $q->withTrashed())
            ->when($search !== '', fn ($q) => $q->where(fn ($q) => $q->where('code', 'like', "%{$search}%")->orWhere('name', 'like', "%{$search}%")))
            ->when($filters['category'] ?? null, fn ($q, $category) => $q->where('category', $category))
            ->when($filters['status'] ?? null, fn ($q, $status) => $q->where('is_active', $status === 'active'))
            ->orderBy('name')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $categories = ExpenseHead::withTrashed()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category');
        return view('data-library::expense-heads.index', compact('items', 'categories'));
    }

    public function create() { return view('data-library::expense-heads.form', ['item' => new ExpenseHead]); }
    public function store(SaveExpenseHeadRequest $request) { ExpenseHead::create($request->validated()); return redirect()->route('expense-heads.index')->with('success', 'Expense head created.'); }
    public function show(ExpenseHead $expenseHead) { $expenseHead->load('ledgerAccount'); return view('data-library::expense-heads.show', ['item' => $expenseHead]); }
    public function edit(ExpenseHead $expenseHead) { return view('data-library::expense-heads.form', ['item' => $expenseHead]); }
    public function update(SaveExpenseHeadRequest $request, ExpenseHead $expenseHead) { $expenseHead->update($request->validated()); return redirect()->route('expense-heads.index')->with('success', 'Expense head updated.'); }
    public function destroy(ExpenseHead $expenseHead) { $expenseHead->delete(); return redirect()->route('expense-heads.index')->with('success', 'Expense head deleted.'); }
    public function restore(int $id) { ExpenseHead::onlyTrashed()->findOrFail($id)->restore(); return back()->with('success', 'Expense head restored.'); }
}

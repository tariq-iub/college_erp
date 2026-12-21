<?php
namespace Modules\FinanceAccounting\Http\Controllers;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\DataLibrary\Models\ExpenseHead;
use Modules\FinanceAccounting\Http\Requests\RecordExpenseRequest;
use Modules\FinanceAccounting\Models\{Bank, Expense, JournalEntry, PaymentVoucher, Vendor};
use Modules\FinanceAccounting\Services\ExpenseLedgerService;
class ExpenseController extends Controller {
    public function index(Request $request) {
        $filters=$request->validate(['search'=>['nullable','string','max:255'],'expense_head_id'=>['nullable','integer','min:1'],'vendor_id'=>['nullable','integer','min:1'],'status'=>['nullable','in:unpaid,partially_paid,paid,cancelled'],'date_from'=>['nullable','date'],'date_to'=>['nullable','date',...($request->filled('date_from') ? ['after_or_equal:date_from'] : [])]]);
        $search=trim($filters['search'] ?? '');
        $query=Expense::with(['head','vendor'])->when($search !== '', fn ($q)=>$q->where(fn ($q)=>$q->where('expense_number','like',"%{$search}%")->orWhere('bill_reference','like',"%{$search}%")->orWhere('narration','like',"%{$search}%")))
            ->when($filters['expense_head_id'] ?? null,fn ($q,$v)=>$q->where('expense_head_id',$v))->when($filters['vendor_id'] ?? null,fn ($q,$v)=>$q->where('vendor_id',$v))->when($filters['status'] ?? null,fn ($q,$v)=>$q->where('status',$v))->when($filters['date_from'] ?? null,fn ($q,$v)=>$q->whereDate('expense_date','>=',$v))->when($filters['date_to'] ?? null,fn ($q,$v)=>$q->whereDate('expense_date','<=',$v));
        $totals=(clone $query)->where('status','!=','cancelled')->selectRaw('COALESCE(SUM(amount),0) AS billed, COALESCE(SUM(paid_amount),0) AS paid')->first();
        $expenses=$query->latest('expense_date')->orderByDesc('id')->paginate((int) setting('rows_per_page', 15))->withQueryString();
        $heads=ExpenseHead::withTrashed()->orderBy('name')->get(['id','name']); $vendors=Vendor::withTrashed()->orderBy('name')->get(['id','name']);
        return view('financeaccounting::expenses.index',compact('expenses','heads','vendors','totals'));
    }
    public function create() { $heads=ExpenseHead::where('is_active',true)->orderBy('name')->get(); $vendors=Vendor::where('is_active',true)->orderBy('name')->get(); return view('financeaccounting::expenses.create',compact('heads','vendors')); }
    public function store(RecordExpenseRequest $request, ExpenseLedgerService $service) { $data=$request->validated(); $data['amount']=(int)$data['amount']; $expense=$service->recordExpense($data,$request->user()->id); return redirect()->route('finance.expenses.show',$expense)->with('success','Expense recorded.'); }
    public function show(Expense $expense) {
        $expense->load(['head','vendor','journalEntry']);
        $vouchers=$expense->vouchers()->with(['journalEntry','bank'])->latest('id')->paginate((int) setting('rows_per_page', 15),['*'],'vouchers_page')->withQueryString();
        $voucherIds=$expense->vouchers()->select('id');
        $entries=JournalEntry::with('lines.account')->where(fn ($q)=>$q->where(fn ($q)=>$q->where('reference_type',$expense->getMorphClass())->where('reference_id',$expense->id))->orWhere(fn ($q)=>$q->where('reference_type',(new PaymentVoucher)->getMorphClass())->whereIn('reference_id',$voucherIds)))->orderBy('id')->paginate((int) setting('rows_per_page', 15),['*'],'journal_page')->withQueryString();
        $banks=Bank::where('is_active',true)->orderBy('bank_name')->get();
        return view('financeaccounting::expenses.show',compact('expense','vouchers','entries','banks'));
    }
    public function cancel(Expense $expense, Request $request, ExpenseLedgerService $service) { $service->cancelExpense($expense,$request->user()->id); return back()->with('success','Expense cancelled and reversed.'); }
}

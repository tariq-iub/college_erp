<?php
namespace Modules\FinanceAccounting\Http\Controllers;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Modules\FinanceAccounting\Http\Requests\RecordPaymentVoucherRequest;
use Modules\FinanceAccounting\Models\{Expense, PaymentVoucher};
use Modules\FinanceAccounting\Services\{ExpenseLedgerService, NumberToWordsService};
class PaymentVoucherController extends Controller {
    public function store(RecordPaymentVoucherRequest $request, Expense $expense, ExpenseLedgerService $service) { $data=$request->validated(); $data['amount']=(int)$data['amount']; $service->recordPaymentVoucher($expense,$data,$request->user()->id); return back()->with('success','Payment voucher posted.'); }
    public function cancel(PaymentVoucher $voucher, Request $request, ExpenseLedgerService $service) { $service->cancelVoucher($voucher,$request->user()->id); return back()->with('success','Payment voucher cancelled and reversed.'); }
    public function print(PaymentVoucher $voucher) { return view('financeaccounting::payment-vouchers.print',$this->data($voucher)+['isPdf'=>false]); }
    public function download(PaymentVoucher $voucher) { return Pdf::loadView('financeaccounting::payment-vouchers.print',$this->data($voucher)+['isPdf'=>true])->setPaper('a4')->download('payment-voucher-'.$voucher->voucher_number.'.pdf'); }
    private function data(PaymentVoucher $voucher): array {
        $voucher->load(['expense.head','vendor','bank','creator','journalEntry']);
        $settings=app(\Modules\Settings\Services\SettingsService::class); $institution=$settings->institution(); $logo=$settings->logoDataUri();
        $amountWords=app(NumberToWordsService::class)->convert($voucher->amount);
        return compact('voucher','institution','logo','amountWords');
    }
}

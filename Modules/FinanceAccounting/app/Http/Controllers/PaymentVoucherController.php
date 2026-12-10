<?php
namespace Modules\FinanceAccounting\Http\Controllers;
use App\Http\Controllers\Controller;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Modules\DataLibrary\Models\Institution;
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
        $institution=Institution::with('media')->orderByDesc('is_active')->orderBy('id')->first(); $logo=null; $media=$institution?->media->first();
        if ($media && Storage::disk('media')->exists($media->file_name)) { $bytes=Storage::disk('media')->get($media->file_name); $info=@getimagesizefromstring($bytes); if ($info && in_array($info['mime'],['image/png','image/jpeg','image/gif'],true)) $logo='data:'.$info['mime'].';base64,'.base64_encode($bytes); elseif ($info && $info['mime']==='image/webp' && function_exists('imagecreatefromstring') && ($image=@imagecreatefromstring($bytes))) { ob_start(); imagepng($image); $converted=ob_get_clean(); imagedestroy($image); $logo='data:image/png;base64,'.base64_encode($converted); } }
        $amountWords=app(NumberToWordsService::class)->convert($voucher->amount);
        return compact('voucher','institution','logo','amountWords');
    }
}

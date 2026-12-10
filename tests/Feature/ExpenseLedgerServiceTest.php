<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Modules\DataLibrary\Models\ExpenseHead;
use Modules\FinanceAccounting\Models\{JournalEntry, Vendor};
use Modules\FinanceAccounting\Services\ExpenseLedgerService;
use Tests\TestCase;

class ExpenseLedgerServiceTest extends TestCase
{
    use RefreshDatabase;
    public function test_accrual_partial_payment_reversal_and_cancel_are_balanced(): void {
        $this->travelTo(now()->setDate(2026, 12, 10));
        $head = ExpenseHead::create(['code'=>'EXP-TEST','name'=>'Test Expense','is_active'=>true]);
        $vendor = Vendor::create(['code'=>'VND-TEST','name'=>'Test Vendor','is_active'=>true]);
        $service = app(ExpenseLedgerService::class);
        $expense = $service->recordExpense(['expense_date'=>'2026-12-10','expense_head_id'=>$head->id,'vendor_id'=>$vendor->id,'amount'=>1000,'narration'=>'Invoice'], null);
        $this->assertSame('EXP-20260001', $expense->expense_number);
        $voucher = $service->recordPaymentVoucher($expense, ['payment_date'=>'2026-12-10','amount'=>400,'payment_method'=>'cash'], null);
        $this->assertSame('PV-20260001', $voucher->voucher_number);
        $this->assertSame('partially_paid', $expense->fresh()->status);
        try { $service->recordPaymentVoucher($expense, ['payment_date'=>'2026-12-10','amount'=>601,'payment_method'=>'cash'], null); $this->fail('Overpayment accepted'); } catch (ValidationException) {}
        $this->assertSame(400, $expense->fresh()->paid_amount);
        $service->cancelVoucher($voucher, null);
        $this->assertSame('unpaid', $expense->fresh()->status);
        $service->cancelExpense($expense, null);
        $this->assertSame('cancelled', $expense->fresh()->status);
        foreach (JournalEntry::with('lines')->get() as $entry) $this->assertSame($entry->lines->sum('debit'), $entry->lines->sum('credit'));
        $this->assertCount(4, JournalEntry::all());
    }
    public function test_full_payment_and_cancellation_do_not_duplicate_postings(): void {
        $head=ExpenseHead::create(['code'=>'EXP-OTHER','name'=>'Other Expense','is_active'=>true]);
        $vendor=Vendor::create(['code'=>'VND-OTHER','name'=>'Other Vendor','is_active'=>true]);
        $accountId=$vendor->ledger_account_id;
        $vendor->update(['name'=>'Updated Vendor']);
        $this->assertSame($accountId,$vendor->fresh()->ledger_account_id);
        $this->assertSame('Vendor Payable - Updated Vendor',$vendor->fresh()->ledgerAccount->name);
        $service=app(ExpenseLedgerService::class);
        $expense=$service->recordExpense(['expense_date'=>now()->toDateString(),'expense_head_id'=>$head->id,'vendor_id'=>$vendor->id,'amount'=>100,'narration'=>'Invoice'],null);
        $voucher=$service->recordPaymentVoucher($expense,['payment_date'=>now()->toDateString(),'amount'=>100,'payment_method'=>'cash'],null);
        $this->assertSame('paid',$expense->fresh()->status);
        try { $service->cancelExpense($expense,null); $this->fail('Paid expense was cancelled.'); } catch (ValidationException) {}
        $service->cancelVoucher($voucher,null);
        try { $service->cancelVoucher($voucher,null); $this->fail('Duplicate reversal was accepted.'); } catch (ValidationException) {}
        $this->assertSame(0,$expense->fresh()->paid_amount);
        $this->assertCount(3,JournalEntry::all());
    }
}

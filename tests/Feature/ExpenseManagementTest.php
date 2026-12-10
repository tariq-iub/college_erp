<?php
namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\MenuSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Modules\DataLibrary\Models\ExpenseHead;
use Modules\FinanceAccounting\Models\{Bank, Expense, PaymentVoucher, Vendor};
use Modules\IdentityAccess\Models\Role;
use Tests\TestCase;

class ExpenseManagementTest extends TestCase {
    use RefreshDatabase;
    public function test_http_workflow_validation_pdf_and_permissions(): void {
        $this->seed(MenuSeeder::class);
        $this->get(route('finance.expenses.index'))->assertRedirect(route('login'));
        $this->actingAs(User::factory()->create())->get(route('finance.expenses.index'))->assertForbidden();
        $role=Role::firstOrCreate(['slug'=>config('rbac.super_admin_slug')],['name'=>'Super Admin','is_active'=>true]);
        $user=User::factory()->create(); $user->roles()->attach($role); $this->actingAs($user);
        $head=ExpenseHead::create(['code'=>'EXP-HTTP','name'=>'Electricity Expense','category'=>'Utilities','is_active'=>true]);
        $this->post(route('finance.vendors.store'),['code'=>'VND-HTTP','name'=>'Example Vendor','is_active'=>1])->assertSessionHasNoErrors();
        $vendor=Vendor::where('code','VND-HTTP')->firstOrFail();
        $this->assertDatabaseHas('ledger_accounts',['id'=>$vendor->ledger_account_id,'type'=>'liability','name'=>'Vendor Payable - Example Vendor']);
        $this->get(route('finance.vendors.index'))->assertOk()->assertSee('Example Vendor');
        $this->get(route('finance.expenses.create'))->assertOk()->assertSee('Electricity Expense')->assertSee('Example Vendor');
        $payload=['expense_date'=>'2026-12-10','expense_head_id'=>$head->id,'vendor_id'=>$vendor->id,'amount'=>1000,'narration'=>'Power bill'];
        $this->post(route('finance.expenses.store'),$payload)->assertSessionHasNoErrors()->assertRedirect();
        $expense=Expense::firstOrFail();
        $this->get(route('finance.expenses.index',['search'=>'Power','status'=>'unpaid']))->assertOk()->assertSee($expense->expense_number);
        $this->get(route('finance.expenses.show',$expense))->assertOk()->assertSee('Power bill')->assertSee('Linked Journal Entries');
        $this->post(route('finance.expenses.vouchers.store',$expense),['payment_date'=>'2026-12-10','amount'=>500,'payment_method'=>'bank_transfer'])->assertSessionHasErrors('bank_id');
        $bank=Bank::create(['bank_name'=>'Example Bank','branch_code'=>'01','account_title'=>'College','account_number'=>'TEST-123','is_active'=>true]);
        $this->post(route('finance.expenses.vouchers.store',$expense),['payment_date'=>'2026-12-10','amount'=>'10.5','payment_method'=>'cash'])->assertSessionHasErrors('amount');
        $this->post(route('finance.expenses.vouchers.store',$expense),['payment_date'=>'2026-12-10','amount'=>1001,'payment_method'=>'bank_transfer','bank_id'=>$bank->id])->assertSessionHasErrors('amount');
        $this->post(route('finance.expenses.vouchers.store',$expense),['payment_date'=>'2026-12-10','amount'=>400,'payment_method'=>'cash'])->assertSessionHasNoErrors();
        $voucher=PaymentVoucher::firstOrFail();
        $this->assertSame(400,$expense->fresh()->paid_amount);
        $this->get(route('finance.expenses.show',$expense))->assertOk()->assertSee($voucher->voucher_number)->assertSee('600');
        $this->get(route('finance.expenses.vouchers.print',$voucher))->assertOk()->assertSee('Example Vendor')->assertSee('Four Hundred');
        $pdf=$this->get(route('finance.expenses.vouchers.download-pdf',$voucher))->assertOk()->assertHeader('content-type','application/pdf');
        $this->assertStringStartsWith('%PDF-',$pdf->getContent());
        $this->assertSame(1,preg_match_all('~/Type\s*/Page\b~',$pdf->getContent()));
        $this->post(route('finance.expenses.vouchers.cancel',$voucher))->assertSessionHasNoErrors();
        $this->assertSame(0,$expense->fresh()->paid_amount);
        $this->post(route('finance.expenses.cancel',$expense))->assertSessionHasNoErrors();
        $this->assertSame('cancelled',$expense->fresh()->status);
        $this->get(route('finance.expenses.index',['status'=>'cancelled']))->assertOk()->assertSee($expense->expense_number);
    }
}

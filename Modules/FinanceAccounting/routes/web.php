<?php

use Illuminate\Support\Facades\Route;
use Modules\FinanceAccounting\Http\Controllers\FeeChallanController;
use Modules\FinanceAccounting\Http\Controllers\BankController;
use Modules\FinanceAccounting\Http\Controllers\FeeClearanceController;
use Modules\FinanceAccounting\Http\Controllers\FinanceOverviewController;
use Modules\FinanceAccounting\Http\Controllers\SemesterBillingController;
use Modules\FinanceAccounting\Http\Controllers\SemesterFeeController;
use Modules\FinanceAccounting\Http\Controllers\StudentLedgerController;
use Modules\FinanceAccounting\Http\Controllers\VendorController;
use Modules\FinanceAccounting\Http\Controllers\ExpenseController;
use Modules\FinanceAccounting\Http\Controllers\PaymentVoucherController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('finance')->name('finance.')->group(function () {
    Route::get('/', FinanceOverviewController::class)->name('index');
    Route::post('vendors/{id}/restore', [VendorController::class, 'restore'])->name('vendors.restore');
    Route::resource('vendors', VendorController::class)->except('show');
    Route::get('expenses', [ExpenseController::class, 'index'])->name('expenses.index');
    Route::get('expenses/create', [ExpenseController::class, 'create'])->name('expenses.create');
    Route::post('expenses', [ExpenseController::class, 'store'])->name('expenses.store');
    Route::get('expenses/{expense}', [ExpenseController::class, 'show'])->name('expenses.show');
    Route::post('expenses/{expense}/cancel', [ExpenseController::class, 'cancel'])->name('expenses.cancel');
    Route::post('expenses/{expense}/vouchers', [PaymentVoucherController::class, 'store'])->name('expenses.vouchers.store');
    Route::post('payment-vouchers/{voucher}/cancel', [PaymentVoucherController::class, 'cancel'])->name('expenses.vouchers.cancel');
    Route::get('payment-vouchers/{voucher}/print', [PaymentVoucherController::class, 'print'])->name('expenses.vouchers.print');
    Route::get('payment-vouchers/{voucher}/download-pdf', [PaymentVoucherController::class, 'download'])->name('expenses.vouchers.download-pdf');
    Route::get('ledgers', [StudentLedgerController::class, 'index'])->name('ledgers.index');
    Route::get('ledgers/{registration}', [StudentLedgerController::class, 'show'])->name('ledgers.show');
    Route::post('ledgers/{registration}/charges', [StudentLedgerController::class, 'charge'])->name('ledgers.charges.store');
    Route::post('ledgers/{registration}/charges/template', [StudentLedgerController::class, 'templateCharge'])->name('ledgers.charges.template');
    Route::post('ledgers/{registration}/discounts', [StudentLedgerController::class, 'discount'])->name('ledgers.discounts.store');
    Route::post('ledgers/{registration}/challans', [StudentLedgerController::class, 'challan'])->name('ledgers.challans.store');
    Route::get('ledgers/{registration}/challans/{challan}/payment', [StudentLedgerController::class, 'payment'])->name('ledgers.challans.payment');
    Route::post('ledgers/{registration}/challans/{challan}/pay', [StudentLedgerController::class, 'pay'])->name('ledgers.challans.pay');
    Route::post('ledgers/{registration}/challans/{challan}/cancel', [StudentLedgerController::class, 'cancel'])->name('ledgers.challans.cancel');
    Route::prefix('semester-fees')->name('semester-fees.')->whereNumber('program')->group(function () {
        Route::get('/', [SemesterFeeController::class, 'index'])->name('index');
        Route::put('late-fines', [SemesterFeeController::class, 'fines'])->name('fines');
        Route::get('{program}/edit', [SemesterFeeController::class, 'edit'])->name('edit');
        Route::put('{program}', [SemesterFeeController::class, 'update'])->name('update');
        Route::post('{program}/copy', [SemesterFeeController::class, 'copy'])->name('copy');
    });
    Route::prefix('semester-billing')->name('semester-billing.')->whereNumber(['program', 'semester', 'bill'])->group(function () {
        Route::get('/', [SemesterBillingController::class, 'index'])->name('index');
        Route::get('bills/{bill}/reverse', [SemesterBillingController::class, 'reversal'])->name('reversal');
        Route::post('bills/{bill}/reverse', [SemesterBillingController::class, 'reverse'])->name('reverse');
        Route::get('{program}/{semester}', [SemesterBillingController::class, 'show'])->name('show');
        Route::post('{program}/{semester}', [SemesterBillingController::class, 'store'])->name('store');
    });
    Route::prefix('clearance')->name('clearance.')->whereNumber(['registration', 'override'])->group(function () {
        Route::get('/', [FeeClearanceController::class, 'index'])->name('index');
        Route::put('policy', [FeeClearanceController::class, 'policy'])->name('policy');
        Route::get('{registration}', [FeeClearanceController::class, 'show'])->name('show');
        Route::post('{registration}/overrides', [FeeClearanceController::class, 'grant'])->name('grant');
        Route::delete('{registration}/overrides/{override}', [FeeClearanceController::class, 'revoke'])->name('revoke');
    });
    Route::post('banks/{id}/restore', [BankController::class, 'restore'])->name('banks.restore');
    Route::patch('banks/{bank}/status', [BankController::class, 'status'])->name('banks.status');
    Route::resource('banks', BankController::class);
});

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->group(function () {
        // 3. Fee Challans & Printable Voucher
        Route::get('challans/{challan}/print', [FeeChallanController::class, 'print'])
            ->name('challans.print');
        Route::get('challans/{challan}/download-pdf', [FeeChallanController::class, 'downloadPdf'])
            ->name('challans.download-pdf');
        Route::resource('challans', FeeChallanController::class)
            ->only(['index', 'show', 'destroy']);

    });

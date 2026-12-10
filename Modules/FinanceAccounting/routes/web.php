<?php

use Illuminate\Support\Facades\Route;
use Modules\FinanceAccounting\Http\Controllers\FeeChallanController;
use Modules\FinanceAccounting\Http\Controllers\FeePaymentController;
use Modules\FinanceAccounting\Http\Controllers\BankController;
use Modules\FinanceAccounting\Http\Controllers\StudentLedgerController;
use Modules\FinanceAccounting\Http\Controllers\VendorController;
use Modules\FinanceAccounting\Http\Controllers\ExpenseController;
use Modules\FinanceAccounting\Http\Controllers\PaymentVoucherController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('finance')->name('finance.')->group(function () {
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
    Route::post('ledgers/{registration}/challans/{challan}/pay', [StudentLedgerController::class, 'pay'])->name('ledgers.challans.pay');
    Route::post('ledgers/{registration}/challans/{challan}/cancel', [StudentLedgerController::class, 'cancel'])->name('ledgers.challans.cancel');
    Route::post('banks/{id}/restore', [BankController::class, 'restore'])->name('banks.restore');
    Route::patch('banks/{bank}/status', [BankController::class, 'status'])->name('banks.status');
    Route::resource('banks', BankController::class);
});

Route::middleware(['auth', 'active.user'])
    ->group(function () {
        // 3. Fee Challans & Printable Voucher
        Route::get('challans/{challan}/print', [FeeChallanController::class, 'print'])
            ->name('challans.print');
        Route::get('challans/{challan}/download-pdf', [FeeChallanController::class, 'downloadPdf'])
            ->name('challans.download-pdf');
        Route::resource('challans', FeeChallanController::class)
            ->only(['index', 'show', 'destroy']);

        // 4. Fee Payments & Receipts
        Route::get('payments/{payment}/receipt', [FeePaymentController::class, 'receipt'])
            ->name('payments.receipt');
        Route::resource('payments', FeePaymentController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);
    });

<?php

use Illuminate\Support\Facades\Route;
use Modules\FinanceAccounting\Http\Controllers\FeePackageController;
use Modules\FinanceAccounting\Http\Controllers\FeeInstallmentController;
use Modules\FinanceAccounting\Http\Controllers\FeeChallanController;
use Modules\FinanceAccounting\Http\Controllers\FeePaymentController;
use Modules\FinanceAccounting\Http\Controllers\BankController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('finance')->name('finance.')->group(function () {
    Route::post('banks/{id}/restore', [BankController::class, 'restore'])->name('banks.restore');
    Route::patch('banks/{bank}/status', [BankController::class, 'status'])->name('banks.status');
    Route::resource('banks', BankController::class);
});

Route::middleware(['auth', 'active.user'])
    ->group(function () {
        // 1. Student Program Registration + Fee Package Assignment
        Route::get('enrollments/session-program-fee/{sessionProgram}', [FeePackageController::class, 'getProgramFeeTemplate'])
            ->name('enrollments.program-fee');
        Route::resource('enrollments', FeePackageController::class)->except('destroy');

        // 2. Fee Installments
        Route::get('fee-packages/{package}/installments', [FeeInstallmentController::class, 'index'])
            ->name('installments.index');
        Route::post('fee-packages/{package}/installments', [FeeInstallmentController::class, 'store'])
            ->name('installments.store');

        // 3. Fee Challans & Printable Voucher
        Route::get('challans/{challan}/print', [FeeChallanController::class, 'print'])
            ->name('challans.print');
        Route::get('challans/{challan}/download-pdf', [FeeChallanController::class, 'downloadPdf'])
            ->name('challans.download-pdf');
        Route::resource('challans', FeeChallanController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);

        // 4. Fee Payments & Receipts
        Route::get('payments/{payment}/receipt', [FeePaymentController::class, 'receipt'])
            ->name('payments.receipt');
        Route::resource('payments', FeePaymentController::class)
            ->only(['index', 'create', 'store', 'show', 'destroy']);
    });

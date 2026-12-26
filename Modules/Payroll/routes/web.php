<?php

use Illuminate\Support\Facades\Route;
use Modules\Payroll\Http\Controllers\MyPayslipController;
use Modules\Payroll\Http\Controllers\PayrollApprovalController;
use Modules\Payroll\Http\Controllers\PayrollController;
use Modules\Payroll\Http\Controllers\SalaryController;

Route::middleware(['auth', 'active.user', 'menu.access'])->whereNumber(['run', 'payslip', 'payment', 'employee', 'component'])->group(function () {
    Route::prefix('payroll')->name('payroll.')->group(function () {
        Route::controller(PayrollController::class)->name('runs.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::get('{run}', 'show')->name('show');
            Route::delete('{run}', 'destroy')->name('destroy');
            Route::post('{run}/missing', 'addMissing')->name('missing');
            Route::get('{run}/register', 'register')->name('register');
            Route::get('{run}/payslips/{payslip}/edit', 'edit')->name('payslips.edit');
            Route::put('{run}/payslips/{payslip}', 'update')->name('payslips.update');
            Route::delete('{run}/payslips/{payslip}', 'remove')->name('payslips.destroy');
            Route::get('{run}/payslips/{payslip}/print', 'print')->name('payslips.print');
        });
        Route::controller(PayrollApprovalController::class)->name('approval.')->group(function () {
            Route::post('{run}/approval', 'store')->name('store');
            Route::delete('{run}/approval', 'destroy')->name('destroy');
            Route::post('{run}/payments', 'pay')->name('pay');
            Route::post('{run}/deductions', 'payDeductions')->name('deductions');
            Route::delete('{run}/payments/{payment}', 'reverse')->name('reverse');
        });
    });
    Route::prefix('employee-salaries')->name('payroll.salaries.')->controller(SalaryController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('components', 'storeComponent')->name('components.store');
        Route::patch('components/{component}', 'toggleComponent')->name('components.toggle');
        Route::get('{employee}', 'edit')->name('edit');
        Route::put('{employee}', 'update')->name('update');
    });
    Route::prefix('my-payslips')->name('payroll.my.')->controller(MyPayslipController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{payslip}/pdf', 'pdf')->name('pdf');
    });
});

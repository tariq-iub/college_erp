<?php

use Illuminate\Support\Facades\Route;
use Modules\BankReconciliation\Http\Controllers\BankReconciliationController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('finance/bank-reconciliation')->name('bank-reconciliation.')->whereNumber(['statement', 'line'])->controller(BankReconciliationController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
    Route::get('format', 'sample')->name('format');
    Route::get('{statement}', 'show')->name('show');
    Route::delete('{statement}', 'destroy')->name('destroy');
    Route::post('{statement}/import', 'import')->name('import');
    Route::post('{statement}/auto-match', 'autoMatch')->name('auto-match');
    Route::post('{statement}/close', 'close')->name('close');
    Route::post('{statement}/reopen', 'reopen')->name('reopen');
    Route::post('{statement}/lines', 'addLine')->name('lines.store');
    Route::delete('{statement}/lines', 'clear')->name('lines.clear');
    Route::delete('{statement}/lines/{line}', 'removeLine')->name('lines.destroy');
    Route::post('{statement}/lines/{line}/match', 'match')->name('lines.match');
    Route::delete('{statement}/lines/{line}/match', 'unmatch')->name('lines.unmatch');
    Route::post('{statement}/lines/{line}/post', 'post')->name('lines.post');
    Route::put('{statement}/lines/{line}/note', 'note')->name('lines.note');
});

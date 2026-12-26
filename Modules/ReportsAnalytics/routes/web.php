<?php

use Illuminate\Support\Facades\Route;
use Modules\ReportsAnalytics\Http\Controllers\ReportController;

Route::middleware(['auth', 'active.user', 'menu.access'])->controller(ReportController::class)->group(function () {
    Route::get('reports', 'index')->name('reports.index');
    // Not named reports.*, because existing roles have that pattern and must not gain these details.
    Route::prefix('reports/academic')->name('academic-reports.')->group(function () {
        Route::get('strength', 'strength')->name('strength');
        Route::get('registration-return', 'registrationReturn')->name('registration-return');
        Route::get('attendance', 'attendance')->name('attendance');
        Route::get('results', 'results')->name('results');
    });
    Route::prefix('reports/financial')->name('financial-reports.')->group(function () {
        Route::get('defaulters', 'defaulters')->name('defaulters');
        Route::get('collections', 'collections')->name('collections');
        Route::get('income', 'income')->name('income');
        Route::get('trial-balance', 'trialBalance')->name('trial-balance');
    });
});

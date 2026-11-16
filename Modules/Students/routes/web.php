<?php

use Illuminate\Support\Facades\Route;
use Modules\Students\Http\Controllers\StudentWizardController;
use Modules\Students\Http\Controllers\StudentDirectoryController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('students')
    ->name('students.')
    ->group(function () {

        Route::get('/', [StudentDirectoryController::class, 'index'])->name('wizard.index');
        Route::get('/create', [StudentWizardController::class, 'index'])->name('wizard.create');

        // AJAX Step Handlers
        Route::post('/wizard/step-1', [StudentWizardController::class, 'storeStep1'])->name('wizard.step1');
        Route::post('/wizard/step-2', [StudentWizardController::class, 'storeStep2'])->name('wizard.step2');
        Route::post('/wizard/step-3', [StudentWizardController::class, 'storeStep3'])->name('wizard.step3');

    });

<?php

use Illuminate\Support\Facades\Route;
use Modules\Students\Http\Controllers\StudentWizardController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('students')
    ->name('students.')
    ->group(function () {

        // Show Wizard Page (URL: /students/create-wizard)
        Route::get('/create-wizard', [StudentWizardController::class, 'index'])->name('wizard.create');

        // AJAX Step Handlers
        Route::post('/wizard/step-1', [StudentWizardController::class, 'storeStep1'])->name('wizard.step1');
        Route::post('/wizard/step-2', [StudentWizardController::class, 'storeStep2'])->name('wizard.step2');
        Route::post('/wizard/step-3', [StudentWizardController::class, 'storeStep3'])->name('wizard.step3');

    });

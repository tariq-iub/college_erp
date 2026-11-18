<?php

use Illuminate\Support\Facades\Route;
use Modules\Students\Http\Controllers\StudentDirectoryController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('students')
    ->name('students.')
    ->group(function () {

        // Route::get('/', [StudentDirectoryController::class, 'index'])->name('wizard.index');
        Route::get('/', [StudentDirectoryController::class, 'index'])->name('index');
        Route::get('/create', [StudentDirectoryController::class, 'create'])->name('wizard.create');
        Route::get('/{id}/edit', [StudentDirectoryController::class, 'edit'])->name('edit');
        Route::get('/{id}', [StudentDirectoryController::class, 'show'])->name('show');
        Route::delete('/{id}', [StudentDirectoryController::class, 'destroy'])->name('destroy');

        // AJAX Step Handlers
        Route::post('/wizard/step-1', [StudentDirectoryController::class, 'storeStep1'])->name('wizard.step1');
        Route::post('/wizard/step-2', [StudentDirectoryController::class, 'storeStep2'])->name('wizard.step2');
        Route::post('/wizard/step-3', [StudentDirectoryController::class, 'storeStep3'])->name('wizard.step3');

    });

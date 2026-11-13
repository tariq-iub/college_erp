<?php

use Illuminate\Support\Facades\Route;
use Modules\Academics\Http\Controllers\AcademicMasterController;
use Modules\Academics\Http\Controllers\AcademicSessionController;
use Modules\Academics\Http\Controllers\FeeTemplateController;
use Modules\Academics\Http\Controllers\SessionProgramController;
use Modules\Academics\Http\Controllers\UniversityController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('universities', UniversityController::class)
    ->except('show');

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('sessions', AcademicSessionController::class)
    ->parameters(['sessions' => 'academicSession']);

// Full resource including show (matches create, edit, index, show blade files)
Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('session-programs', SessionProgramController::class);


// Restore soft deleted session
Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::post('/sessions/{id}/restore', [AcademicSessionController::class, 'restore'])->name('sessions.restore');
    Route::delete('/sessions/{id}/force-delete', [AcademicSessionController::class, 'forceDelete'])->name('sessions.force-delete');
});

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('academics')
    ->name('academics.')
    ->group(function () {
        foreach (['levels', 'faculties', 'fee-heads', 'programs'] as $kind) {
            Route::get($kind, [AcademicMasterController::class, 'index'])->defaults('kind', $kind)->name("$kind.index");
            Route::get("$kind/create", [AcademicMasterController::class, 'create'])->defaults('kind', $kind)->name("$kind.create");
            Route::post($kind, [AcademicMasterController::class, 'store'])->defaults('kind', $kind)->name("$kind.store");
            Route::get("$kind/{id}/edit", [AcademicMasterController::class, 'edit'])->defaults('kind', $kind)->name("$kind.edit");
            Route::put("$kind/{id}", [AcademicMasterController::class, 'update'])->defaults('kind', $kind)->name("$kind.update");
            Route::delete("$kind/{id}", [AcademicMasterController::class, 'destroy'])->defaults('kind', $kind)->name("$kind.destroy");
        }

        Route::resource('fee-templates', FeeTemplateController::class)->parameters(['fee-templates' => 'feeTemplate']);
        Route::post('fee-templates/{feeTemplate}/heads', [FeeTemplateController::class, 'storeHead'])->name('fee-templates.heads.store');
        Route::put('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'updateHead'])->name('fee-templates.heads.update');
        Route::delete('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'destroyHead'])->name('fee-templates.heads.destroy');
    });

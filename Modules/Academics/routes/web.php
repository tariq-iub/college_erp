<?php

use Illuminate\Support\Facades\Route;
use Modules\DataLibrary\Http\Controllers\AcademicMasterController;
use Modules\Academics\Http\Controllers\AcademicSessionController;
use Modules\DataLibrary\Http\Controllers\FeeTemplateController;
use Modules\Academics\Http\Controllers\SessionProgramController;
use Modules\DataLibrary\Http\Controllers\UniversityController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('sessions', AcademicSessionController::class)
    ->parameters(['sessions' => 'academicSession']);

// Full resource including show (matches create, edit, index, show blade files)
Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('session-programs', SessionProgramController::class);


// Restore soft deleted session
Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::post('/session-programs/{id}/restore', [SessionProgramController::class, 'restore'])->name('session-programs.restore');
    Route::post('/sessions/{id}/restore', [AcademicSessionController::class, 'restore'])->name('sessions.restore');
    Route::delete('/sessions/{id}/force-delete', [AcademicSessionController::class, 'forceDelete'])->name('sessions.force-delete');
});

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('academics')
    ->name('academics.')
    ->group(function () {
        foreach (['levels', 'faculties', 'programs'] as $kind) {
            Route::get($kind, [AcademicMasterController::class, 'index'])->defaults('kind', $kind)->name("$kind.index");
            Route::get("$kind/create", [AcademicMasterController::class, 'create'])->defaults('kind', $kind)->name("$kind.create");
            Route::post($kind, [AcademicMasterController::class, 'store'])->defaults('kind', $kind)->name("$kind.store");
            Route::get("$kind/{id}/edit", [AcademicMasterController::class, 'edit'])->defaults('kind', $kind)->name("$kind.edit");
            Route::put("$kind/{id}", [AcademicMasterController::class, 'update'])->defaults('kind', $kind)->name("$kind.update");
            Route::delete("$kind/{id}", [AcademicMasterController::class, 'destroy'])->defaults('kind', $kind)->name("$kind.destroy");
            Route::post("$kind/{id}/restore", [AcademicMasterController::class, 'restore'])->defaults('kind', $kind)->name("$kind.restore");
        }
    });

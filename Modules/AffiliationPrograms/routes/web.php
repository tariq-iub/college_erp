<?php

use Illuminate\Support\Facades\Route;
use Modules\AffiliationPrograms\Http\Controllers\AcademicMasterController;
use Modules\AffiliationPrograms\Http\Controllers\AcademicSessionController;
use Modules\AffiliationPrograms\Http\Controllers\AffiliationProgramsController;
use Modules\AffiliationPrograms\Http\Controllers\CurriculumController;
use Modules\AffiliationPrograms\Http\Controllers\FeeTemplateController;
use Modules\AffiliationPrograms\Http\Controllers\SessionProgramController;
use Modules\AffiliationPrograms\Http\Controllers\UniversityController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('affiliation-programs')
    ->name('affiliation-programs.')
    ->group(function () {
        Route::get('/', [AffiliationProgramsController::class, 'index'])->name('index');
        Route::post('/affiliations', [AffiliationProgramsController::class, 'storeAffiliation'])->name('affiliations.store');
        Route::post('/programs', [AffiliationProgramsController::class, 'storeProgram'])->name('programs.store');
        Route::post('/versions', [AffiliationProgramsController::class, 'storeVersion'])->name('versions.store');
        Route::get('/versions/{version}/edit', [AffiliationProgramsController::class, 'editVersion'])->name('versions.edit');
        Route::put('/versions/{version}', [AffiliationProgramsController::class, 'updateVersion'])->name('versions.update');
        Route::get('/versions/{version}/curriculum', [CurriculumController::class, 'show'])->name('curriculum.show');
        Route::put('/versions/{version}/curriculum', [CurriculumController::class, 'update'])->name('curriculum.update');
        Route::post('/versions/{version}/publish', [AffiliationProgramsController::class, 'publishVersion'])->name('versions.publish');
    });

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
Route::post('/sessions/{id}/restore', [AcademicSessionController::class, 'restore'])
    ->name('sessions.restore');

// Permanently delete session
Route::delete('/sessions/{id}/force-delete', [AcademicSessionController::class, 'forceDelete'])
    ->name('sessions.force-delete');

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
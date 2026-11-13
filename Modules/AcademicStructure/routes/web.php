<?php

use Illuminate\Support\Facades\Route;
use Modules\AcademicStructure\Http\Controllers\AcademicStructureController;
use Modules\AffiliationPrograms\Http\Controllers\AcademicSessionController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('academic-structure')
    ->name('academic-structure.')
    ->group(function () {

        // Academic Structure
        Route::get('/', [AcademicStructureController::class, 'index'])
            ->name('index');

        Route::post('/years', [AcademicStructureController::class, 'storeYear'])
            ->name('years.store');

        Route::post('/cohorts', [AcademicStructureController::class, 'storeCohort'])
            ->name('cohorts.store');

        Route::get('/cohorts/{cohort}', [AcademicStructureController::class, 'showCohort'])
            ->name('cohorts.show');

        Route::post('/cohorts/{cohort}/semesters', [AcademicStructureController::class, 'storeSemester'])
            ->name('semesters.store');

        Route::put('/cohorts/{cohort}/semesters/{schedule}', [AcademicStructureController::class, 'updateSemester'])
            ->name('semesters.update');


    });

<?php

use Illuminate\Support\Facades\Route;
use Modules\AcademicStructure\Http\Controllers\AcademicStructureController;
use Modules\AcademicStructure\Http\Controllers\AcademicSessionController;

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


        // Academic Sessions CRUD
       // Route::resource('sessions', AcademicSessionController::class);
       Route::resource('sessions', AcademicSessionController::class)
    ->parameters(['sessions' => 'academicSession']);

        // Restore soft deleted session
        Route::post('/sessions/{id}/restore', [AcademicSessionController::class, 'restore'])
            ->name('sessions.restore');

        // Permanently delete session
        Route::delete('/sessions/{id}/force-delete', [AcademicSessionController::class, 'forceDelete'])
            ->name('sessions.force-delete');
    });

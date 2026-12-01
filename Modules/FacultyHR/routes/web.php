<?php

use Illuminate\Support\Facades\Route;
use Modules\FacultyHR\Http\Controllers\EmployeeController;
use Modules\FacultyHR\Http\Controllers\DesignationController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->group(function () {
        Route::post('designations/{id}/restore', [DesignationController::class, 'restore'])->name('designations.restore');
        Route::post('facultyhr/{id}/restore', [EmployeeController::class, 'restore'])->name('facultyhr.restore');
        // Specific sub-resources must come BEFORE the wildcard {faculty} resource
        Route::resource('designations', DesignationController::class)
            ->except(['show']);

        Route::resource('facultyhr', EmployeeController::class)
            ->parameters(['facultyhr' => 'employee']);
    });

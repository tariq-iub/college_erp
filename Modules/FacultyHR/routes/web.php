<?php

use Illuminate\Support\Facades\Route;
use Modules\FacultyHR\Http\Controllers\EmployeeController;
use Modules\FacultyHR\Http\Controllers\DesignationController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->group(function () {
        // Specific sub-resources must come BEFORE the wildcard {faculty} resource
        Route::resource('designations', DesignationController::class)
            ->except(['show']);

        Route::resource('facultyhr', EmployeeController::class)
            ->parameters(['facultyhr' => 'employee']);
    });
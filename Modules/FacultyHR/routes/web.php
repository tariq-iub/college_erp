<?php

use Illuminate\Support\Facades\Route;
use Modules\FacultyHR\Http\Controllers\EmployeeController;
use Modules\FacultyHR\Http\Controllers\AttendanceController;
use Modules\FacultyHR\Http\Controllers\BiometricDeviceController;

Route::middleware(['auth', 'active.user'])->post('my-attendance', [AttendanceController::class, 'self'])->name('attendance.self');

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->group(function () {
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/sync', [AttendanceController::class, 'sync'])->name('attendance.sync');
        Route::post('attendance/import', [AttendanceController::class, 'import'])->name('attendance.import');
        Route::get('attendance/devices', [BiometricDeviceController::class, 'index'])->name('attendance.devices.index');
        Route::post('attendance/devices', [BiometricDeviceController::class, 'store'])->name('attendance.devices.store');
        Route::get('attendance/devices/{device}/edit', [BiometricDeviceController::class, 'edit'])->name('attendance.devices.edit');
        Route::put('attendance/devices/{device}', [BiometricDeviceController::class, 'update'])->name('attendance.devices.update');
        Route::post('facultyhr/{id}/restore', [EmployeeController::class, 'restore'])->name('facultyhr.restore');
        Route::resource('facultyhr', EmployeeController::class)
            ->parameters(['facultyhr' => 'employee']);
    });

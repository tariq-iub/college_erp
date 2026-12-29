<?php

use Illuminate\Support\Facades\Route;
use Modules\FacultyHR\Http\Controllers\EmployeeController;
use Modules\FacultyHR\Http\Controllers\EmployeeDocumentController;
use Modules\FacultyHR\Http\Controllers\EmployeeLoginController;
use Modules\FacultyHR\Http\Controllers\EmployeePhotoController;
use Modules\FacultyHR\Http\Controllers\AttendanceController;
use Modules\FacultyHR\Http\Controllers\BiometricDeviceController;
use Modules\FacultyHR\Http\Controllers\LeaveController;
use Modules\FacultyHR\Http\Controllers\MyLeaveController;

Route::middleware(['auth', 'active.user'])->post('my-attendance', [AttendanceController::class, 'self'])->name('attendance.self');

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->group(function () {
        Route::prefix('leave')->name('leave.requests.')->whereNumber(['leave', 'type'])->controller(LeaveController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::post('types', 'saveType')->name('types.store');
            Route::put('types/{type}', 'saveType')->name('types.update');
            Route::get('{leave}', 'show')->name('show');
            Route::post('{leave}/approve', 'approve')->name('approve');
            Route::post('{leave}/refuse', 'refuse')->name('refuse');
        });
        Route::prefix('my-leave')->name('leave.my.')->whereNumber('leave')->controller(MyLeaveController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::delete('{leave}', 'destroy')->name('destroy');
        });
        Route::get('attendance', [AttendanceController::class, 'index'])->name('attendance.index');
        Route::post('attendance/sync', [AttendanceController::class, 'sync'])->name('attendance.sync');
        Route::post('attendance/import', [AttendanceController::class, 'import'])->name('attendance.import');
        Route::get('attendance/devices', [BiometricDeviceController::class, 'index'])->name('attendance.devices.index');
        Route::post('attendance/devices', [BiometricDeviceController::class, 'store'])->name('attendance.devices.store');
        Route::get('attendance/devices/{device}/edit', [BiometricDeviceController::class, 'edit'])->name('attendance.devices.edit');
        Route::put('attendance/devices/{device}', [BiometricDeviceController::class, 'update'])->name('attendance.devices.update');
        Route::post('hr/{id}/restore', [EmployeeController::class, 'restore'])->name('facultyhr.restore');
        Route::post('hr/{employee}/login', [EmployeeLoginController::class, 'store'])->name('facultyhr.login.store');
        Route::post('hr/{employee}/photo', [EmployeePhotoController::class, 'store'])->name('facultyhr.photo.store');
        Route::delete('hr/{employee}/photo', [EmployeePhotoController::class, 'destroy'])->name('facultyhr.photo.destroy');
        Route::prefix('hr/{employee}/documents')->name('facultyhr.documents.')->whereNumber(['type', 'document'])->controller(EmployeeDocumentController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('{type}', 'store')->name('store');
            Route::get('file/{document}', 'show')->name('show');
            Route::delete('file/{document}', 'destroy')->name('destroy');
        });
        Route::resource('hr', EmployeeController::class)
            ->names(['index' => 'facultyhr.index', 'create' => 'facultyhr.create', 'store' => 'facultyhr.store', 'show' => 'facultyhr.show', 'edit' => 'facultyhr.edit', 'update' => 'facultyhr.update', 'destroy' => 'facultyhr.destroy'])
            ->parameters(['hr' => 'employee']);
    });

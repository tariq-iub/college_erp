<?php

use Illuminate\Support\Facades\Route;
use Modules\Certificates\Http\Controllers\CertificateController;
use Modules\Certificates\Http\Controllers\CertificateTypeController;
use Modules\Certificates\Http\Controllers\StudentCertificateController;
use Modules\Certificates\Http\Controllers\StudentClearanceController;

Route::middleware(['auth', 'active.user', 'menu.access'])->whereNumber(['certificate', 'type', 'department', 'registration', 'program'])->group(function () {
    Route::prefix('certificates')->name('certificates.issued.')->controller(CertificateController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('students/{registration}/create', 'create')->name('create');
        Route::post('students/{registration}', 'store')->name('store');
        Route::get('{certificate}', 'show')->name('show');
        Route::post('{certificate}/issue', 'issue')->name('issue');
        Route::post('{certificate}/reject', 'reject')->name('reject');
        Route::post('{certificate}/cancel', 'revoke')->name('revoke');
        Route::get('{certificate}/print', 'print')->name('print');
    });
    Route::prefix('student-clearance')->name('certificates.students.')->controller(StudentClearanceController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{registration}', 'show')->name('show');
        Route::put('{registration}/departments/{department}', 'clear')->name('clear');
        Route::delete('{registration}/departments/{department}', 'undo')->name('undo');
        Route::get('programs/{program}/id-cards', 'programCards')->name('program-cards');
        Route::get('{registration}/id-card', 'card')->name('card');
    });
    Route::prefix('certificate-types')->name('certificates.types.')->controller(CertificateTypeController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'form')->name('create');
        Route::post('/', 'save')->name('store');
        Route::get('{type}/edit', 'form')->name('edit');
        Route::put('{type}', 'save')->name('update');
        Route::post('departments', 'storeDepartment')->name('departments.store');
        Route::patch('departments/{department}', 'toggleDepartment')->name('departments.toggle');
    });
});

Route::middleware(['auth', 'active.user', 'student.portal'])->prefix('student/certificates')->name('student.certificates.')->controller(StudentCertificateController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::post('/', 'store')->name('store');
});

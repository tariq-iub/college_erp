<?php

use Illuminate\Support\Facades\Route;
use Modules\Admissions\Http\Controllers\StudentDirectoryController;
use Modules\Admissions\Http\Controllers\AdmissionApplicationController;
use Modules\Admissions\Http\Controllers\AdmissionInquiryController;
use Modules\Admissions\Http\Controllers\StudentDocumentController;
use Modules\Admissions\Http\Controllers\StudentRegistrationController;
use Modules\Admissions\Http\Controllers\StudentPortalLoginController;
use Modules\Admissions\Http\Controllers\StudentAdmissionTestController;

Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::post('registrations/{id}/restore', [StudentRegistrationController::class, 'restore'])->name('registrations.restore');
    Route::resource('registrations', StudentRegistrationController::class);
    Route::resource('admission-applications', AdmissionApplicationController::class)->only(['index', 'create', 'store', 'show']);
    Route::prefix('admission-applications/{application}')->name('admission-applications.')->whereNumber('application')->group(function () {
        Route::post('offer', [AdmissionApplicationController::class, 'offer'])->name('offer');
        Route::post('accept', [AdmissionApplicationController::class, 'accept'])->name('accept');
        Route::post('confirm', [AdmissionApplicationController::class, 'confirm'])->name('confirm');
        Route::post('close', [AdmissionApplicationController::class, 'close'])->name('close');
    });
    Route::resource('admission-inquiries', AdmissionInquiryController::class)->except(['destroy']);
});

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('students')
    ->name('students.')
    ->group(function () {

        // Route::get('/', [StudentDirectoryController::class, 'index'])->name('wizard.index');
        Route::get('/', [StudentDirectoryController::class, 'index'])->name('index');
        Route::get('/create', [StudentDirectoryController::class, 'create'])->name('wizard.create');
        Route::post('/{student}/portal-login', [StudentPortalLoginController::class, 'store'])->name('portal-login.store');
        Route::get('/{student}/documents', [StudentDocumentController::class, 'index'])->name('documents.index');
        Route::post('/{student}/documents/{type}', [StudentDocumentController::class, 'store'])->name('documents.store');
        Route::get('/{student}/documents/file/{document}', [StudentDocumentController::class, 'show'])->withTrashed()->name('documents.show');
        Route::get('/academics/{academic}/document/{media}', [StudentDirectoryController::class, 'academicDocument'])->whereNumber(['academic', 'media'])->name('academics.document');
        Route::get('/{id}/edit', [StudentDirectoryController::class, 'edit'])->name('edit');
        Route::get('/{id}', [StudentDirectoryController::class, 'show'])->name('show');
        Route::delete('/{id}', [StudentDirectoryController::class, 'destroy'])->name('destroy');
        Route::post('/{id}/restore', [StudentDirectoryController::class, 'restore'])->name('restore');

        // AJAX Step Handlers
        Route::post('/wizard/step-1', [StudentDirectoryController::class, 'storeStep1'])->name('wizard.step1');
        Route::post('/wizard/step-2', [StudentDirectoryController::class, 'storeStep2'])->name('wizard.step2');
        Route::post('/wizard/step-3', [StudentDirectoryController::class, 'storeStep3'])->name('wizard.step3');

        // Entery Test Marks
        Route::get('/test-marks/session-programs', [StudentDirectoryController::class, 'getSessionProgramsBySession'])
            ->name('test-marks.session-programs');

        Route::get('/test-marks/results/{test}/card/{media}', [StudentAdmissionTestController::class, 'resultCard'])->whereNumber(['test', 'media'])->name('test-marks.result-card');

        Route::get('/test-marks/{student}', [StudentAdmissionTestController::class, 'index'])->name('test-marks');

        Route::post('/test-marks/{student}', [StudentAdmissionTestController::class, 'store'])->name('test-marks.store');
        Route::put('/test-marks/{student}', [StudentAdmissionTestController::class, 'store'])->name('test-marks.update');
        Route::put('/test-marks/{student}/{test}', [StudentAdmissionTestController::class, 'update'])->name('test-marks.result.update');
        Route::delete('/test-marks/{student}/{test}', [StudentAdmissionTestController::class, 'destroy'])->name('test-marks.result.destroy');
    });

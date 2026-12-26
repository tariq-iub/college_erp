<?php

use Illuminate\Support\Facades\Route;
use Modules\Teaching\Http\Controllers\AssessmentController;
use Modules\Teaching\Http\Controllers\ClassController;
use Modules\Teaching\Http\Controllers\MyClassController;
use Modules\Teaching\Http\Controllers\StudentClassController;

$ids = ['class', 'slot', 'lecture', 'material', 'assessment', 'question', 'submission'];

Route::middleware(['auth', 'active.user', 'menu.access'])->name('teaching.')->whereNumber($ids)->group(function () {
    Route::get('timetable', [ClassController::class, 'timetable'])->name('timetable.index');

    Route::prefix('classes')->name('classes.')->controller(ClassController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::get('{class}/edit', 'edit')->name('edit');
        Route::put('{class}', 'update')->name('update');
        Route::delete('{class}', 'destroy')->name('destroy');
        Route::put('{class}/status', 'status')->name('status');
        Route::post('{class}/slots', 'addSlot')->name('slots.store');
        Route::delete('{class}/slots/{slot}', 'removeSlot')->name('slots.destroy');
    });

    Route::prefix('my-classes')->name('my.')->group(function () {
        Route::controller(MyClassController::class)->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('{class}', 'show')->name('show');
            Route::get('{class}/lectures/create', 'lecture')->name('lectures.create');
            Route::post('{class}/lectures', 'saveLecture')->name('lectures.store');
            Route::get('{class}/lectures/{lecture}/edit', 'lecture')->name('lectures.edit');
            Route::put('{class}/lectures/{lecture}', 'saveLecture')->name('lectures.update');
            Route::delete('{class}/lectures/{lecture}', 'deleteLecture')->name('lectures.destroy');
            Route::post('{class}/materials', 'addMaterial')->name('materials.store');
            Route::get('{class}/materials/{material}', 'material')->name('materials.show');
            Route::delete('{class}/materials/{material}', 'deleteMaterial')->name('materials.destroy');
        });
        Route::prefix('{class}/assessments')->name('assessments.')->controller(AssessmentController::class)->group(function () {
            Route::get('create', 'form')->name('create');
            Route::post('/', 'save')->name('store');
            Route::get('{assessment}', 'show')->name('show');
            Route::get('{assessment}/edit', 'form')->name('edit');
            Route::put('{assessment}', 'save')->name('update');
            Route::delete('{assessment}', 'destroy')->name('destroy');
            Route::put('{assessment}/publish', 'publish')->name('publish');
            Route::put('{assessment}/release', 'release')->name('release');
            Route::put('{assessment}/marks', 'marks')->name('marks');
            Route::get('{assessment}/file', 'file')->name('file');
            Route::post('{assessment}/questions', 'addQuestion')->name('questions.store');
            Route::delete('{assessment}/questions/{question}', 'removeQuestion')->name('questions.destroy');
            Route::get('{assessment}/submissions/{submission}/file', 'submissionFile')->name('submissions.file');
            Route::delete('{assessment}/submissions/{submission}', 'resetAttempt')->name('submissions.reset');
        });
    });
});

Route::middleware(['auth', 'active.user', 'student.portal'])->prefix('student/classes')->name('student.classes.')->whereNumber($ids)->controller(StudentClassController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('{class}', 'show')->name('show');
    Route::get('{class}/materials/{material}', 'material')->name('materials.show');
    Route::get('{class}/assessments/{assessment}', 'assessment')->name('assessments.show');
    Route::get('{class}/assessments/{assessment}/file', 'file')->name('assessments.file');
    Route::get('{class}/assessments/{assessment}/submission', 'submissionFile')->name('assessments.submission');
    Route::post('{class}/assessments/{assessment}/start', 'start')->name('assessments.start');
    Route::post('{class}/assessments/{assessment}/submit', 'submit')->name('assessments.submit');
});

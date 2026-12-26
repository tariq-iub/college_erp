<?php

use Illuminate\Support\Facades\Route;
use Modules\DataLibrary\Http\Controllers\AcademicMasterController;
use Modules\Academics\Http\Controllers\AcademicSessionController;
use Modules\Academics\Http\Controllers\AffiliationRecordController;
use Modules\DataLibrary\Http\Controllers\FeeTemplateController;
use Modules\Academics\Http\Controllers\SessionProgramController;
use Modules\Academics\Http\Controllers\CourseController;
use Modules\Academics\Http\Controllers\StudentSemesterController;
use Modules\Academics\Http\Controllers\StudyPlanController;
use Modules\DataLibrary\Http\Controllers\UniversityController;

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('sessions', AcademicSessionController::class)
    ->parameters(['sessions' => 'academicSession']);

// Full resource including show (matches create, edit, index, show blade files)
Route::middleware(['auth', 'active.user', 'menu.access'])
    ->resource('session-programs', SessionProgramController::class);


// Restore soft deleted session
Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::post('courses/{id}/restore', [CourseController::class, 'restore'])->name('courses.restore');
    Route::resource('courses', CourseController::class);
    Route::get('study-plans', [StudyPlanController::class, 'index'])->name('study-plans.index');
    Route::get('study-plans/{sessionProgram}', [StudyPlanController::class, 'show'])->name('study-plans.show');
    Route::get('study-plans/{sessionProgram}/state', [StudyPlanController::class, 'current'])->name('study-plans.state');
    Route::post('study-plans/{sessionProgram}/clone', [StudyPlanController::class, 'clonePlan'])->name('study-plans.clone');
    Route::post('study-plans/{sessionProgram}/lock', [StudyPlanController::class, 'lock'])->name('study-plans.lock');
    Route::delete('study-plans/{sessionProgram}/lock', [StudyPlanController::class, 'unlock'])->name('study-plans.unlock');
    Route::post('study-plans/{sessionProgram}/courses', [StudyPlanController::class, 'store'])->name('study-plans.courses.store');
    Route::put('study-plans/{sessionProgram}/order', [StudyPlanController::class, 'reorder'])->name('study-plans.order');
    Route::put('study-plans/{sessionProgram}/courses/{mapping}', [StudyPlanController::class, 'update'])->name('study-plans.courses.update');
    Route::delete('study-plans/{sessionProgram}/courses/{mapping}', [StudyPlanController::class, 'destroy'])->name('study-plans.courses.destroy');
    Route::post('study-plans/{sessionProgram}/courses/{mapping}/outline', [StudyPlanController::class, 'upload'])->name('study-plans.outlines.upload');
    Route::delete('study-plans/{sessionProgram}/courses/{mapping}/outline', [StudyPlanController::class, 'removeOutline'])->name('study-plans.outlines.destroy');
    Route::get('study-plans/{sessionProgram}/courses/{mapping}/outline', [StudyPlanController::class, 'preview'])->name('study-plans.outlines.show');
    Route::get('study-plans/{sessionProgram}/courses/{mapping}/outline/download', [StudyPlanController::class, 'download'])->name('study-plans.outlines.download');
    Route::prefix('student-semesters')->name('student-semesters.')->group(function () {
        Route::get('/', [StudentSemesterController::class, 'index'])->name('index');
        Route::get('students/{registration}', [StudentSemesterController::class, 'student'])->whereNumber('registration')->name('student');
        Route::post('students/{registration}/courses', [StudentSemesterController::class, 'addCourse'])->whereNumber('registration')->name('courses.store');
        Route::delete('students/{registration}/courses/{course}', [StudentSemesterController::class, 'dropCourse'])->whereNumber(['registration', 'course'])->name('courses.destroy');
        Route::delete('students/{registration}/semesters/{semester}', [StudentSemesterController::class, 'undo'])->whereNumber(['registration', 'semester'])->name('undo');
        Route::get('{sessionProgram}', [StudentSemesterController::class, 'show'])->whereNumber('sessionProgram')->name('show');
        Route::post('{sessionProgram}/apply', [StudentSemesterController::class, 'apply'])->whereNumber('sessionProgram')->name('apply');
        Route::post('{sessionProgram}/sections', [StudentSemesterController::class, 'saveSection'])->whereNumber('sessionProgram')->name('sections.store');
        Route::put('{sessionProgram}/sections/{section}', [StudentSemesterController::class, 'saveSection'])->whereNumber(['sessionProgram', 'section'])->name('sections.update');
        Route::delete('{sessionProgram}/sections/{section}', [StudentSemesterController::class, 'deleteSection'])->whereNumber(['sessionProgram', 'section'])->name('sections.destroy');
    });
    Route::prefix('session-programs')->name('session-programs.affiliations.')->group(function () {
        Route::get('affiliations/{affiliation}/letter/{media}', [AffiliationRecordController::class, 'letter'])->whereNumber(['affiliation', 'media'])->name('letter');
        Route::get('{sessionProgram}/affiliations/create', [AffiliationRecordController::class, 'create'])->name('create');
        Route::post('{sessionProgram}/affiliations', [AffiliationRecordController::class, 'store'])->name('store');
        Route::get('{sessionProgram}/affiliations/{affiliation}/edit', [AffiliationRecordController::class, 'edit'])->whereNumber('affiliation')->name('edit');
        Route::put('{sessionProgram}/affiliations/{affiliation}', [AffiliationRecordController::class, 'update'])->whereNumber('affiliation')->name('update');
        Route::delete('{sessionProgram}/affiliations/{affiliation}', [AffiliationRecordController::class, 'destroy'])->whereNumber('affiliation')->name('destroy');
        Route::post('{sessionProgram}/affiliations/{affiliation}/restore', [AffiliationRecordController::class, 'restore'])->whereNumber('affiliation')->name('restore');
    });
    Route::get('/session-programs/{id}/letter/{media}', [SessionProgramController::class, 'letter'])->whereNumber(['id', 'media'])->name('session-programs.letter');
    Route::post('/session-programs/{id}/restore', [SessionProgramController::class, 'restore'])->name('session-programs.restore');
    Route::post('/sessions/{id}/restore', [AcademicSessionController::class, 'restore'])->name('sessions.restore');
    Route::delete('/sessions/{id}/force-delete', [AcademicSessionController::class, 'forceDelete'])->name('sessions.force-delete');
});

Route::middleware(['auth', 'active.user', 'menu.access'])
    ->prefix('academics')
    ->name('academics.')
    ->group(function () {
        foreach (['levels', 'faculties', 'programs'] as $kind) {
            Route::get($kind, [AcademicMasterController::class, 'index'])->defaults('kind', $kind)->name("$kind.index");
            Route::get("$kind/create", [AcademicMasterController::class, 'create'])->defaults('kind', $kind)->name("$kind.create");
            Route::post($kind, [AcademicMasterController::class, 'store'])->defaults('kind', $kind)->name("$kind.store");
            Route::get("$kind/{id}/edit", [AcademicMasterController::class, 'edit'])->defaults('kind', $kind)->name("$kind.edit");
            Route::put("$kind/{id}", [AcademicMasterController::class, 'update'])->defaults('kind', $kind)->name("$kind.update");
            Route::delete("$kind/{id}", [AcademicMasterController::class, 'destroy'])->defaults('kind', $kind)->name("$kind.destroy");
            Route::post("$kind/{id}/restore", [AcademicMasterController::class, 'restore'])->defaults('kind', $kind)->name("$kind.restore");
        }
    });

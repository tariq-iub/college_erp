<?php

use Illuminate\Support\Facades\Route;
use Modules\Examinations\Http\Controllers\ExamController;
use Modules\Examinations\Http\Controllers\GradeSchemeController;
use Modules\Examinations\Http\Controllers\MarksController;
use Modules\Examinations\Http\Controllers\PublicationController;
use Modules\Examinations\Http\Controllers\SlipController;
use Modules\Examinations\Http\Controllers\TranscriptController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('examinations')->name('examinations.')->whereNumber(['exam', 'paper', 'scheme', 'registration'])->group(function () {
    Route::resource('grade-schemes', GradeSchemeController::class)->parameters(['grade-schemes' => 'scheme'])->except('show')->names('schemes');
    Route::resource('exams', ExamController::class)->names('exams');

    Route::prefix('exams/{exam}')->name('exams.')->group(function () {
        Route::get('results', [ExamController::class, 'results'])->name('results');
        Route::post('papers', [ExamController::class, 'addPaper'])->name('papers.store');
        Route::delete('papers/{paper}', [ExamController::class, 'removePaper'])->name('papers.destroy');
        Route::get('papers/{paper}/marks', [MarksController::class, 'edit'])->name('marks.edit');
        Route::put('papers/{paper}/marks', [MarksController::class, 'update'])->name('marks.update');
        Route::post('papers/{paper}/sessional', [MarksController::class, 'fill'])->name('marks.fill');
        Route::get('sheet', [MarksController::class, 'download'])->name('sheet.download');
        Route::post('sheet', [MarksController::class, 'import'])->name('sheet.import');
        Route::get('slips', [SlipController::class, 'index'])->name('slips.index');
        Route::put('slips', [SlipController::class, 'release'])->name('slips.release');
        Route::get('slips/print/{registration?}', [SlipController::class, 'print'])->name('slips.print');
    });

    Route::post('exams/{exam}/publication', [PublicationController::class, 'store'])->name('publication.store');
    Route::delete('exams/{exam}/publication', [PublicationController::class, 'destroy'])->name('publication.destroy');

    Route::prefix('transcripts')->name('transcripts.')->controller(TranscriptController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{registration}', 'show')->name('show');
        Route::get('{registration}/print', 'print')->name('print');
        Route::get('{registration}/pdf', 'pdf')->name('pdf');
    });
});

Route::middleware(['auth', 'active.user', 'student.portal'])->prefix('student/results')->name('student.exams.')->whereNumber(['exam', 'registration'])->controller(TranscriptController::class)->group(function () {
    Route::get('transcripts/{registration}', 'own')->name('transcript');
    Route::get('slips/{exam}', 'ownSlip')->name('slip');
});

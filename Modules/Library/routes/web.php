<?php

use Illuminate\Support\Facades\Route;
use Modules\Library\Http\Controllers\BookController;
use Modules\Library\Http\Controllers\LoanController;
use Modules\Library\Http\Controllers\RuleController;
use Modules\Library\Http\Controllers\StudentLibraryController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('library')->whereNumber(['book', 'copy', 'loan', 'borrower', 'rule'])->group(function () {
    Route::prefix('books')->name('library.books.')->controller(BookController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'form')->name('create');
        Route::post('/', 'save')->name('store');
        Route::get('import/template', 'template')->name('template');
        Route::post('import', 'import')->name('import');
        Route::get('{book}/edit', 'form')->name('edit');
        Route::put('{book}', 'save')->name('update');
        Route::post('{book}/copies', 'storeCopy')->name('copies.store');
        Route::patch('copies/{copy}', 'toggleCopy')->name('copies.toggle');
    });
    Route::prefix('loans')->name('library.loans.')->controller(LoanController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('{type}/{borrower}', 'borrower')->whereIn('type', ['student', 'employee'])->name('borrower');
        Route::post('{type}/{borrower}', 'store')->whereIn('type', ['student', 'employee'])->name('store');
        Route::get('{loan}', 'show')->name('show');
        Route::post('{loan}/renew', 'renew')->name('renew');
        Route::post('{loan}/close', 'close')->name('close');
        Route::post('{loan}/reverse-charge', 'reverse')->name('reverse');
    });
    Route::get('rules', [RuleController::class, 'index'])->name('library.rules.index');
    Route::put('rules/{rule}', [RuleController::class, 'update'])->name('library.rules.update');
});

Route::middleware(['auth', 'active.user', 'student.portal'])->get('student/library', [StudentLibraryController::class, 'index'])->name('student.library.index');

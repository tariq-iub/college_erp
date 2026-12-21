<?php
use Illuminate\Support\Facades\Route;
use Modules\Correspondence\Http\Controllers\OfficialLetterController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('official-correspondence')->name('official-correspondence.')->group(function () {
    Route::get('/', [OfficialLetterController::class, 'index'])->name('index');
    Route::get('/create', [OfficialLetterController::class, 'create'])->name('create');
    Route::get('/attach', [OfficialLetterController::class, 'attach'])->name('attach');
    Route::post('/', [OfficialLetterController::class, 'store'])->name('store');
    Route::post('/{id}/restore', [OfficialLetterController::class, 'restore'])->name('restore');
    Route::get('/{letter}/preview', [OfficialLetterController::class, 'preview'])->name('preview');
    Route::get('/{letter}/print', [OfficialLetterController::class, 'print'])->name('print');
    Route::get('/{letter}/pdf', [OfficialLetterController::class, 'pdf'])->name('pdf');
    Route::get('/{letter}/file', [OfficialLetterController::class, 'file'])->name('file');
    Route::get('/{letter}/send', [OfficialLetterController::class, 'sendForm'])->name('send');
    Route::post('/{letter}/send', [OfficialLetterController::class, 'send'])->name('send.store');
    Route::get('/{letter}/attachments/{attachment}', [OfficialLetterController::class, 'attachment'])->name('attachment');
    Route::get('/{letter}/edit', [OfficialLetterController::class, 'edit'])->name('edit');
    Route::put('/{letter}', [OfficialLetterController::class, 'update'])->name('update');
    Route::delete('/{letter}', [OfficialLetterController::class, 'destroy'])->name('destroy');
});

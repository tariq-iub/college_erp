<?php

use Illuminate\Support\Facades\Route;
use Modules\DataLibrary\Http\Controllers\AcademicMasterController;
use Modules\DataLibrary\Http\Controllers\FeeTemplateController;
use Modules\DataLibrary\Http\Controllers\InstitutionController;
use Modules\DataLibrary\Http\Controllers\UniversityController;

Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::resource('institutions', InstitutionController::class)->only(['index', 'create', 'store', 'edit', 'update']);
    Route::resource('universities', UniversityController::class)->except('show');
    Route::prefix('academics')->name('academics.')->group(function () {
        Route::get('fee-heads', [AcademicMasterController::class, 'index'])->defaults('kind', 'fee-heads')->name('fee-heads.index');
        Route::get('fee-heads/create', [AcademicMasterController::class, 'create'])->defaults('kind', 'fee-heads')->name('fee-heads.create');
        Route::post('fee-heads', [AcademicMasterController::class, 'store'])->defaults('kind', 'fee-heads')->name('fee-heads.store');
        Route::get('fee-heads/{id}/edit', [AcademicMasterController::class, 'edit'])->defaults('kind', 'fee-heads')->name('fee-heads.edit');
        Route::put('fee-heads/{id}', [AcademicMasterController::class, 'update'])->defaults('kind', 'fee-heads')->name('fee-heads.update');
        Route::delete('fee-heads/{id}', [AcademicMasterController::class, 'destroy'])->defaults('kind', 'fee-heads')->name('fee-heads.destroy');
        Route::resource('fee-templates', FeeTemplateController::class)->parameters(['fee-templates' => 'feeTemplate']);
        Route::post('fee-templates/{feeTemplate}/heads', [FeeTemplateController::class, 'storeHead'])->name('fee-templates.heads.store');
        Route::put('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'updateHead'])->name('fee-templates.heads.update');
        Route::delete('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'destroyHead'])->name('fee-templates.heads.destroy');
    });
});

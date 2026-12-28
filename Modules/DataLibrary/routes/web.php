<?php

use Illuminate\Support\Facades\Route;
use Modules\DataLibrary\Http\Controllers\AcademicMasterController;
use Modules\DataLibrary\Http\Controllers\DesignationController;
use Modules\DataLibrary\Http\Controllers\FeeTemplateController;
use Modules\DataLibrary\Http\Controllers\UniversityController;
use Modules\DataLibrary\Http\Controllers\StudentDocumentTypeController;
use Modules\DataLibrary\Http\Controllers\EmployeeDocumentTypeController;
use Modules\DataLibrary\Http\Controllers\ExpenseHeadController;

Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::post('expense-heads/{id}/restore', [ExpenseHeadController::class, 'restore'])->name('expense-heads.restore');
    Route::resource('expense-heads', ExpenseHeadController::class);
    Route::post('student-document-types/{id}/restore', [StudentDocumentTypeController::class, 'restore'])->name('student-document-types.restore');
    Route::post('student-document-types/reorder', [StudentDocumentTypeController::class, 'reorder'])->name('student-document-types.reorder');
    Route::resource('student-document-types', StudentDocumentTypeController::class)->except('show');
    Route::post('employee-document-types/{id}/restore', [EmployeeDocumentTypeController::class, 'restore'])->whereNumber('id')->name('employee-document-types.restore');
    Route::post('employee-document-types/reorder', [EmployeeDocumentTypeController::class, 'reorder'])->name('employee-document-types.reorder');
    Route::resource('employee-document-types', EmployeeDocumentTypeController::class)->except('show');
    Route::post('designations/{id}/restore', [DesignationController::class, 'restore'])->name('designations.restore');
    Route::resource('designations', DesignationController::class)->except(['show']);
    Route::resource('universities', UniversityController::class)->except('show');
    Route::post('universities/{id}/restore', [UniversityController::class, 'restore'])->name('universities.restore');
    Route::prefix('academics')->name('academics.')->group(function () {
        foreach (['levels', 'faculties'] as $kind) {
            Route::get($kind, [AcademicMasterController::class, 'index'])->defaults('kind', $kind)->name("$kind.index");
            Route::get("$kind/create", [AcademicMasterController::class, 'create'])->defaults('kind', $kind)->name("$kind.create");
            Route::post($kind, [AcademicMasterController::class, 'store'])->defaults('kind', $kind)->name("$kind.store");
            Route::get("$kind/{id}/edit", [AcademicMasterController::class, 'edit'])->defaults('kind', $kind)->name("$kind.edit");
            Route::put("$kind/{id}", [AcademicMasterController::class, 'update'])->defaults('kind', $kind)->name("$kind.update");
            Route::delete("$kind/{id}", [AcademicMasterController::class, 'destroy'])->defaults('kind', $kind)->name("$kind.destroy");
            Route::post("$kind/{id}/restore", [AcademicMasterController::class, 'restore'])->defaults('kind', $kind)->name("$kind.restore");
        }
        Route::get('fee-heads', [AcademicMasterController::class, 'index'])->defaults('kind', 'fee-heads')->name('fee-heads.index');
        Route::get('fee-heads/create', [AcademicMasterController::class, 'create'])->defaults('kind', 'fee-heads')->name('fee-heads.create');
        Route::post('fee-heads', [AcademicMasterController::class, 'store'])->defaults('kind', 'fee-heads')->name('fee-heads.store');
        Route::get('fee-heads/{id}/edit', [AcademicMasterController::class, 'edit'])->defaults('kind', 'fee-heads')->name('fee-heads.edit');
        Route::put('fee-heads/{id}', [AcademicMasterController::class, 'update'])->defaults('kind', 'fee-heads')->name('fee-heads.update');
        Route::delete('fee-heads/{id}', [AcademicMasterController::class, 'destroy'])->defaults('kind', 'fee-heads')->name('fee-heads.destroy');
        Route::post('fee-heads/{id}/restore', [AcademicMasterController::class, 'restore'])->defaults('kind', 'fee-heads')->name('fee-heads.restore');
        Route::resource('fee-templates', FeeTemplateController::class)->parameters(['fee-templates' => 'feeTemplate']);
        Route::post('fee-templates/{id}/restore', [FeeTemplateController::class, 'restore'])->name('fee-templates.restore');
        Route::post('fee-templates/{feeTemplate}/heads', [FeeTemplateController::class, 'storeHead'])->name('fee-templates.heads.store');
        Route::put('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'updateHead'])->name('fee-templates.heads.update');
        Route::delete('fee-templates/{feeTemplate}/heads/{head}', [FeeTemplateController::class, 'destroyHead'])->name('fee-templates.heads.destroy');
    });
});

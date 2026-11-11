<?php
use Illuminate\Support\Facades\Route;
use Modules\AffiliationPrograms\Http\Controllers\AffiliationProgramsController;
use Modules\AffiliationPrograms\Http\Controllers\CurriculumController;
Route::middleware(['auth','active.user','menu.access'])->prefix('affiliation-programs')->name('affiliation-programs.')->group(function () {
 Route::get('/',[AffiliationProgramsController::class,'index'])->name('index');
 Route::post('/affiliations',[AffiliationProgramsController::class,'storeAffiliation'])->name('affiliations.store');
 Route::post('/programs',[AffiliationProgramsController::class,'storeProgram'])->name('programs.store');
 Route::post('/versions',[AffiliationProgramsController::class,'storeVersion'])->name('versions.store');
 Route::get('/versions/{version}/edit',[AffiliationProgramsController::class,'editVersion'])->name('versions.edit');
 Route::put('/versions/{version}',[AffiliationProgramsController::class,'updateVersion'])->name('versions.update');
 Route::get('/versions/{version}/curriculum',[CurriculumController::class,'show'])->name('curriculum.show');
 Route::put('/versions/{version}/curriculum',[CurriculumController::class,'update'])->name('curriculum.update');
 Route::post('/versions/{version}/publish',[AffiliationProgramsController::class,'publishVersion'])->name('versions.publish');
});


Route::middleware(['auth', 'active.user', 'menu.access'])->resource('universities', \Modules\AffiliationPrograms\Http\Controllers\UniversityController::class)->except('show');

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('academics')->name('academics.')->group(function () {
    foreach (['levels', 'faculties', 'fee-heads', 'programs'] as $kind) {
        $controller = \Modules\AffiliationPrograms\Http\Controllers\AcademicMasterController::class;
        Route::get($kind, [$controller, 'index'])->defaults('kind', $kind)->name("$kind.index");
        Route::get("$kind/create", [$controller, 'create'])->defaults('kind', $kind)->name("$kind.create");
        Route::post($kind, [$controller, 'store'])->defaults('kind', $kind)->name("$kind.store");
        Route::get("$kind/{id}/edit", [$controller, 'edit'])->defaults('kind', $kind)->name("$kind.edit");
        Route::put("$kind/{id}", [$controller, 'update'])->defaults('kind', $kind)->name("$kind.update");
        Route::delete("$kind/{id}", [$controller, 'destroy'])->defaults('kind', $kind)->name("$kind.destroy");
    }
    $controller = \Modules\AffiliationPrograms\Http\Controllers\FeeTemplateController::class;
    Route::resource('fee-templates', $controller)->parameters(['fee-templates' => 'feeTemplate']);
    Route::post('fee-templates/{feeTemplate}/heads', [$controller, 'storeHead'])->name('fee-templates.heads.store');
    Route::put('fee-templates/{feeTemplate}/heads/{head}', [$controller, 'updateHead'])->name('fee-templates.heads.update');
    Route::delete('fee-templates/{feeTemplate}/heads/{head}', [$controller, 'destroyHead'])->name('fee-templates.heads.destroy');
});

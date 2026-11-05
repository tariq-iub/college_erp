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


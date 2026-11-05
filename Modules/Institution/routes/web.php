<?php
use Illuminate\Support\Facades\Route;
use Modules\Institution\Http\Controllers\InstitutionController;

Route::middleware(['auth', 'active.user', 'menu.access'])->group(function () {
    Route::resource('institutions', InstitutionController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});

<?php

use Illuminate\Support\Facades\Route;
use Modules\Scholarships\Http\Controllers\AwardController;
use Modules\Scholarships\Http\Controllers\PostingController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('finance')->whereNumber(['award', 'type', 'posting'])->group(function () {
    Route::prefix('scholarships')->name('scholarships.awards.')->controller(AwardController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create', 'create')->name('create');
        Route::post('/', 'store')->name('store');
        Route::post('types', 'saveType')->name('types.store');
        Route::put('types/{type}', 'saveType')->name('types.update');
        Route::get('{award}', 'show')->name('show');
        Route::post('{award}/stop', 'stop')->name('stop');
    });
    Route::prefix('scholarship-posting')->name('scholarships.posting.')->controller(PostingController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::post('/', 'store')->name('store');
        Route::post('{posting}/reverse', 'reverse')->name('reverse');
    });
});

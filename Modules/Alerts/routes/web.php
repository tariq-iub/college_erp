<?php

use Illuminate\Support\Facades\Route;
use Modules\Alerts\Http\Controllers\MessageController;
use Modules\Alerts\Http\Controllers\SettingsController;

Route::middleware(['auth', 'active.user', 'menu.access'])->whereNumber(['batch', 'template'])->group(function () {
    Route::prefix('alerts')->name('alerts.messages.')->controller(MessageController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::get('create/{kind}', 'create')->whereIn('kind', ['fee_dues', 'attendance', 'results'])->name('create');
        Route::post('create/{kind}', 'store')->whereIn('kind', ['fee_dues', 'attendance', 'results'])->name('store');
        Route::get('{batch}', 'show')->name('show');
        Route::post('{batch}/send', 'send')->name('send');
        Route::post('{batch}/retry', 'retry')->name('retry');
        Route::delete('{batch}', 'destroy')->name('destroy');
    });
    Route::prefix('alert-settings')->name('alerts.settings.')->controller(SettingsController::class)->group(function () {
        Route::get('/', 'index')->name('index');
        Route::put('/', 'update')->name('update');
        Route::put('templates/{template}', 'template')->name('template');
    });
});

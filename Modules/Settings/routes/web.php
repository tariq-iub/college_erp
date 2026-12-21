<?php

use Illuminate\Support\Facades\Route;
use Modules\Settings\Http\Controllers\SettingsController;

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('admin/settings')->name('admin.settings.')->group(function () {
    Route::get('/', [SettingsController::class, 'index'])->name('index');
    Route::put('/institution', [SettingsController::class, 'institution'])->name('institution');
    Route::put('/general', [SettingsController::class, 'general'])->name('general');
    Route::put('/system', [SettingsController::class, 'system'])->name('system');
    Route::put('/letter-format', [SettingsController::class, 'letterFormat'])->name('letter-format');
    Route::put('/letter-format/preview', [SettingsController::class, 'previewLetterFormat'])->name('letter-format.preview');
    Route::post('/letter-format/reset', [SettingsController::class, 'resetLetterFormat'])->name('letter-format.reset');
});

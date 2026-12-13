<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MyAccountController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function(){
 Route::get('/login',[AuthenticatedSessionController::class,'create'])->name('login');
 Route::post('/login',[AuthenticatedSessionController::class,'store'])->name('login.store');
 Route::get('/forgot-password',[PasswordResetLinkController::class,'create'])->name('password.request');
 Route::post('/forgot-password',[PasswordResetLinkController::class,'store'])->name('password.email');
 Route::get('/reset-password/{token}',[NewPasswordController::class,'create'])->name('password.reset');
 Route::post('/reset-password',[NewPasswordController::class,'store'])->name('password.store');
});

Route::post('/logout',[AuthenticatedSessionController::class,'destroy'])->middleware('auth')->name('logout');

Route::middleware(['auth', 'active.user'])->prefix('my-account')->name('my-account.')->group(function () {
 Route::get('/', [MyAccountController::class, 'show'])->name('show');
 Route::put('/profile', [MyAccountController::class, 'updateProfile'])->name('profile');
 Route::put('/avatar', [MyAccountController::class, 'updateAvatar'])->name('avatar');
 Route::put('/password', [MyAccountController::class, 'updatePassword'])->name('password');
});

Route::middleware(['auth','active.user','menu.access'])->group(function(){
 Route::get('/',DashboardController::class)->name('dashboard');
 Route::get('/finance',[FinanceController::class,'index'])->name('finance.index');
 Route::get('/reports',[ReportController::class,'index'])->name('reports.index');

});

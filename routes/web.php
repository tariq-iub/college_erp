<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\MyAccountController;
use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\SupportTicketController;
use App\Http\Controllers\StudentPortal\AnnouncementController as StudentAnnouncementController;
use App\Http\Controllers\StudentPortal\PortalController;
use App\Http\Controllers\StudentPortal\TicketController;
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

Route::middleware(['auth', 'active.user'])->group(function () {
 Route::get('/impersonate/take/{id}/{guardName?}', [\App\Http\Controllers\StudentPortal\ImpersonationController::class, 'take'])->name('impersonate');
 Route::get('/impersonate/leave', [\Lab404\Impersonate\Controllers\ImpersonateController::class, 'leave'])->name('impersonate.leave');
});

Route::middleware(['auth', 'active.user'])->prefix('my-account')->name('my-account.')->group(function () {
 Route::get('/', [MyAccountController::class, 'show'])->name('show');
 Route::put('/profile', [MyAccountController::class, 'updateProfile'])->name('profile');
 Route::put('/avatar', [MyAccountController::class, 'updateAvatar'])->name('avatar');
 Route::put('/password', [MyAccountController::class, 'updatePassword'])->name('password');
});

Route::middleware(['auth', 'active.user', 'student.portal'])->prefix('student')->name('student.')->group(function () {
 Route::get('/dashboard', [PortalController::class, 'dashboard'])->name('dashboard');
 Route::get('/ledger', [PortalController::class, 'ledger'])->name('ledger');
 Route::get('/study-plan', [PortalController::class, 'studyPlan'])->name('study-plan');
 Route::get('/study-plan/outlines/{mapping}', [PortalController::class, 'outline'])->name('study-plan.outline');
 Route::get('/study-plan/outlines/{mapping}/download', [PortalController::class, 'outlineDownload'])->name('study-plan.download');
 Route::get('/results', [PortalController::class, 'results'])->name('results');
 Route::get('/challans', [PortalController::class, 'challans'])->name('challans.index');
 Route::get('/challans/{challan}/print', [PortalController::class, 'print'])->name('challans.print');
 Route::get('/challans/{challan}/download', [PortalController::class, 'download'])->name('challans.download');
 Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
 Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');
 Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');
 Route::get('/tickets/attachments/{media}', [TicketController::class, 'attachment'])->whereNumber('media')->name('tickets.attachment');
 Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');
 Route::post('/tickets/{ticket}/replies', [TicketController::class, 'reply'])->name('tickets.reply');
 Route::get('/announcements', [StudentAnnouncementController::class, 'index'])->name('announcements.index');
 Route::get('/announcements/{announcement}', [StudentAnnouncementController::class, 'show'])->name('announcements.show');
 Route::post('/announcements/{announcement}/read', [StudentAnnouncementController::class, 'markRead'])->name('announcements.read');
});

Route::middleware(['auth','active.user','menu.access'])->group(function(){
 Route::get('/',DashboardController::class)->name('dashboard');
 Route::get('/finance',[FinanceController::class,'index'])->name('finance.index');
 Route::get('/reports',[ReportController::class,'index'])->name('reports.index');
});

Route::middleware(['auth', 'active.user', 'menu.access'])->prefix('admin')->name('admin.')->group(function () {
 Route::get('support-tickets', [SupportTicketController::class, 'index'])->name('support-tickets.index');
 Route::get('support-tickets/attachments/{media}', [SupportTicketController::class, 'attachment'])->whereNumber('media')->name('support-tickets.attachment');
 Route::get('support-tickets/{ticket}', [SupportTicketController::class, 'show'])->name('support-tickets.show');
 Route::post('support-tickets/{ticket}/replies', [SupportTicketController::class, 'reply'])->name('support-tickets.reply');
 Route::get('announcements/programs', [AdminAnnouncementController::class, 'programs'])->name('announcements.programs');
 Route::get('announcements/students', [AdminAnnouncementController::class, 'students'])->name('announcements.students');
 Route::resource('announcements', AdminAnnouncementController::class);
});

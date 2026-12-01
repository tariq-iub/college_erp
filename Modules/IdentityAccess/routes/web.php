<?php

use Modules\IdentityAccess\Http\Controllers\Admin\ActivityLogController;
use Modules\IdentityAccess\Http\Controllers\Admin\MenuController;
use Modules\IdentityAccess\Http\Controllers\Admin\RoleController;
use Modules\IdentityAccess\Http\Controllers\Admin\RoleMenuController;
use Modules\IdentityAccess\Http\Controllers\Admin\UserController;
use Modules\IdentityAccess\Http\Controllers\Admin\UserRoleController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web','auth','active.user','menu.access'])->group(function () {
    Route::prefix('admin')->name('admin.')->group(function(){
      Route::resource('users',UserController::class);
      Route::post('users/{id}/restore',[UserController::class,'restore'])->name('users.restore');
      Route::get('users/{user}/roles',[UserRoleController::class,'edit'])->name('users.roles.edit');
      Route::put('users/{user}/roles',[UserRoleController::class,'update'])->name('users.roles.update');

      Route::resource('roles',RoleController::class);
      Route::post('roles/{id}/restore',[RoleController::class,'restore'])->name('roles.restore');
      Route::get('roles/{role}/menus',[RoleMenuController::class,'edit'])->name('roles.menus.edit');
      Route::put('roles/{role}/menus',[RoleMenuController::class,'update'])->name('roles.menus.update');

      Route::resource('menus',MenuController::class);
      Route::post('menus/{id}/restore',[MenuController::class,'restore'])->name('menus.restore');
      Route::get('activity-logs',[ActivityLogController::class,'index'])->name('activity-logs.index');
      Route::get('activity-logs/{activity}',[ActivityLogController::class,'show'])->name('activity-logs.show');
     });
});

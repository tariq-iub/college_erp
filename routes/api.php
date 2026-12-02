<?php

use Illuminate\Support\Facades\Route;
use Modules\FacultyHR\Http\Controllers\UsbAttendanceController;

Route::post('attendance/usb-sync', UsbAttendanceController::class)->middleware('throttle:30,1')->name('attendance.usb-sync');

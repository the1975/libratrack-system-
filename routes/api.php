<?php

use App\Http\Controllers\Api\AttendanceController;
use Illuminate\Support\Facades\Route;

Route::post('/attendance/scan', [AttendanceController::class, 'scan'])
    ->middleware(['throttle:attendance-scan', 'device.auth'])
    ->name('api.attendance.scan');

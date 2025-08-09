<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

// Student Routes
Route::get('/students', [StudentController::class, 'index']);
Route::post('/register-student', [StudentController::class, 'store']);
Route::post('/check-in', [StudentController::class, 'checkIn']); // optional (deprecated-style)

// Attendance Routes
Route::get('/attendances', [AttendanceController::class, 'index']);
Route::post('/attendance/checkin', [AttendanceController::class, 'checkIn']); // ✅ recommended route
Route::get('/attendance/{matric_number}', [AttendanceController::class, 'show']);

// Optional: Support the route Flutter was calling
Route::post('/checkin', [AttendanceController::class, 'checkIn']); // optional alias

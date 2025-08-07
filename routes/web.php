<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\SlotController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Resource routes
Route::resource('users', UserController::class);
Route::resource('classes', ClassController::class);
Route::resource('subjects', SubjectController::class);
Route::resource('slots', SlotController::class);
Route::resource('enrollments', EnrollmentController::class);

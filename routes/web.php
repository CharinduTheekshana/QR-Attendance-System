<?php

use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LectureController;
use App\Http\Controllers\LecturerController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::middleware('role:admin')->group(function () {
        Route::resource('students', StudentController::class);
        Route::resource('lecturers', LecturerController::class)->except(['show']);
    });

    Route::middleware('role:lecturer')->group(function () {
        Route::resource('lectures', LectureController::class)->except(['show']);
        Route::get('lectures/{lecture}/qr', [LectureController::class, 'showQr'])->name('lectures.qr');
        Route::get('lectures/{lecture}/qr/download', [LectureController::class, 'downloadQr'])->name('lectures.qr.download');
    });

    Route::middleware('role:student')->group(function () {
        Route::get('attendance/scan', [AttendanceController::class, 'scanPage'])->name('attendance.scan');
        Route::post('attendance/confirm', [AttendanceController::class, 'confirm'])->name('attendance.confirm');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

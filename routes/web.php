<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Lecturer\AttendanceSessionController;
use App\Http\Controllers\Lecturer\DashboardController as LecturerDashboardController;
use App\Http\Controllers\Student\AttendanceController;
use App\Http\Controllers\Student\DashboardController as StudentDashboardController;
use App\Http\Controllers\Student\ExcuseLetterController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store'])->name('login.store');
    Route::view('forgot-password', 'auth.password.forgot')->name('password.request');
    Route::view('reset-password', 'auth.password.reset')->name('password.reset');
});

Route::middleware('auth')->group(function (): void {
    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
    Route::get('dashboard', DashboardController::class)->name('dashboard');

    Route::middleware('role:administrator')->prefix('admin')->name('admin.')->group(function (): void {
        Route::get('dashboard', AdminDashboardController::class)->name('dashboard');
        Route::view('users', 'admin.admin_users.index')->name('users.index');
        Route::view('courses', 'admin.courses.index')->name('courses.index');
        Route::view('classes', 'admin.classes.index')->name('classes.index');
        Route::view('reports', 'admin.reports.index')->name('reports.index');
    });

    Route::middleware('role:lecturer')->prefix('lecturer')->name('lecturer.')->group(function (): void {
        Route::get('dashboard', LecturerDashboardController::class)->name('dashboard');
        Route::get('attendance', [AttendanceSessionController::class, 'index'])->name('attendance.index');
        Route::post('attendance', [AttendanceSessionController::class, 'store'])->name('attendance.store');
        Route::get('attendance/{attendanceSession}', [AttendanceSessionController::class, 'show'])->name('attendance.show');
        Route::patch('attendance/{attendanceSession}/close', [AttendanceSessionController::class, 'close'])->name('attendance.close');
    });

    Route::middleware('role:student')->prefix('student')->name('student.')->group(function (): void {
        Route::get('dashboard', StudentDashboardController::class)->name('dashboard');
        Route::view('profile', 'student.profile')->name('profile');
        Route::get('attendance', [AttendanceController::class, 'scanner'])->name('attendance.scanner');
        Route::get('attendance/issue', [AttendanceController::class, 'issue'])->name('attendance.issue');
        Route::post('attendance', [AttendanceController::class, 'store'])->name('attendance.store');
        Route::get('excuses', [ExcuseLetterController::class, 'index'])->name('excuses.index');
        Route::post('excuses', [ExcuseLetterController::class, 'store'])->name('excuses.store');
    });
});

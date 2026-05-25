<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\WeeklyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\ProfileController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    
    // === ROUTE GOOGLE LOGIN ===
    Route::get('/auth/google', [AuthController::class, 'redirectToGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Ganti Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::put('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Profil Saya
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete_photo');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kalender
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');
    Route::delete('/calendar/{id}', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    // Siswa
    Route::resource('students', StudentController::class);

    // === PERBAIKAN LAPORAN HARIAN (Sesuai Gambar Mas Farhan) ===
    Route::get('/daily-reports', [DailyReportController::class, 'index'])->name('daily_reports.index');
    Route::get('/daily-reports/create/{student_id}', [DailyReportController::class, 'create'])->name('daily_reports.create');
    Route::post('/daily-reports/store/{student_id}', [DailyReportController::class, 'store'])->name('daily_reports.store');
    Route::get('/daily-reports/history/{student_id}', [DailyReportController::class, 'history'])->name('daily_reports.history');
    Route::get('/daily-reports/edit/{id}', [DailyReportController::class, 'edit'])->name('daily_reports.edit');
    Route::put('/daily-reports/update/{id}', [DailyReportController::class, 'update'])->name('daily_reports.update');
    Route::delete('/daily-reports/destroy/{id}', [DailyReportController::class, 'destroy'])->name('daily_reports.destroy');

    // Laporan Mingguan
    Route::get('/weekly-reports', [WeeklyReportController::class, 'index'])->name('weekly_reports.index');
    Route::get('/weekly-reports/{student_id}/create', [WeeklyReportController::class, 'create'])->name('weekly_reports.create');
    Route::post('/weekly-reports/{student_id}', [WeeklyReportController::class, 'store'])->name('weekly_reports.store');
    Route::get('/weekly-reports/{student_id}/history', [WeeklyReportController::class, 'history'])->name('weekly_reports.history');
    Route::get('/weekly-reports/print/{id}', [WeeklyReportController::class, 'print'])->name('weekly_reports.print');
    Route::get('/weekly-reports/edit/{id}', [WeeklyReportController::class, 'edit'])->name('weekly_reports.edit');
    Route::put('/weekly-reports/{id}', [WeeklyReportController::class, 'update'])->name('weekly_reports.update');
    Route::delete('/weekly-reports/{id}', [WeeklyReportController::class, 'destroy'])->name('weekly_reports.destroy');
    
    // Grafik Perkembangan
    Route::get('/progress-charts', [WeeklyReportController::class, 'chartIndex'])->name('charts.index'); 
    Route::get('/weekly-reports/{student_id}/chart', [WeeklyReportController::class, 'chart'])->name('weekly_reports.chart'); 

    // === ADMIN ROUTES ===
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\AdminDashboardController::class, 'index'])->name('dashboard');

        Route::get('/monitoring', [\App\Http\Controllers\AdminMonitoringController::class, 'index'])->name('monitoring.index');

        Route::resource('teachers', \App\Http\Controllers\AdminTeacherController::class);
        Route::match(['put', 'post'], '/teachers/{id}/password', [\App\Http\Controllers\AdminTeacherController::class, 'updatePassword'])->name('teachers.password.update');

        Route::resource('students', \App\Http\Controllers\AdminStudentController::class);

        Route::get('/users', [\App\Http\Controllers\AdminUserController::class, 'index'])->name('users.index');
        Route::match(['put', 'post'], '/users/{id}/password', [\App\Http\Controllers\AdminUserController::class, 'updatePassword'])->name('users.password.update');
        Route::match(['put', 'post'], '/users/{id}/promote', [\App\Http\Controllers\AdminUserController::class, 'promoteAdmin'])->name('users.promote');
        Route::delete('/users/{id}', [\App\Http\Controllers\AdminUserController::class, 'destroy'])->name('users.destroy');
    });

    // === KOMENTAR LAPORAN ===
    Route::post('/daily-reports/{id}/comment', [\App\Http\Controllers\CommentController::class, 'storeDaily'])->name('daily_reports.comment');
    Route::post('/weekly-reports/{id}/comment', [\App\Http\Controllers\CommentController::class, 'storeWeekly'])->name('weekly_reports.comment');
    Route::post('/daily-reports/{id}/mark-read', [\App\Http\Controllers\CommentController::class, 'markAsReadDaily'])->name('daily_reports.mark_read');
    Route::post('/weekly-reports/{id}/mark-read', [\App\Http\Controllers\CommentController::class, 'markAsReadWeekly'])->name('weekly_reports.mark_read');
});

Route::get('/home', function() {
    return redirect()->route('dashboard');
});

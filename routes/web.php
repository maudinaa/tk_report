<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\DailyReportController;
use App\Http\Controllers\WeeklyReportController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CalendarController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // --> ROUTE BARU: Ganti Password
    Route::get('/change-password', [AuthController::class, 'showChangePasswordForm'])->name('password.change');
    Route::put('/change-password', [AuthController::class, 'updatePassword'])->name('password.update');

    // Profil Saya
    Route::get('/profile', [App\Http\Controllers\ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [App\Http\Controllers\ProfileController::class, 'update'])->name('profile.update');

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Kalender
    Route::get('/calendar', [CalendarController::class, 'index'])->name('calendar.index');
    Route::post('/calendar', [CalendarController::class, 'store'])->name('calendar.store');
    Route::delete('/calendar/{id}', [CalendarController::class, 'destroy'])->name('calendar.destroy');

    // Siswa
    Route::resource('students', StudentController::class);

    // Laporan Harian
    Route::get('/daily-reports', [DailyReportController::class, 'index'])->name('daily_reports.index');
    Route::get('/daily-reports/{student_id}/create', [DailyReportController::class, 'create'])->name('daily_reports.create');
    Route::post('/daily-reports/{student_id}', [DailyReportController::class, 'store'])->name('daily_reports.store');
    Route::get('/daily-reports/{student_id}/history', [DailyReportController::class, 'history'])->name('daily_reports.history');
    Route::get('/daily-reports/edit/{id}', [DailyReportController::class, 'edit'])->name('daily_reports.edit');
    Route::put('/daily-reports/{id}', [DailyReportController::class, 'update'])->name('daily_reports.update');
    Route::delete('/daily-reports/{id}', [DailyReportController::class, 'destroy'])->name('daily_reports.destroy');

    // Laporan Mingguan
    Route::get('/weekly-reports', [WeeklyReportController::class, 'index'])->name('weekly_reports.index');
    Route::get('/weekly-reports/{student_id}/create', [WeeklyReportController::class, 'create'])->name('weekly_reports.create');
    Route::post('/weekly-reports/{student_id}', [WeeklyReportController::class, 'store'])->name('weekly_reports.store');
    Route::get('/weekly-reports/{student_id}/history', [WeeklyReportController::class, 'history'])->name('weekly_reports.history');
    Route::get('/weekly-reports/print/{id}', [WeeklyReportController::class, 'print'])->name('weekly_reports.print');
    Route::get('/weekly-reports/edit/{id}', [WeeklyReportController::class, 'edit'])->name('weekly_reports.edit');
    Route::put('/weekly-reports/{id}', [WeeklyReportController::class, 'update'])->name('weekly_reports.update');
    Route::delete('/weekly-reports/{id}', [WeeklyReportController::class, 'destroy'])->name('weekly_reports.destroy');
    
    // Grafik Perkembangan Individu Siswa
    Route::get('/progress-charts', [WeeklyReportController::class, 'chartIndex'])->name('charts.index'); 
    Route::get('/weekly-reports/{student_id}/chart', [WeeklyReportController::class, 'chart'])->name('weekly_reports.chart'); 
});

Route::get('/home', function() {
    return redirect()->route('dashboard');
});
<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\DailyReport;
use App\Models\WeeklyReport;
use Carbon\Carbon;

class AdminDashboardController extends Controller
{
    public function index()
    {
        $totalTeachers = User::where('role', 'teacher')->count();
        $totalStudents = Student::count();
        
        $today = Carbon::today()->toDateString();
        $dailyReportsToday = DailyReport::whereDate('tanggal', $today)->count();
        
        $recentStudents = Student::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $recentTeachers = User::where('role', 'teacher')->orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalTeachers', 
            'totalStudents', 
            'dailyReportsToday', 
            'recentStudents', 
            'recentTeachers'
        ));
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use App\Models\DailyReport;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use Carbon\Carbon;

class AdminMonitoringController extends Controller
{
    public function index(Request $request)
    {
        $teachers = User::where('role', 'teacher')->get();
        
        $query = Student::with(['user', 'dailyReports', 'weeklyReports']);

        // Filter berdasarkan Guru
        if ($request->has('teacher_id') && $request->teacher_id != '') {
            $query->where('user_id', $request->teacher_id);
        }

        // Filter berdasarkan Pencarian Nama Siswa
        if ($request->has('search') && $request->search != '') {
            $query->where('nama', 'like', '%' . $request->search . '%');
        }

        $students = $query->orderBy('nama')->get();

        // Logika Status (Dinamis berdasarkan tanggal hari ini)
        $today = Carbon::today()->toDateString();
        
        foreach ($students as $student) {
            // Cek Laporan Harian Hari Ini
            $hasDaily = $student->dailyReports()->whereDate('tanggal', $today)->exists();
            $student->status_harian = $hasDaily ? 'Selesai' : 'Belum Diisi';
            
            // Cek Laporan Mingguan Terbaru (Minggu ini)
            // Asumsi minggu ini ditentukan dari rentang tanggal_awal dan tanggal_akhir
            $hasWeekly = $student->weeklyReports()
                ->where('tanggal_awal_minggu', '<=', $today)
                ->where('tanggal_akhir_minggu', '>=', $today)
                ->exists();
            $student->status_mingguan = $hasWeekly ? 'Selesai' : 'Belum Diisi';
        }

        // Filter berdasarkan Status jika ada
        if ($request->has('status') && $request->status != '') {
            $students = $students->filter(function($student) use ($request) {
                if ($request->status == 'selesai') {
                    return $student->status_harian == 'Selesai' && $student->status_mingguan == 'Selesai';
                } else {
                    return $student->status_harian == 'Belum Diisi' || $student->status_mingguan == 'Belum Diisi';
                }
            });
        }

        return view('admin.monitoring.index', compact('students', 'teachers'));
    }
}

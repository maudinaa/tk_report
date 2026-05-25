<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        $guruId = Auth::id();

        // 1. Hitung Jumlah Siswa asli milik guru yang login
        $totalSiswa = Student::where('user_id', $guruId)->count();

        // 2. Ambil data rata-rata skor perkembangan per "Minggu Ke"
        $grafikData = WeeklyReport::whereHas('student', function($query) use ($guruId) {
                            $query->where('user_id', $guruId);
                        })
                        ->select('minggu_ke', DB::raw('AVG(progress_score) as rata_rata_skor'))
                        ->groupBy('minggu_ke')
                        ->orderBy('minggu_ke', 'asc')
                        ->take(10) // Ambil maksimal 10 minggu terakhir
                        ->get();

        // Siapkan array kosong untuk Chart.js
        $labels = [];
        $skor = [];

        foreach ($grafikData as $data) {
            $labels[] = 'Minggu ke-' . $data->minggu_ke;
            $skor[] = round($data->rata_rata_skor, 1); // Bulatkan 1 angka di belakang koma
        }

        // Jika belum ada data sama sekali, berikan data kosong (dummy) agar grafik tidak error
        if (empty($labels)) {
            $labels = ['Belum ada data'];
            $skor = [0];
        }

        return view('dashboard.index', compact('totalSiswa', 'labels', 'skor'));
    }
}
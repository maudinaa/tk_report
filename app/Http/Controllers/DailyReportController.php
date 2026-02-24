<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\DailyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage; // Wajib ditambahkan untuk memanipulasi file gambar

class DailyReportController extends Controller
{
    // Menampilkan daftar siswa
    public function index()
    {
        $students = Student::where('user_id', Auth::id())->get();
        return view('daily_reports.index', compact('students'));
    }

    // Menampilkan form input laporan harian
    public function create($student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);
        return view('daily_reports.create', compact('student'));
    }

    // Menyimpan laporan harian baru
    public function store(Request $request, $student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);

        $request->validate([
            'tanggal' => 'required|date',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kegiatan' => 'required|string',
            'menu_makan' => 'required|string',
        ]);

        $fotoPath = null;
        if ($request->hasFile('foto_kegiatan')) {
            $fotoPath = $request->file('foto_kegiatan')->store('daily_reports', 'public');
        }

        DailyReport::create([
            'student_id' => $student->id,
            'tanggal' => $request->tanggal,
            'foto_kegiatan_path' => $fotoPath,
            'kegiatan' => $request->kegiatan,
            'menu_makan' => $request->menu_makan,
        ]);

        return redirect()->route('daily_reports.index')->with('success', 'Laporan harian berhasil disimpan!');
    }

    // Menampilkan riwayat laporan
    public function history($student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);
        $reports = DailyReport::where('student_id', $student_id)
                              ->orderBy('tanggal', 'desc')
                              ->get();

        return view('daily_reports.history', compact('student', 'reports'));
    }

    // === FITUR BARU: Menampilkan Form Edit ===
    public function edit($id)
    {
        $report = DailyReport::with('student')->findOrFail($id);
        
        // Pastikan laporan milik siswa yang gurunya sedang login
        if ($report->student->user_id != Auth::id()) {
            abort(403, 'Akses ditolak.');
        }

        return view('daily_reports.edit', compact('report'));
    }

    // === FITUR BARU: Memproses Update Data ===
    public function update(Request $request, $id)
    {
        $report = DailyReport::with('student')->findOrFail($id);
        
        if ($report->student->user_id != Auth::id()) {
            abort(403);
        }

        $request->validate([
            'tanggal' => 'required|date',
            'foto_kegiatan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'kegiatan' => 'required|string',
            'menu_makan' => 'required|string',
        ]);

        // Jika user mengupload foto baru
        if ($request->hasFile('foto_kegiatan')) {
            // Hapus foto lama jika ada
            if ($report->foto_kegiatan_path && Storage::disk('public')->exists($report->foto_kegiatan_path)) {
                Storage::disk('public')->delete($report->foto_kegiatan_path);
            }
            // Simpan foto baru
            $report->foto_kegiatan_path = $request->file('foto_kegiatan')->store('daily_reports', 'public');
        }

        $report->update([
            'tanggal' => $request->tanggal,
            'kegiatan' => $request->kegiatan,
            'menu_makan' => $request->menu_makan,
            // foto_kegiatan_path otomatis ikut tersimpan dari pengecekan di atas
        ]);

        return redirect()->route('daily_reports.history', $report->student_id)->with('success', 'Data laporan berhasil diperbarui!');
    }

    // === FITUR BARU: Menghapus Data ===
    public function destroy($id)
    {
        $report = DailyReport::with('student')->findOrFail($id);
        
        if ($report->student->user_id != Auth::id()) {
            abort(403);
        }

        // Hapus file foto dari folder penyimpanan
        if ($report->foto_kegiatan_path && Storage::disk('public')->exists($report->foto_kegiatan_path)) {
            Storage::disk('public')->delete($report->foto_kegiatan_path);
        }

        $student_id = $report->student_id;
        $report->delete(); // Hapus data dari database

        return redirect()->route('daily_reports.history', $student_id)->with('success', 'Laporan berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\WeeklyReport;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WeeklyReportController extends Controller
{
    public function index()
    {
        // Jika Admin, ambil semua siswa. Jika Guru, ambil siswa asuhannya.
        if (Auth::user()->role === 'admin') {
            $students = Student::with('user')->get();
        } else {
            $students = Student::where('user_id', Auth::id())->get();
        }
        return view('weekly_reports.index', compact('students'));
    }

    // Menampilkan history laporan milik satu siswa
    public function history($student_id)
    {
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        $reports = WeeklyReport::where('student_id', $student_id)->latest()->get();
        return view('weekly_reports.history', compact('student', 'reports'));
    }

    public function create($student_id)
    {
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        return view('weekly_reports.create', compact('student'));
    }

    public function store(Request $request, $student_id)
    {
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');

        // VALIDASI DENGAN BATAS 1MB
        $request->validate([
            'minggu_ke' => 'required|integer',
            'tanggal_awal_minggu' => 'required|date',
            'tanggal_akhir_minggu' => 'required|date',
            'tema' => 'nullable|string',
            'subtema' => 'nullable|string',
            'uraian_laporan' => 'nullable|string',
            'rangkuman_kegiatan' => 'nullable|string',
            'progress_score' => 'nullable|integer',
            // Validasi file upload (TTD Digital)
            'ttd_digital' => 'nullable|image|mimes:jpeg,png,jpg|max:1024', // <--- MAKSIMAL 1MB
        ], [
            'ttd_digital.max' => 'Ukuran tanda tangan digital tidak boleh lebih dari 1 MB.',
            'ttd_digital.image' => 'File harus berupa gambar.',
        ]);

        $data = $request->except('ttd_digital');
        $data['student_id'] = $student_id;

        // Proses Upload TTD Digital
        if ($request->hasFile('ttd_digital')) {
            $path = $request->file('ttd_digital')->store('weekly_signatures', 'public');
            $data['ttd_digital_path'] = $path;
        }

        WeeklyReport::create($data);

        // Redirect kembali ke halaman history siswa tersebut
        return redirect()->route('weekly_reports.history', $student_id)
                         ->with('success', 'Laporan mingguan berhasil disimpan.');
    }

    public function edit($id)
    {
        $report = WeeklyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        return view('weekly_reports.edit', compact('report'));
    }

    public function update(Request $request, $id)
    {
        $report = WeeklyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');

        // VALIDASI UPDATE DENGAN BATAS 1MB
        $request->validate([
            'minggu_ke' => 'required|integer',
            'tanggal_awal_minggu' => 'required|date',
            'tanggal_akhir_minggu' => 'required|date',
            'tema' => 'nullable|string',
            'subtema' => 'nullable|string',
            'uraian_laporan' => 'nullable|string',
            'rangkuman_kegiatan' => 'nullable|string',
            'progress_score' => 'nullable|integer',
            'ttd_digital' => 'nullable|image|mimes:jpeg,png,jpg|max:1024', // <--- MAKSIMAL 1MB
        ], [
            'ttd_digital.max' => 'Ukuran tanda tangan digital tidak boleh lebih dari 1 MB.',
        ]);

        $data = $request->except('ttd_digital');

        if ($request->hasFile('ttd_digital')) {
            // Hapus file lama
            if ($report->ttd_digital_path && Storage::disk('public')->exists($report->ttd_digital_path)) {
                Storage::disk('public')->delete($report->ttd_digital_path);
            }
            $path = $request->file('ttd_digital')->store('weekly_signatures', 'public');
            $data['ttd_digital_path'] = $path;
        }

        $report->update($data);

        return redirect()->route('weekly_reports.history', $report->student_id)
                         ->with('success', 'Laporan mingguan berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $report = WeeklyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');

        if ($report->ttd_digital_path && Storage::disk('public')->exists($report->ttd_digital_path)) {
            Storage::disk('public')->delete($report->ttd_digital_path);
        }
        $student_id = $report->student_id;
        $report->delete();

        return redirect()->route('weekly_reports.history', $student_id)
                         ->with('success', 'Laporan mingguan berhasil dihapus.');
    }

    // ==========================================
    // CETAK LAPORAN (Print)
    // ==========================================
    public function print($id)
    {
        $report = WeeklyReport::with('student')->findOrFail($id);
        return view('weekly_reports.print', compact('report'));
    }

    // ==========================================
    // GRAFIK PERKEMBANGAN
    // ==========================================
    public function chartIndex()
    {
        if (Auth::user()->role === 'admin') {
            $students = Student::with('user')->get();
        } else {
            $students = Student::where('user_id', Auth::id())->get();
        }
        return view('weekly_reports.chart_index', compact('students'));
    }

    public function chart($student_id)
    {
        $student = Student::findOrFail($student_id);
        
        $reports = WeeklyReport::where('student_id', $student_id)
                    ->orderBy('minggu_ke', 'asc')
                    ->get();

        $labels = [];
        $skor = [];

        foreach ($reports as $r) {
            $labels[] = 'Minggu ' . $r->minggu_ke;
            $skor[] = $r->progress_score;
        }

        if (empty($labels)) {
            $labels = ['Belum ada data'];
            $skor = [0];
        }

        return view('weekly_reports.chart', compact('student', 'labels', 'skor'));
    }
}
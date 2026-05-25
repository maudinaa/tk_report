<?php

namespace App\Http\Controllers;

use App\Models\DailyReport;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use Intervention\Image\Facades\Image;

class DailyReportController extends Controller
{
    // Menampilkan daftar siswa untuk dipilih laporannya (Gambar 120255)
    public function index()
    {
        // Jika Admin, ambil semua siswa. Jika Guru, ambil siswa asuhannya.
        if (Auth::user()->role === 'admin') {
            $students = Student::with('user')->get();
        } else {
            $students = Student::where('user_id', Auth::id())->get();
        }
        
        return view('daily_reports.index', compact('students'));
    }

    // Form Isi Laporan Harian (Gambar 120310)
    public function create($student_id)
    {
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        return view('daily_reports.create', compact('student'));
    }

    // Proses menyimpan laporan baru
    public function store(Request $request, $student_id)
    {
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');

        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'menu_makan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|max:2048', // Batasan 2MB sebelum kompresi
            'video_kegiatan_url' => 'nullable|url|string',
        ]);

        $data = $request->except(['foto_kegiatan', 'video_kegiatan_url']);
        $data['student_id'] = $student_id;
        $data['video_kegiatan_path'] = $request->video_kegiatan_url;

        if ($request->hasFile('foto_kegiatan')) {
            $imageElement = $request->file('foto_kegiatan');
            $filename = time() . '_' . $imageElement->getClientOriginalName();
            $path = 'daily_reports/' . $filename;
            
            // Kompresi Gambar menggunakan Intervention Image
            $img = Image::make($imageElement->getRealPath());
            $img->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            
            // Simpan ke storage public
            Storage::disk('public')->put($path, (string) $img->encode('jpg', 80));
            
            $data['foto_kegiatan_path'] = $path;
        }

        DailyReport::create($data);

        return redirect()->route('daily_reports.history', $student_id)->with('success', 'Data laporan berhasil disimpan!');
    }

    // Riwayat Laporan per Siswa (Gambar 120529)
    public function history($student_id)
    {
        // Mencari data siswa berdasarkan ID
        $student = Student::findOrFail($student_id);
        if (Auth::user()->role !== 'admin' && $student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        
        // PERBAIKAN DI SINI: Mengambil laporan beserta relasi siswanya agar nama & foto muncul
        $reports = DailyReport::with('student')
                    ->where('student_id', $student_id)
                    ->latest()
                    ->get();
                    
        return view('daily_reports.history', compact('student', 'reports'));
    }

    // Edit Laporan Harian (Gambar 120556)
    public function edit($id)
    {
        $report = DailyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        return view('daily_reports.edit', compact('report'));
    }

    // Update data laporan
    public function update(Request $request, $id)
    {
        $report = DailyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        $request->validate([
            'tanggal' => 'required|date',
            'kegiatan' => 'required|string',
            'menu_makan' => 'nullable|string',
            'foto_kegiatan' => 'nullable|image|max:2048',
            'video_kegiatan_url' => 'nullable|url|string',
        ]);

        $data = $request->except(['foto_kegiatan', 'video_kegiatan_url']);
        $data['video_kegiatan_path'] = $request->video_kegiatan_url;

        if ($request->hasFile('foto_kegiatan')) {
            // Hapus foto lama jika ada
            if ($report->foto_kegiatan_path) Storage::disk('public')->delete($report->foto_kegiatan_path);
            
            $imageElement = $request->file('foto_kegiatan');
            $filename = time() . '_' . $imageElement->getClientOriginalName();
            $path = 'daily_reports/' . $filename;
            
            // Kompresi Gambar
            $img = Image::make($imageElement->getRealPath());
            $img->resize(800, null, function ($constraint) {
                $constraint->aspectRatio();
                $constraint->upsize();
            });
            
            Storage::disk('public')->put($path, (string) $img->encode('jpg', 80));
            $data['foto_kegiatan_path'] = $path;
        }

        $report->update($data);

        return redirect()->route('daily_reports.history', $report->student_id)->with('success', 'Data laporan berhasil diperbarui!');
    }

    // Hapus laporan
    public function destroy($id)
    {
        $report = DailyReport::findOrFail($id);
        if (Auth::user()->role !== 'admin' && $report->student->user_id !== Auth::id()) abort(403, 'Akses ditolak.');
        $student_id = $report->student_id;
        
        if ($report->foto_kegiatan_path) Storage::disk('public')->delete($report->foto_kegiatan_path);
        $report->delete();

        return redirect()->route('daily_reports.history', $student_id)->with('success', 'Laporan berhasil dihapus!');
    }
}
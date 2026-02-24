<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\WeeklyReport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class WeeklyReportController extends Controller
{
    public function index()
    {
        $students = Student::where('user_id', Auth::id())->get();
        return view('weekly_reports.index', compact('students'));
    }

    public function chartIndex()
    {
        $students = Student::where('user_id', Auth::id())->get();
        return view('weekly_reports.chart_index', compact('students'));
    }

    public function create($student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);
        return view('weekly_reports.create', compact('student'));
    }

    public function store(Request $request, $student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);

        $request->validate([
            'tanggal_awal_minggu' => 'required|date',
            'tanggal_akhir_minggu' => 'required|date',
            'tema' => 'required|string',
            'subtema' => 'required|string',
            'semester' => 'required|string',
            'minggu_ke' => 'required|string',
            'nilai_agama' => 'required|string',
            'jati_diri' => 'required|string',
            'dasar_literasi' => 'required|string',
            'masukan_guru' => 'required|string',
            'progress_score' => 'required|numeric|min:1|max:100',
            'ttd_digital' => 'required|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        $ttdPath = $request->file('ttd_digital')->store('ttd_digital', 'public');

        WeeklyReport::create([
            'student_id' => $student->id,
            'tanggal_awal_minggu' => $request->tanggal_awal_minggu,
            'tanggal_akhir_minggu' => $request->tanggal_akhir_minggu,
            'tema' => $request->tema,
            'subtema' => $request->subtema,
            'semester' => $request->semester,
            'minggu_ke' => $request->minggu_ke,
            'nilai_agama' => $request->nilai_agama,
            'jati_diri' => $request->jati_diri,
            'dasar_literasi' => $request->dasar_literasi,
            'masukan_guru' => $request->masukan_guru,
            'rangkuman_kegiatan' => $request->masukan_guru, 
            'progress_score' => $request->progress_score,
            'ttd_digital_path' => $ttdPath,
        ]);

        return redirect()->route('weekly_reports.history', $student->id)->with('success', 'Laporan Mingguan berhasil disimpan!');
    }

    public function history($student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);
        $reports = WeeklyReport::where('student_id', $student_id)->orderBy('id', 'desc')->get();
        return view('weekly_reports.history', compact('student', 'reports'));
    }

    public function print($id)
    {
        $report = WeeklyReport::with('student')->findOrFail($id);
        if($report->student->user_id != Auth::id()) {
            abort(403, 'Akses ditolak.');
        }
        return view('weekly_reports.print', compact('report'));
    }

    public function edit($id)
    {
        $report = WeeklyReport::with('student')->findOrFail($id);
        if ($report->student->user_id != Auth::id()) {
            abort(403);
        }
        return view('weekly_reports.edit', compact('report'));
    }

    public function update(Request $request, $id)
    {
        $report = WeeklyReport::with('student')->findOrFail($id);
        if ($report->student->user_id != Auth::id()) { abort(403); }

        $request->validate([
            'tanggal_awal_minggu' => 'required|date',
            'tanggal_akhir_minggu' => 'required|date',
            'tema' => 'required|string',
            'subtema' => 'required|string',
            'semester' => 'required|string',
            'minggu_ke' => 'required|string',
            'nilai_agama' => 'required|string',
            'jati_diri' => 'required|string',
            'dasar_literasi' => 'required|string',
            'masukan_guru' => 'required|string',
            'progress_score' => 'required|numeric|min:1|max:100',
            'ttd_digital' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        if ($request->hasFile('ttd_digital')) {
            if ($report->ttd_digital_path && Storage::disk('public')->exists($report->ttd_digital_path)) {
                Storage::disk('public')->delete($report->ttd_digital_path);
            }
            $report->ttd_digital_path = $request->file('ttd_digital')->store('ttd_digital', 'public');
        }

        $report->update([
            'tanggal_awal_minggu' => $request->tanggal_awal_minggu,
            'tanggal_akhir_minggu' => $request->tanggal_akhir_minggu,
            'tema' => $request->tema,
            'subtema' => $request->subtema,
            'semester' => $request->semester,
            'minggu_ke' => $request->minggu_ke,
            'nilai_agama' => $request->nilai_agama,
            'jati_diri' => $request->jati_diri,
            'dasar_literasi' => $request->dasar_literasi,
            'masukan_guru' => $request->masukan_guru,
            'rangkuman_kegiatan' => $request->masukan_guru,
            'progress_score' => $request->progress_score,
        ]);

        return redirect()->route('weekly_reports.history', $report->student_id)->with('success', 'Laporan Mingguan berhasil diupdate!');
    }

    public function destroy($id)
    {
        $report = WeeklyReport::with('student')->findOrFail($id);
        if ($report->student->user_id != Auth::id()) { abort(403); }

        if ($report->ttd_digital_path && Storage::disk('public')->exists($report->ttd_digital_path)) {
            Storage::disk('public')->delete($report->ttd_digital_path);
        }

        $student_id = $report->student_id;
        $report->delete();

        return redirect()->route('weekly_reports.history', $student_id)->with('success', 'Laporan Mingguan berhasil dihapus!');
    }

    public function chart($student_id)
    {
        $student = Student::where('user_id', Auth::id())->findOrFail($student_id);

        $reports = WeeklyReport::where('student_id', $student_id)
                        ->orderBy('tanggal_awal_minggu', 'asc')
                        ->get();

        $labels = [];
        $skor = [];

        foreach ($reports as $report) {
            $labels[] = 'Minggu ' . $report->minggu_ke;
            $skor[] = (float) $report->progress_score;
        }

        if (empty($labels)) {
            $labels = ['Belum ada data'];
            $skor = [0];
        }

        return view('weekly_reports.chart', compact('student', 'labels', 'skor'));
    }
}
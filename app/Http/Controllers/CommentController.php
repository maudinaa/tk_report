<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\DailyReportComment;
use App\Models\WeeklyReportComment;
use Illuminate\Support\Facades\Auth;

class CommentController extends Controller
{
    // Simpan balasan guru/admin (Laporan Harian)
    public function storeDaily(Request $request, $reportId)
    {
        $request->validate([
            'message' => 'required|string|max:200', // Dibatasi 200 karakter untuk Guru
        ]);

        DailyReportComment::create([
            'daily_report_id' => $reportId,
            'student_id'      => $request->student_id,
            'user_id'         => Auth::id(),
            'message'         => $request->message,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    // Simpan balasan guru/admin (Laporan Mingguan)
    public function storeWeekly(Request $request, $reportId)
    {
        $request->validate([
            'message' => 'required|string|max:200', // Dibatasi 200 karakter untuk Guru
        ]);

        WeeklyReportComment::create([
            'weekly_report_id' => $reportId,
            'student_id'       => $request->student_id,
            'user_id'          => Auth::id(),
            'message'          => $request->message,
        ]);

        return back()->with('success', 'Balasan berhasil dikirim.');
    }

    // Tandai pesan sebagai sudah dibaca
    public function markAsReadDaily($reportId)
    {
        DailyReportComment::where('daily_report_id', $reportId)
            ->whereNull('user_id') // Pesan dari orang tua
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }

    public function markAsReadWeekly($reportId)
    {
        WeeklyReportComment::where('weekly_report_id', $reportId)
            ->whereNull('user_id') // Pesan dari orang tua
            ->where('is_read', false)
            ->update(['is_read' => true]);

        return response()->json(['success' => true]);
    }
}

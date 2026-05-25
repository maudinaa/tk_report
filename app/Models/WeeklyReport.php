<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tanggal_awal_minggu',
        'tanggal_akhir_minggu',
        'rangkuman_kegiatan',
        'progress_score',
        'ttd_digital_path',
        // --- Kolom Baru ---
        'tema',
        'subtema',
        'semester',
        'minggu_ke',
        'uraian_laporan',
        'nilai_agama',
        'jati_diri',
        'dasar_literasi',
        'masukan_guru',
    ];

    public function comments()
    {
        return $this->hasMany(WeeklyReportComment::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    use HasFactory;

    // Pastikan nama kolom di sini sama dengan yang ada di database dan controller
    protected $fillable = [
        'student_id',
        'tanggal',
        'kegiatan',
        'menu_makan',
        'foto_kegiatan_path', 
        'video_kegiatan_path',
    ];

    /**
     * Relasi ke Model Student
     * Ini yang bertugas mengambil Nama dan Foto Siswa dari tabel students
     */
    public function comments()
    {
        return $this->hasMany(DailyReportComment::class);
    }

    public function student()
    {
        // Kita tambahkan 'student_id' secara eksplisit agar Laravel tidak bingung
        return $this->belongsTo(Student::class, 'student_id');
    }
}
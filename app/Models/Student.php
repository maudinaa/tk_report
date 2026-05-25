<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    use HasFactory;

    // Kolom yang boleh diisi (Mass Assignment)
    protected $fillable = [
        'user_id', 
        'nis', 
        'nama', 
        'tanggal_lahir', 
        'kelas', 
        'foto_path', 
        'alamat',
        'jenis_kelamin'
    ];

    // Relasi ke User (Guru)
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi ke Laporan Harian
    public function dailyReports()
    {
        return $this->hasMany(DailyReport::class);
    }

    // Relasi ke Laporan Mingguan
    public function weeklyReports()
    {
        return $this->hasMany(WeeklyReport::class);
    }
}
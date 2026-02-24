<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DailyReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'student_id',
        'tanggal',
        'foto_kegiatan_path',
        'kegiatan',
        'menu_makan',
    ];

    // Relasi balik ke Siswa
    public function student()
    {
        return $this->belongsTo(Student::class);
    }
}
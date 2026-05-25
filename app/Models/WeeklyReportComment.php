<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WeeklyReportComment extends Model
{
    use HasFactory;

    protected $fillable = [
        'weekly_report_id',
        'student_id',
        'user_id',
        'message',
        'is_read',
    ];

    public function weeklyReport()
    {
        return $this->belongsTo(WeeklyReport::class);
    }

    public function student()
    {
        return $this->belongsTo(Student::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

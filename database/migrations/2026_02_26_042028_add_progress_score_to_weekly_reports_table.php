<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            // Menambahkan kolom progress_score bertipe integer (angka)
            // nullable() agar data lama yang belum punya skor tidak error
            if (!Schema::hasColumn('weekly_reports', 'progress_score')) {
                $table->integer('progress_score')->nullable()->after('minggu_ke');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_reports', 'progress_score')) {
                $table->dropColumn('progress_score');
            }
        });
    }
};
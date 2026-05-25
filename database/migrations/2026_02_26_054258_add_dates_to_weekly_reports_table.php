<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            // Tambahkan kolom tanggal_awal_minggu jika belum ada
            if (!Schema::hasColumn('weekly_reports', 'tanggal_awal_minggu')) {
                $table->date('tanggal_awal_minggu')->nullable()->after('minggu_ke');
            }
            
            // Tambahkan kolom tanggal_akhir_minggu jika belum ada
            if (!Schema::hasColumn('weekly_reports', 'tanggal_akhir_minggu')) {
                $table->date('tanggal_akhir_minggu')->nullable()->after('tanggal_awal_minggu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            $table->dropColumn(['tanggal_awal_minggu', 'tanggal_akhir_minggu']);
        });
    }
};
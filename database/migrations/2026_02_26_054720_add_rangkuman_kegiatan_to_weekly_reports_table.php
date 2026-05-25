<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            // Menggunakan tipe 'text' karena rangkuman biasanya panjang
            if (!Schema::hasColumn('weekly_reports', 'rangkuman_kegiatan')) {
                $table->text('rangkuman_kegiatan')->nullable()->after('tanggal_akhir_minggu');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_reports', 'rangkuman_kegiatan')) {
                $table->dropColumn('rangkuman_kegiatan');
            }
        });
    }
};
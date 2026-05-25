<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            // Menambahkan kolom ttd_digital_path bertipe string (varchar)
            if (!Schema::hasColumn('weekly_reports', 'ttd_digital_path')) {
                $table->string('ttd_digital_path')->nullable()->after('rangkuman_kegiatan');
            }
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_reports', 'ttd_digital_path')) {
                $table->dropColumn('ttd_digital_path');
            }
        });
    }
};
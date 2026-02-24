<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            $table->string('tema')->nullable();
            $table->string('subtema')->nullable();
            $table->string('semester')->nullable();
            $table->string('minggu_ke')->nullable();
            $table->text('nilai_agama')->nullable();
            $table->text('jati_diri')->nullable();
            $table->text('dasar_literasi')->nullable();
            $table->text('masukan_guru')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            $table->dropColumn(['tema', 'subtema', 'semester', 'minggu_ke', 'nilai_agama', 'jati_diri', 'dasar_literasi', 'masukan_guru']);
        });
    }
};

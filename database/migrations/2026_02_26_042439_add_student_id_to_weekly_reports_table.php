<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            // Kita tambahkan kolom student_id yang terhubung ke tabel students
            if (!Schema::hasColumn('weekly_reports', 'student_id')) {
                $table->foreignId('student_id')
                      ->after('id') // Taruh setelah kolom ID
                      ->nullable() // Jaga-jaga biar tidak error saat insert data lama
                      ->constrained('students') // Konek ke tabel students
                      ->onDelete('cascade'); // Jika siswa dihapus, laporannya ikut terhapus
            }
        });
    }

    public function down(): void
    {
        Schema::table('weekly_reports', function (Blueprint $table) {
            if (Schema::hasColumn('weekly_reports', 'student_id')) {
                // Hapus jembatan (foreign key) dulu baru kolomnya
                $table->dropForeign(['student_id']);
                $table->dropColumn('student_id');
            }
        });
    }
};
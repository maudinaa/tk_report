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
    Schema::create('weekly_reports', function (Blueprint $table) {
        $table->id();
        $table->foreignId('student_id')->constrained()->onDelete('cascade');
        $table->date('tanggal_awal_minggu'); // Misalnya Senin
        $table->date('tanggal_akhir_minggu'); // Misalnya Jumat
        $table->text('rangkuman_kegiatan');
        // Skala 1-100 untuk grafik perkembangan (naik/turun)
        $table->integer('progress_score')->default(0); 
        $table->text('ttd_digital_path')->nullable(); // Path gambar TTD
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('weekly_reports');
    }
};

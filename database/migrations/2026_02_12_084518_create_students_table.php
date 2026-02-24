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
    Schema::create('students', function (Blueprint $table) {
        $table->id();
        // Relasi ke guru (user) agar guru hanya melihat siswanya sendiri
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        $table->string('nis')->unique();
        $table->string('nama');
        $table->string('kelas');
        $table->text('alamat')->nullable();
        $table->string('foto_path')->nullable(); // Untuk menyimpan nama file foto siswa
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};

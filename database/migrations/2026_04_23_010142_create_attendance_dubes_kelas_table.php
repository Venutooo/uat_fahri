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
    Schema::create('attendance_dubes_kelas', function (Blueprint $table) {
        $table->id('id_kelas'); // Sesuai Gambar Kerja 
        $table->string('nama_kelas', 20); // Sesuai Gambar Kerja 
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendance_dubes_kelas');
    }
};

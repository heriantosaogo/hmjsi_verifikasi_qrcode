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
        Schema::create('sertifikats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_unik')->unique();
            $table->string('nama_peserta');
            $table->string('nama_kegiatan');
            $table->enum('jenis_kegiatan', ['seminar', 'workshop', 'pelatihan', 'kepanitiaan', 'lomba']);
            $table->date('tanggal_kegiatan');
            $table->string('penyelenggara');
            $table->string('penandatangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sertifikats');
    }
};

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
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_unik')->unique();
            $table->string('nomor_surat');
            $table->enum('jenis_surat', ['undangan', 'pengantar', 'tugas', 'keterangan', 'permohonan']);
            $table->string('nama_penerima');
            $table->string('perihal');
            $table->text('isi_surat');
            $table->date('tanggal');
            $table->string('penandatangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};

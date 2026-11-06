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
        Schema::create('pengambilan_akte', function (Blueprint $table) {
            $table->id();
            $table->foreignId('arsip_akte_id')->constrained('arsip_akte')->onDelete('cascade');
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('nama_pengambil', 150);
            $table->char('nik_pengambil', 16)->index();
            $table->string('hubungan_pengambil', 100)->default('Pihak Berperkara');
            $table->string('nomor_hp', 25)->nullable();
            $table->string('foto_wajah', 255);
            $table->string('foto_berkas', 255)->nullable();
            $table->timestamp('tanggal_pengambilan');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengambilan_akte');
    }
};

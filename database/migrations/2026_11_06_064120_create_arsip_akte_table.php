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
        Schema::create('arsip_akte', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_perkara', 100)->index();
            $table->string('nomor_akta_cerai', 100)->index();
            $table->string('jenis_perkara', 50)->default('Cerai Gugat');
            $table->string('nama_suami', 150)->index();
            $table->string('nik_suami', 20)->nullable()->index();
            $table->string('nama_istri', 150)->index();
            $table->string('nik_istri', 20)->nullable()->index();
            $table->date('tanggal_putusan')->nullable();
            $table->date('tanggal_akta_cerai')->nullable();
            $table->unsignedSmallInteger('tahun_perkara')->index();
            $table->string('lokasi_rak', 50)->index();
            $table->string('lokasi_baris', 50)->nullable();
            $table->string('lokasi_box', 50)->nullable();
            $table->text('catatan_fisik')->nullable();
            $table->string('file_akta_pdf', 255)->nullable();
            $table->enum('status', ['Tersedia', 'Sudah Diambil'])->default('Tersedia')->index();
            $table->timestamps();

            // Composite indexes for fast multi-field search
            $table->index(['status', 'tahun_perkara']);
            $table->index(['nama_suami', 'nama_istri']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('arsip_akte');
    }
};

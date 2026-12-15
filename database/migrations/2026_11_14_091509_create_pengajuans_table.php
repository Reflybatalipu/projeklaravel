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
        Schema::create('pengajuans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kartu_keluarga_id')->constrained('kartu_keluargas');
            $table->string('jenis'); 
            $table->foreignId('penduduk_id')->nullable()->constrained('penduduks');
            $table->foreignId('kartu_keluarga_tujuan_id')->nullable()->constrained('kartu_keluargas');
            $table->json('data')->nullable();
            $table->text('keterangan')->nullable();
            $table->string('status')->default('menunggu_rw');
            $table->text('catatan_rw')->nullable();
            $table->foreignId('diproses_oleh')->nullable()->constrained('users');
            $table->timestamp('diproses_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengajuans');
    }
};

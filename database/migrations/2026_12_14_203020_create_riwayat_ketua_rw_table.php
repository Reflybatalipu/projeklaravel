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
        Schema::create('riwayat_ketua_rw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rukun_warga_id')->constrained('rukun_wargas')->cascadeOnDelete();
            $table->string('nama_ketua_lama')->nullable();
            $table->string('nama_ketua_baru');
            $table->foreignId('diubah_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_ketua_rw');
    }
};

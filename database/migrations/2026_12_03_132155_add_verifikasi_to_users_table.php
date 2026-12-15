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
        Schema::table('users', function (Blueprint $table) {
            $table->enum('status_verifikasi', [
                'pending',
                'terverifikasi', 
                'ditolak'
            ])->default('pending')->after('peran');
            $table->timestamp('verified_at')->nullable()->after('status_verifikasi');
            $table->foreignId('verified_by')->nullable()->after('verified_at')->constrained('users')->nullOnDelete();
            $table->text('alasan_penolakan')->nullable()->after('verified_by');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['verified_by']);
            $table->dropColumn([
                'status_verifikasi',
                'verified_at',
                'verified_by',
                'alasan_penolakan',
            ]);
        });
    }
};

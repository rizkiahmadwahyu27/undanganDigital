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
        Schema::table('images', function (Blueprint $table) {
            $table->string('background')->nullable();
            $table->json('bunga_atas_kiri')->nullable();
            $table->json('bunga_atas_kanan')->nullable();
            $table->json('bunga_tengah_kiri')->nullable();
            $table->json('bunga_tengah_kanan')->nullable();
            $table->json('bunga_bawah_kiri')->nullable();
            $table->json('bunga_bawah_kanan')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('images', function (Blueprint $table) {
            $table->dropColumn([
                'background',
                'bunga_atas_kiri',
                'bunga_atas_kanan',
                'bunga_tengah_kiri',
                'bunga_tengah_kanan',
                'bunga_bawah_kiri',
                'bunga_bawah_kanan',
            ]);
        });
    }
};

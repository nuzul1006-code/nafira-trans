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
        Schema::table('bus', function (Blueprint $table) {
            $table->string('sasis', 100)->nullable()->after('fasilitas');
            $table->string('tahun_rilis', 30)->nullable()->after('sasis');
            $table->string('konfigurasi_kursi', 80)->nullable()->after('tahun_rilis');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bus', function (Blueprint $table) {
            $table->dropColumn(['sasis', 'tahun_rilis', 'konfigurasi_kursi']);
        });
    }
};

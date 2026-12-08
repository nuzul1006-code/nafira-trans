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
        Schema::create('bus', function (Blueprint $table) {
            $table->id();
            $table->string('nama_bus', 100);
            $table->string('kategori', 50);
            $table->string('label_kategori', 50);
            $table->string('plat_nomor', 15)->unique();
            $table->unsignedInteger('kapasitas');
            $table->string('label_kapasitas', 60);
            $table->string('deskripsi', 255)->nullable();
            $table->string('fasilitas', 255)->nullable();
            $table->decimal('tarif_per_hari', 12, 2);
            $table->string('foto', 255)->nullable();
            $table->string('status', 30)->default('Tersedia');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bus');
    }
};

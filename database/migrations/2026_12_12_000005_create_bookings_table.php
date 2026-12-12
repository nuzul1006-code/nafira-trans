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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique()->nullable();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('bus_id')->constrained('bus')->cascadeOnDelete();
            $table->date('tgl_mulai');
            $table->date('tgl_selesai');
            $table->string('tujuan', 150);
            $table->string('titik_jemput', 150);
            $table->unsignedInteger('jumlah_penumpang');
            $table->decimal('total_biaya', 12, 2);
            $table->dateTime('batas_bayar');
            $table->string('status', 30)->default('Menunggu pembayaran');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index(['bus_id', 'tgl_mulai', 'tgl_selesai', 'status'], 'bookings_availability_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

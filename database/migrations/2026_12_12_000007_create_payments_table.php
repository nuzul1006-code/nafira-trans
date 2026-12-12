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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('bookings')->cascadeOnDelete();
            $table->string('order_id', 50)->unique();
            $table->string('transaction_id', 50)->nullable();
            $table->decimal('jumlah', 12, 2);
            $table->string('metode', 30)->nullable();
            $table->string('status', 30)->default('Tertunda');
            $table->dateTime('paid_at')->nullable();
            $table->decimal('refund_jumlah', 12, 2)->nullable();
            $table->dateTime('refunded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
